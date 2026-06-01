<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportUsersRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $users = User::with('roles')->latest()->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => UserRole::values(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'balance' => $this->balanceForRole($validated['role'], $validated['balance'] ?? null),
        ]);

        $user->syncRoles([$validated['role']]);

        ActivityLogger::record('user.created', $user, 'Pengguna dibuat.', [
            'role' => $validated['role'],
            'balance' => $user->balance,
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Pengguna berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): RedirectResponse
    {
        return redirect()->route('super-admin.users.edit', $user);
    }

    public function import(ImportUsersRequest $request): RedirectResponse
    {
        $file = $request->file('csv_file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, ['csv', 'txt'], true)) {
            return back()
                ->withErrors(['csv_file' => 'File harus berekstensi .csv atau .txt.'])
                ->withInput();
        }

        $parsed = $this->parseCsvFile($file->getRealPath());

        if ($parsed['error']) {
            return back()
                ->withErrors(['csv_file' => $parsed['error']])
                ->withInput();
        }

        $created = 0;
        $skipped = 0;
        $errors = [];
        $emailsInFile = [];

        foreach ($parsed['rows'] as $row) {
            $lineNumber = $row['_line'];
            unset($row['_line']);

            $validator = Validator::make($row, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', 'string', 'in:'.implode(',', UserRole::values())],
                'balance' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            ]);

            if ($validator->fails()) {
                $skipped++;
                $errors[] = 'Baris '.$lineNumber.': '.$validator->errors()->first();

                continue;
            }

            $validated = $validator->validated();
            $emailKey = strtolower($validated['email']);

            if (isset($emailsInFile[$emailKey]) || User::withTrashed()->where('email', $validated['email'])->exists()) {
                $skipped++;
                $errors[] = 'Baris '.$lineNumber.': email sudah ada atau duplikat di file.';

                continue;
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'balance' => $this->balanceForRole($validated['role'], $validated['balance'] ?? null),
            ]);
            $user->syncRoles([$validated['role']]);

            ActivityLogger::record('user.imported', $user, 'Pengguna diimpor dari CSV.', [
                'role' => $validated['role'],
                'balance' => $user->balance,
                'source' => $file->getClientOriginalName(),
            ]);

            $emailsInFile[$emailKey] = true;
            $created++;
        }

        ActivityLogger::record('users.imported', null, 'Import pengguna CSV selesai.', [
            'created' => $created,
            'skipped' => $skipped,
            'source' => $file->getClientOriginalName(),
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Import CSV selesai.')
            ->with('import_report', [
                'created' => $created,
                'skipped' => $skipped,
                'errors' => array_slice($errors, 0, 10),
                'error_count' => count($errors),
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::values(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $previousRole = $user->roles->first()?->name;

        if ($user->hasRole(UserRole::SuperAdmin->value) && $validated['role'] !== UserRole::SuperAdmin->value && $this->isLastSuperAdmin($user)) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Super admin terakhir tidak boleh diganti rolenya.']);
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'balance' => $this->balanceForRole($validated['role'], $validated['balance'] ?? null),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);
        $user->syncRoles([$validated['role']]);

        ActivityLogger::record('user.updated', $user, 'Pengguna diperbarui.', [
            'previous_role' => $previousRole,
            'role' => $validated['role'],
            'balance' => $user->balance,
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function suspend(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('status', 'Anda tidak bisa suspend akun sendiri.');
        }

        if ($user->hasRole(UserRole::SuperAdmin->value)) {
            return back()->with('status', 'Akun super admin tidak boleh disuspend.');
        }

        if ($user->isSuspended()) {
            return back()->with('status', 'Akun pengguna sudah dalam status suspend.');
        }

        $user->forceFill([
            'suspended_at' => now(),
        ])->save();

        $this->flushDatabaseSessions($user);

        ActivityLogger::record('user.suspended', $user, 'Pengguna disuspend.', [
            'role' => $user->roles->first()?->name,
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Akun pengguna berhasil disuspend.');
    }

    public function activate(User $user): RedirectResponse
    {
        if (! $user->isSuspended()) {
            return back()->with('status', 'Akun pengguna sudah aktif.');
        }

        $user->forceFill([
            'suspended_at' => null,
        ])->save();

        ActivityLogger::record('user.activated', $user, 'Suspend pengguna dicabut.', [
            'role' => $user->roles->first()?->name,
        ]);

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Akun pengguna berhasil diaktifkan kembali.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('status', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($user->hasRole(UserRole::SuperAdmin->value) && $this->isLastSuperAdmin($user)) {
            return back()->with('status', 'Super admin terakhir tidak boleh dihapus.');
        }

        ActivityLogger::record('user.deleted', $user, 'Pengguna dihapus.', [
            'role' => $user->roles->first()?->name,
        ]);

        $user->delete();

        return redirect()
            ->route('super-admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function isLastSuperAdmin(User $user): bool
    {
        return User::role(UserRole::SuperAdmin->value)->whereKeyNot($user->getKey())->doesntExist();
    }

    private function flushDatabaseSessions(User $user): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getKey())
            ->delete();
    }

    private function balanceForRole(string $role, mixed $balance): string
    {
        return number_format((float) ($balance ?? 0), 2, '.', '');
    }

    /**
     * @return array{error: string|null, rows: list<array<string, string|int>>}
     */
    private function parseCsvFile(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return ['error' => 'File CSV tidak bisa dibaca.', 'rows' => []];
        }

        $header = fgetcsv($handle);

        if ($header === false) {
            fclose($handle);

            return ['error' => 'File CSV kosong.', 'rows' => []];
        }

        $header = array_map(fn (?string $value): string => $this->normalizeCsvHeader((string) $value), $header);
        $requiredHeaders = ['name', 'email', 'password', 'role'];
        $allowedHeaders = [...$requiredHeaders, 'balance'];
        $missingHeaders = array_values(array_diff($requiredHeaders, $header));

        if ($missingHeaders !== []) {
            fclose($handle);

            return [
                'error' => 'Header CSV wajib berisi: '.implode(', ', $requiredHeaders).'. Header kurang: '.implode(', ', $missingHeaders).'.',
                'rows' => [],
            ];
        }

        $rows = [];
        $lineNumber = 1;

        while (($columns = fgetcsv($handle)) !== false) {
            $lineNumber++;

            if ($this->isBlankCsvRow($columns)) {
                continue;
            }

            $row = [];

            foreach ($header as $index => $columnName) {
                if (! in_array($columnName, $allowedHeaders, true)) {
                    continue;
                }

                $row[$columnName] = trim((string) ($columns[$index] ?? ''));
            }

            $row['_line'] = $lineNumber;
            $rows[] = $row;
        }

        fclose($handle);

        return ['error' => null, 'rows' => $rows];
    }

    private function normalizeCsvHeader(string $value): string
    {
        return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value) ?? $value));
    }

    /**
     * @param  list<string|null>  $columns
     */
    private function isBlankCsvRow(array $columns): bool
    {
        return collect($columns)
            ->map(fn (?string $column): string => trim((string) $column))
            ->filter()
            ->isEmpty();
    }
}
