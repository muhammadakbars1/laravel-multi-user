<x-app-layout>
    <x-slot name="header">
        Dashboard Super Admin
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Pengguna</p>
            <p class="text-3xl font-bold mt-2">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Admin</p>
            <p class="text-3xl font-bold mt-2">{{ $stats['total_admins'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total User</p>
            <p class="text-3xl font-bold mt-2">{{ $stats['total_regular_users'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Konten</p>
            <p class="text-3xl font-bold mt-2">{{ $stats['total_contents'] }}</p>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-lg font-semibold">Aksi Cepat</h3>
        <p class="text-slate-600 mt-1">Kelola akun pengguna dan role dari menu Kelola User.</p>
        <a href="{{ route('super-admin.users.index') }}" class="inline-flex mt-4 px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
            Buka Manajemen User
        </a>
    </div>
</x-app-layout>
