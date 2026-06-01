<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\View\View;

class PublicContentController extends Controller
{
    public function index(): View
    {
        $contents = Content::with('user')
            ->published()
            ->latest('published_at')
            ->paginate(9);

        return view('public.contents.index', [
            'contents' => $contents,
        ]);
    }

    public function show(Content $content): View
    {
        abort_if(is_null($content->published_at), 404);

        $content->load('user');

        return view('public.contents.show', [
            'content' => $content,
        ]);
    }
}
