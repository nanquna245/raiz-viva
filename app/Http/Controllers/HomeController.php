<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Document;
use App\Models\ImpactStat;
use App\Models\Post;
use App\Models\Project;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('pages.home', [
            'areas' => Area::orderBy('sort')->get(),
            'stats' => ImpactStat::orderBy('sort')->get(),
            'projects' => Project::published()
                ->with(['area', 'regions'])
                ->orderByDesc('is_featured')
                ->latest()
                ->take(6)
                ->get(),
            'posts' => Post::published()
                ->with('area')
                ->latest('published_at')
                ->take(3)
                ->get(),
            'documents' => Document::published()
                ->with('category')
                ->orderByDesc('year')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}