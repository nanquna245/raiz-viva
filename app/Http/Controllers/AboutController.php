<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use App\Models\Area;
use App\Models\ImpactStat;
use App\Models\Region;

class AboutController extends Controller
{
    public function __invoke()
    {
        return view('pages.about', [
            'about' => AboutPage::current(),
            'areas' => Area::orderBy('sort')->get(),
            'regions' => Region::orderBy('sort')->get(),
            'stats' => ImpactStat::orderBy('sort')->get(),
        ]);
    }
}