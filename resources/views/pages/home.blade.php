@extends('layouts.site')

@section('title', __('site.nav.home'))

@section('content')

    {{-- ===== Hero ===== --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 d-flex flex-column gap-4">
                    <span class="chip chip-on-navy align-self-start">{{ __('site.hero.chip') }}</span>
                    <h1 class="mb-0">{{ __('site.hero.title') }}</h1>
                    <p class="hero-lead mb-0">{{ __('site.hero.text') }}</p>
                    <div class="d-flex flex-wrap gap-3 mt-1">
                        <a href="{{ route('projects.index') }}" class="btn btn-rv btn-rv-orange">{{ __('site.hero.cta_projects') }}</a>
                        <a href="{{ route('contact') }}" class="btn btn-rv btn-rv-outline-light">{{ __('site.hero.cta_partner') }}</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('img/hero-escola.svg') }}" alt="{{ __('site.hero.image_alt') }}" class="hero-img d-block">
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Áreas ===== --}}
    <section class="container pt-5 mt-lg-4 pb-4">
        <div class="mb-4" style="max-width: 640px;">
            <span class="chip chip-sand">{{ __('site.home.areas_chip') }}</span>
            <h2 class="section-title">{{ __('site.home.areas_title') }}</h2>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach ($areas as $area)
                <div class="col">
                    <div class="area-card d-flex flex-column gap-3">
                        <span class="area-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $area->iconPath() }}"/>
                            </svg>
                        </span>
                        <h3>{{ $area->translate('name') }}</h3>
                        <p>{{ $area->translate('description') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== Números de impacto ===== --}}
    @if ($stats->isNotEmpty())
        <section class="container pt-4 pb-5">
            <div class="stats-box">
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
        </section>
    @endif

    {{-- ===== Projetos ===== --}}
    <section class="section section-sand">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="chip chip-white">{{ __('site.home.projects_chip') }}</span>
                    <h2 class="section-title">{{ __('site.home.projects_title') }}</h2>
                </div>
                <a href="{{ route('projects.index') }}" class="link-more">{{ __('site.home.projects_all') }}</a>
            </div>

            @if ($projects->isEmpty())
                <p class="text-secondary mb-0">{{ __('site.home.projects_empty') }}</p>
            @else
                <div class="carousel-rv" data-carousel>
                    <div class="carousel-track" tabindex="0" role="region" aria-label="{{ __('site.home.projects_title') }}">
                        @foreach ($projects as $project)
                            <div class="carousel-slide">
                                @include('partials.project-card', ['project' => $project])
                            </div>
                        @endforeach
                    </div>

                    <div class="carousel-nav d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="carousel-btn" data-carousel-prev aria-label="{{ __('site.home.prev_project') }}">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" class="carousel-btn" data-carousel-next aria-label="{{ __('site.home.next_project') }}">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ===== Notícias ===== --}}
    <section class="container pt-5 mt-lg-4 pb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="chip chip-sand">{{ __('site.home.news_chip') }}</span>
                <h2 class="section-title">{{ __('site.home.news_title') }}</h2>
            </div>
            <a href="{{ route('news.index') }}" class="link-more">{{ __('site.home.news_all') }}</a>
        </div>

        @if ($posts->isEmpty())
            <p class="text-secondary mb-0">{{ __('site.home.news_empty') }}</p>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($posts as $post)
                    <div class="col">
        @include('partials.news-card', ['post' => $post])
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ===== Documentos ===== --}}
    <section class="container pt-4 pb-5 mb-lg-4">
        <div class="docs-box">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 d-flex flex-column gap-3">
                    <span class="chip chip-blue align-self-start">{{ __('site.home.docs_chip') }}</span>
                    <h2 class="mb-0" style="font-size: 32px;">{{ __('site.home.docs_title') }}</h2>
                    <p class="mb-0" style="color: var(--rv-muted);">{{ __('site.home.docs_text') }}</p>
                    <a href="{{ route('documents.index') }}" class="btn btn-rv btn-rv-navy align-self-start mt-1">{{ __('site.home.docs_button') }}</a>
                </div>
                <div class="col-lg-6 d-flex flex-column gap-3">
                    @forelse ($documents as $document)
                        <a href="{{ $document->fileUrl() }}" class="doc-link" target="_blank" rel="noopener">
                            <span class="doc-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#B4561A" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M12 12v6M9 15l3 3 3-3"/></svg>
                            </span>
                            <span class="d-flex flex-column flex-grow-1">
                                <span class="fw-semibold">{{ $document->translate('title') }}</span>
                                <span class="note">{{ $document->sizeLabel() }}@if ($document->year) · {{ $document->year }}@endif</span>
                            </span>
                            <span class="fw-semibold small" style="color: var(--rv-navy);">{{ __('site.home.download') }}</span>
                        </a>
                    @empty
                        <p class="text-secondary mb-0">{{ __('site.home.docs_empty') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Parceiros (fictícios) ===== --}}
    <section class="partners">
        <div class="container py-5">
            <p class="partners-title text-center mb-4">{{ __('site.home.partners_title') }}</p>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @foreach (range(1, 5) as $n)
                    <div class="col">
                        <div class="partner-tile">
                            <img src="{{ asset('img/parceiro-' . $n . '.svg') }}" alt="{{ __('site.home.partner_alt', ['n' => $n]) }}" loading="lazy">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Chamada final ===== --}}
    <section class="container py-5 my-lg-3">
        <div class="cta-box d-flex flex-wrap gap-4 align-items-center justify-content-between">
            <div style="max-width: 640px;">
                <h2>{{ __('site.home.cta_title') }}</h2>
                <p>{{ __('site.home.cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-rv btn-rv-navy">{{ __('site.home.cta_button') }}</a>
        </div>
    </section>

@endsection