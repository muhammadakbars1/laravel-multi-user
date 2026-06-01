<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContentRequest;
use App\Http\Requests\Admin\UpdateContentRequest;
use App\Models\Content;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Content::class);

        $contents = Content::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('admin.contents.index', [
            'contents' => $contents,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Content::class);

        return view('admin.contents.create');
    }

    public function store(StoreContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $content = Content::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        ActivityLogger::record('content.created', $content, 'Konten dibuat.');

        return redirect()
            ->route('admin.contents.index')
            ->with('status', 'Konten berhasil dibuat.');
    }

    public function show(Content $content): RedirectResponse
    {
        $this->authorize('view', $content);

        return redirect()->route('admin.contents.edit', $content);
    }

    public function edit(Content $content): View
    {
        $this->authorize('update', $content);

        return view('admin.contents.edit', [
            'content' => $content,
        ]);
    }

    public function update(UpdateContentRequest $request, Content $content): RedirectResponse
    {
        $validated = $request->validated();
        $wasPublished = (bool) $content->published_at;

        $content->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'published_at' => $request->boolean('is_published') ? ($content->published_at ?? now()) : null,
        ]);

        ActivityLogger::record('content.updated', $content, 'Konten diperbarui.');

        if (! $wasPublished && $content->published_at) {
            ActivityLogger::record('content.published', $content, 'Konten dipublikasi.');
        }

        return redirect()
            ->route('admin.contents.index')
            ->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $this->authorize('delete', $content);

        $content->delete();

        ActivityLogger::record('content.deleted', $content, 'Konten dihapus.');

        return redirect()
            ->route('admin.contents.index')
            ->with('status', 'Konten berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'konten';
        $slug = $baseSlug;
        $counter = 1;

        while (Content::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

}
