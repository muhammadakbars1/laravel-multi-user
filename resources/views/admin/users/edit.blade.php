<x-app-layout>
    <x-slot name="header">
        Edit Pengguna
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <form method="POST" action="{{ route('super-admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-slate-300" required>
                @error('name')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-300" required>
                @error('email')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Role</label>
                <select name="role" class="w-full rounded-lg border-slate-300" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->roles->first()?->name) === $role)>{{ ucfirst(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
                @error('role')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Saldo</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center ps-3 text-sm font-semibold text-slate-500">Rp</span>
                    <input
                        type="number"
                        name="balance"
                        value="{{ old('balance', $user->balance) }}"
                        min="0"
                        step="0.01"
                        class="w-full rounded-lg border-slate-300 ps-10"
                    >
                </div>
                <p class="mt-1 text-xs text-slate-500">Saldo akun saat ini. Isi 0 jika belum ada saldo.</p>
                @error('balance')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Password Baru (opsional)</label>
                <input type="password" name="password" class="w-full rounded-lg border-slate-300">
                @error('password')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
                    Update
                </button>
                <a href="{{ route('super-admin.users.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-sm font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
