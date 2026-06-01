<x-app-layout>
    <x-slot name="header">
        Dashboard User
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Konten Tersedia</p>
            <p class="text-3xl font-bold mt-2">{{ $stats['published_contents'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Akses</p>
            <p class="text-lg font-semibold mt-2">Lihat konten publik dan kelola profil pribadi.</p>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-lg font-semibold">Mulai Jelajah</h3>
        <p class="text-slate-600 mt-1">Buka daftar konten publik yang sudah dipublikasi admin.</p>
        <a href="{{ route('contents.public.index') }}" class="inline-flex mt-4 px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
            Lihat Konten
        </a>
    </div>
</x-app-layout>
