<x-app-layout>
    <x-slot name="header">
        Edit Konten
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <form method="POST" action="{{ route('admin.contents.update', $content) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Judul</label>
                <input name="title" value="{{ old('title', $content->title) }}" class="w-full rounded-lg border-slate-300" required>
                @error('title')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Slug</label>
                <input name="slug" value="{{ old('slug', $content->slug) }}" class="w-full rounded-lg border-slate-300" required>
                @error('slug')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ringkasan</label>
                <textarea name="excerpt" rows="2" class="w-full rounded-lg border-slate-300">{{ old('excerpt', $content->excerpt) }}</textarea>
                @error('excerpt')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Isi Konten</label>
                <textarea name="body" rows="10" class="w-full rounded-lg border-slate-300" required>{{ old('body', $content->body) }}</textarea>
                @error('body')<p class="text-rose-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_published" value="1" class="rounded border-slate-300" @checked(old('is_published', (bool) $content->published_at))>
                <span class="text-sm">Publikasikan sekarang</span>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
                    Update
                </button>
                <a href="{{ route('admin.contents.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-sm font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
