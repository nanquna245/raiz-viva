<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $areaSlug = $request->query('area');
        $status = in_array($request->query('status'), Project::STATUSES, true) ? $request->query('status') : null;

        $projects = Project::published()
            ->with(['area', 'regions'])
            ->when($areaSlug, fn ($q) => $q->whereHas('area', fn ($a) => $a->where('slug', $areaSlug)))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.projects.index', [
            'projects' => $projects,
            'areas' => Area::orderBy('sort')->get(),
            'currentArea' => $areaSlug,
            'currentStatus' => $status,
        ]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        $project->load(['area', 'regions']);

        $related = Project::published()
            ->with(['area', 'regions'])
            ->where('area_id', $project->area_id)
            ->whereKeyNot($project->id)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.projects.show', compact('project', 'related'));
    }
}