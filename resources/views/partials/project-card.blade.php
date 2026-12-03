<article class="project-card {{ $bordered ?? false ? 'bordered' : '' }}">
    <a href="{{ route('projects.show', $project) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $project->imageUrl() }}" alt="" loading="lazy">
    </a>
    <div class="p-4 d-flex flex-column gap-2 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center gap-2">
            @if ($project->area)
                <span class="chip {{ $project->area->chipClass() }}">{{ $project->area->translate('name') }}</span>
            @endif
            <span class="status-label status-{{ $project->status }}">{{ __('site.status.' . $project->status) }}</span>
        </div>
        <h3>
            <a href="{{ route('projects.show', $project) }}" class="title-link">{{ $project->translate('title') }}</a>
        </h3>
        @if ($project->translate('summary'))
            <p>{{ $project->translate('summary') }}</p>
        @endif
        <div class="card-meta d-flex flex-wrap gap-2 gap-sm-4 mt-auto pt-2">
            <span class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                {{ $project->regions->pluck('name')->join(', ') ?: '—' }}
            </span>
            <span class="d-inline-flex align-items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                {{ $project->period() }}
            </span>
        </div>
        <a href="{{ route('projects.show', $project) }}" class="link-more" style="font-size: 15px;">{{ __('site.projects.view') }}</a>
    </div>
</article>