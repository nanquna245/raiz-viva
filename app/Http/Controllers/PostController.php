<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $areaSlug = $request->query('area');

        $posts = Post::published()
            ->with('area')
            ->when($areaSlug, fn ($q) => $q->whereHas('area', fn ($a) => $a->where('slug', $areaSlug)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.news.index', [
            'posts' => $posts,
            'areas' => Area::orderBy('sort')->get(),
            'currentArea' => $areaSlug,
        ]);
    }

    public function show(Post $post)
    {
        // Só notícias publicadas e com data já passada
        abort_unless(
            $post->is_published && $post->published_at && $post->published_at->isPast(),
            404
        );

        $post->load('area');

        $others = Post::published()
            ->with('area')
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.news.show', compact('post', 'others'));
    }
}