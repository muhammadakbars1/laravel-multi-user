<x-app-layout>
    <x-slot name="header">
        Detail Konten
    </x-slot>

    <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <h1 class="text-2xl font-bold leading-tight">{{ $content->title }}</h1>
        <p class="text-sm text-slate-500 mt-2">
            Oleh {{ $content->user->name }} - {{ $content->published_at?->format('d M Y H:i') }}
        </p>

        @if ($content->excerpt)
            <p class="mt-4 p-4 rounded-lg bg-slate-50 text-slate-700 border border-slate-200">
                {{ $content->excerpt }}
            </p>
        @endif

        <div class="prose prose-slate max-w-none mt-6">
            {!! nl2br(e($content->body)) !!}
        </div>

        <a href="{{ route('contents.public.index') }}" class="inline-flex mt-6 px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-sm font-medium">
            Kembali ke daftar konten
        </a>
    </article>
</x-app-layout>
