<x-app-layout>
    <x-slot name="header">
        Konten Publik
    </x-slot>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($contents as $content)
            <article class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h3 class="text-lg font-semibold leading-tight">{{ $content->title }}</h3>
                <p class="text-xs text-slate-500 mt-2">
                    Oleh {{ $content->user->name }} - {{ $content->published_at?->format('d M Y H:i') }}
                </p>
                <p class="text-slate-600 mt-3">{{ $content->excerpt ?: 'Tidak ada ringkasan.' }}</p>
                <a href="{{ route('contents.public.show', $content) }}" class="inline-flex mt-4 px-3 py-2 rounded-lg bg-slate-900 hover:bg-slate-700 text-white text-sm font-medium">
                    Baca Detail
                </a>
            </article>
        @empty
            <div class="md:col-span-2 xl:col-span-3 bg-white border border-slate-200 rounded-xl p-6 text-slate-500 text-center">
                Belum ada konten yang dipublikasi.
            </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $contents->links() }}
    </div>
</x-app-layout>
