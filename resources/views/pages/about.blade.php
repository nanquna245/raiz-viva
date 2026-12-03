@extends('layouts.site')
@section('title', __('site.about.title'))
@section('content')
    @include('partials.page-header', [
        'title' => __('site.about.title'),
        'lead' => $about->text('lead'),
        'crumbs' => [__('site.nav.about') => null],
        'image' => asset('img/horta.svg'),
    ])

    {{-- ===== Quem somos ===== --}}
    <section class="container pt-5 mt-lg-3 pb-4">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 d-flex flex-column gap-3">
                <span class="chip chip-sand align-self-start">{{ __('site.about.who_chip') }}</span>
                <h2 class="section-title mt-0">{{ $about->text('who_title') }}</h2>
                @foreach ($about->paragraphs('who_text') as $paragraph)
                    <p class="about-text mb-0">{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="col-lg-6">
                <img src="{{ $about->imageUrl() }}" alt="{{ __('site.about.image_alt') }}" class="about-img d-block">
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="info-box">
                    <h3>{{ __('site.about.mission') }}</h3>
                    <p>{{ $about->text('mission_text') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <h3>{{ __('site.about.vision') }}</h3>
                    <p>{{ $about->text('vision_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Valores ===== --}}
    @if (count($about->list('values')))
        <section class="container pt-5 pb-5">
            <div class="mb-4">
                <span class="chip chip-sand">{{ __('site.about.values_chip') }}</span>
                <h2 class="section-title">{{ $about->text('values_title') }}</h2>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($about->list('values') as $i => $value)
                    <div class="col">
                        <div class="info-box d-flex flex-column gap-2">
                            <span class="value-num">{{ sprintf('%02d', $i + 1) }}</span>
                            <h3 class="mb-0">{{ $value['title'] ?? '' }}</h3>
                            <p>{{ $value['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== História ===== --}}
    @if (count($about->list('history')))
        <section class="section section-sand">
            <div class="container">
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-4">
                        <span class="chip chip-white">{{ __('site.about.history_chip') }}</span>
                        <h2 class="section-title">{{ $about->text('history_title') }}</h2>
                    </div>
                    <div class="col-lg-8">
                        <div class="timeline">
                            @foreach ($about->list('history') as $step)
                                <div class="timeline-item">
                                    <span class="timeline-year">{{ $step['year'] ?? '' }}</span>
                                    <p>{{ $step['text'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== Onde trabalhamos ===== --}}
    <section class="container pt-5 mt-lg-3 pb-4">
        <div class="mb-4">
            <span class="chip chip-sand">{{ __('site.about.where_chip') }}</span>
            <h2 class="section-title">{{ $about->text('where_title') }}</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <p class="where-label mb-2">{{ __('site.about.regions') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($regions as $region)
                        <span class="region-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                            {{ $region->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <p class="where-label mb-2">{{ __('site.about.areas') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($areas as $area)
                        <a href="{{ route('projects.index', ['area' => $area->slug]) }}" class="chip {{ $area->chipClass() }} text-decoration-none" style="font-size: 13px; padding: 8px 14px;">
                            {{ $area->translate('name') }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($stats->isNotEmpty())
            <div class="stats-box mt-4">
                <div class="row row-cols-2 row-cols-lg-4 g-4">
                    @foreach ($stats as $stat)
                        <div class="col d-flex flex-column gap-1">
                            <span class="stat-value">{{ $stat->value }}</span>
                            <span class="stat-label">{{ $stat->translate('label') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <p class="note mt-2 ms-1 mb-0">{{ __('site.home.stats_note') }}</p>
        @endif
    </section>

    {{-- ===== Equipa e órgãos sociais ===== --}}
    <section class="container pt-5 pb-5">
        @if (count($about->list('team')))
            <div class="mb-4">
                <span class="chip chip-sand">{{ __('site.about.team_chip') }}</span>
                <h2 class="section-title">{{ $about->text('team_title') }}</h2>
                <p class="note mt-2 mb-0">{{ __('site.about.team_note') }}</p>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($about->list('team') as $person)
                    <div class="col">
                        <div class="team-card">
                            <span class="avatar" aria-hidden="true">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
                            </span>
                            <div class="team-name">{{ $person['name'] ?: __('site.about.name_placeholder') }}</div>
                            <div class="team-role">{{ $person['role'] ?? '' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($about->list('governance')))
            <div class="info-box mt-4">
                <h3 class="mb-3">{{ __('site.about.governance_title') }}</h3>
                <div class="row g-4">
                    @foreach ($about->list('governance') as $body)
                        <div class="col-md-4">
                            <div class="fw-semibold" style="color: var(--rv-navy);">{{ $body['title'] ?? '' }}</div>
                            <p class="mb-0">{{ $body['text'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('documents.index', ['category' => 'estatutos-governacao']) }}" class="link-more d-inline-block mt-3">{{ __('site.about.governance_link') }}</a>
            </div>
        @endif
    </section>

    {{-- ===== Chamada final ===== --}}
    <section class="container pb-5 mb-lg-3">
        <div class="cta-box d-flex flex-wrap gap-4 align-items-center justify-content-between">
            <div style="max-width: 640px;">
                <h2>{{ __('site.home.cta_title') }}</h2>
                <p>{{ __('site.home.cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-rv btn-rv-navy">{{ __('site.home.cta_button') }}</a>
        </div>
    </section>
@endsection