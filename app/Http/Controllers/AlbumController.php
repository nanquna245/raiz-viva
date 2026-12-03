<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Area;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $areaSlug = $request->query('area');

        $albums = Album::published()
            ->with('area')
            ->when($areaSlug, fn ($q) => $q->whereHas('area', fn ($a) => $a->where('slug', $areaSlug)))
            ->orderByDesc('event_date')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.gallery.index', [
            'albums' => $albums,
            'areas' => Area::orderBy('sort')->get(),
            'currentArea' => $areaSlug,
        ]);
    }

    public function show(Album $album)
    {
        abort_unless($album->is_published, 404);

        $album->load('area');

        $others = Album::published()
            ->with('area')
            ->whereKeyNot($album->id)
            ->orderByDesc('event_date')
            ->take(3)
            ->get();

        return view('pages.gallery.show', compact('album', 'others'));
    }
}