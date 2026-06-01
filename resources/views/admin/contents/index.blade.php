<x-app-layout>
    <x-slot name="header">
        Kelola Konten
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        @if (session('status'))
            <x-status-alert class="mb-4">
                {{ session('status') }}
            </x-status-alert>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-semibold">Daftar Konten Saya</h3>
            <a href="{{ route('admin.contents.create') }}" class="inline-flex px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
                Buat Konten
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-200">
                        <th class="py-3 pe-3">Judul</th>
                        <th class="py-3 pe-3">Slug</th>
                        <th class="py-3 pe-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contents as $content)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 pe-3 font-medium">{{ $content->title }}</td>
                            <td class="py-3 pe-3">{{ $content->slug }}</td>
                            <td class="py-3 pe-3">
                                @if ($content->published_at)
                                    <x-status-badge type="success">Publik</x-status-badge>
                                @else
                                    <x-status-badge type="warning">Draft</x-status-badge>
                                @endif
                            </td>
                            <td class="py-3 text-right space-x-2">
                                <x-action-link href="{{ route('admin.contents.edit', $content) }}">
                                    Edit
                                </x-action-link>
                                <form method="POST" action="{{ route('admin.contents.destroy', $content) }}" class="inline-block" onsubmit="return confirm('Hapus konten ini?')">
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
                            <td colspan="4" class="py-6 text-center text-slate-500">Belum ada konten.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $contents->links() }}
        </div>
    </div>
</x-app-layout>
