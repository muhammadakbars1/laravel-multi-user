<x-app-layout>
    <x-slot name="header">
        Manajemen Pengguna
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        @if (session('status'))
            <x-status-alert class="mb-4">
                {{ session('status') }}
            </x-status-alert>
        @endif

        @if (session('import_report'))
            @php($report = session('import_report'))
            <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                <div class="flex flex-wrap items-center gap-3">
                    <x-status-badge type="success">{{ $report['created'] }} berhasil dibuat</x-status-badge>
                    <x-status-badge type="{{ $report['skipped'] > 0 ? 'warning' : 'neutral' }}">{{ $report['skipped'] }} dilewati</x-status-badge>
                </div>

                @if ($report['error_count'] > 0)
                    <div class="mt-3 text-sm text-slate-600">
                        <p class="font-semibold text-slate-800">Catatan import:</p>
                        <ul class="mt-2 list-disc space-y-1 ps-5">
                            @foreach ($report['errors'] as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        @if ($report['error_count'] > count($report['errors']))
                            <p class="mt-2 text-xs text-slate-500">Masih ada {{ $report['error_count'] - count($report['errors']) }} catatan lain yang tidak ditampilkan.</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-semibold">Daftar Pengguna</h3>
            <a href="{{ route('super-admin.users.create') }}" class="inline-flex px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
                Tambah Pengguna
            </a>
        </div>

        <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
            <div class="grid gap-4 lg:grid-cols-[1fr_1.2fr] lg:items-start">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Import User dari CSV</h4>
                    <p class="mt-1 text-sm leading-6 text-slate-600">Gunakan header wajib: <span class="font-semibold">name,email,password,role</span>. Kolom opsional: <span class="font-semibold">balance</span>. Role yang valid: <span class="font-semibold">super_admin</span>, <span class="font-semibold">admin</span>, <span class="font-semibold">user</span>.</p>
                    <pre class="mt-3 overflow-x-auto rounded-lg bg-slate-900 p-3 text-xs text-slate-100"><code>name,email,password,role,balance
John Doe,john@example.test,Password#123,user,150000
Jane Admin,jane@example.test,Password#123,admin,500000</code></pre>
                </div>

                <form method="POST" action="{{ route('super-admin.users.import') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-4 shadow-sm">
                    @csrf

                    <label for="csv_file" class="block text-sm font-semibold text-slate-700">File CSV</label>
                    <input
                        id="csv_file"
                        type="file"
                        name="csv_file"
                        accept=".csv,text/csv,text/plain"
                        class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm file:me-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-700"
                        required
                    >
                    @error('csv_file')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <button type="submit" class="inline-flex rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-700">
                            Upload dan Import
                        </button>
                        <p class="text-xs text-slate-500">Maksimal 2MB. Email duplikat akan dilewati.</p>
                    </div>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-200">
                        <th class="py-3 pe-3">Nama</th>
                        <th class="py-3 pe-3">Email</th>
                        <th class="py-3 pe-3">Role</th>
                        <th class="py-3 pe-3">Saldo</th>
                        <th class="py-3 pe-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 pe-3 font-medium">{{ $user->name }}</td>
                            <td class="py-3 pe-3">{{ $user->email }}</td>
                            <td class="py-3 pe-3">
                                {{ $user->roles->pluck('name')->implode(', ') ?: '-' }}
                            </td>
                            <td class="py-3 pe-3 font-semibold text-slate-700">
                                Rp {{ number_format((float) $user->balance, 2, ',', '.') }}
                            </td>
                            <td class="py-3 pe-3">
                                @if ($user->isSuspended())
                                    <x-status-badge type="danger">Suspend</x-status-badge>
                                @else
                                    <x-status-badge type="success">Aktif</x-status-badge>
                                @endif
                            </td>
                            <td class="py-3 text-right space-x-2">
                                <x-action-link href="{{ route('super-admin.users.edit', $user) }}">
                                    Edit
                                </x-action-link>
                                @if ($user->isSuspended())
                                    <form method="POST" action="{{ route('super-admin.users.activate', $user) }}" class="inline-block" onsubmit="return confirm('Aktifkan kembali akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white">
                                            Aktifkan
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('super-admin.users.suspend', $user) }}" class="inline-block" onsubmit="return confirm('Suspend akun ini? User tidak bisa login sampai diaktifkan kembali.')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-md bg-amber-500 hover:bg-amber-600 text-white">
                                            Suspend
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex px-3 py-1.5 rounded-md bg-rose-500 hover:bg-rose-600 text-white">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-500">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
