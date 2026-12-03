@extends('layouts.site')

@section('title', $project->translate('title'))

@section('content')
    @include('partials.page-header', [
        'title' => $project->translate('title'),
        'crumbs' => [
            __('site.nav.projects') => route('projects.index'),
            $project->translate('title') => null,
        ],
    ])

    <section class="container pt-5 pb-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8 d-flex flex-column gap-4">
                <img src="{{ $project->imageUrl() }}" alt="" class="detail-img d-block">

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    @if ($project->area)
                        <span class="chip {{ $project->area->chipClass() }}">{{ $project->area->translate('name') }}</span>
                    @endif
                    <span class="status-label status-{{ $project->status }}">{{ __('site.status.' . $project->status) }}</span>
                </div>

                @if ($project->translate('summary'))
                    <p class="detail-summary mb-0">{{ $project->translate('summary') }}</p>
                @endif

                @if ($project->translate('body'))
                    {{-- Texto do painel (editor de texto rico), limpo de scripts e código perigoso --}}
                    <div class="rich-text">{!! str($project->translate('body'))->sanitizeHtml() !!}</div>
                @endif

                <a href="{{ route('projects.index') }}" class="link-more">{{ __('site.projects.back') }}</a>
            </div>

            <aside class="col-lg-4">
                <div class="details-box">
                    <h2 class="h5 mb-4">{{ __('site.projects.details') }}</h2>
                    <dl class="mb-0">
                        @if ($project->area)
                            <dt>{{ __('site.projects.area') }}</dt>
                            <dd>{{ $project->area->translate('name') }}</dd>
                        @endif
                        <dt>{{ __('site.projects.regions') }}</dt>
                        <dd>{{ $project->regions->pluck('name')->join(', ') ?: '—' }}</dd>
                        <dt>{{ __('site.projects.period') }}</dt>
                        <dd>{{ $project->period() }}</dd>
                        <dt>{{ __('site.projects.state') }}</dt>
                        <dd class="status-{{ $project->status }}">{{ __('site.status.' . $project->status) }}</dd>
                        <dt>{{ __('site.projects.beneficiaries') }}</dt>
                        <dd class="stat-value" style="font-size: 30px;">{{ $project->beneficiaries ?: '[0 000]' }}</dd>
                    </dl>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section section-sand">
            <div class="container">
                <h2 class="section-title mb-4">{{ __('site.projects.related', ['area' => $project->area?->translate('name')]) }}</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($related as $item)
                        <div class="col">
                            @include('partials.project-card', ['project' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection