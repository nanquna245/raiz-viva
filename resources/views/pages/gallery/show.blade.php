@extends('layouts.site')

@php
    $title = $album->translate('title');
    $urls = $album->imageUrls();
    $total = count($urls);
@endphp

@section('title', $title)

@section('content')
    @include('partials.page-header', [
        'title' => $title,
        'lead' => $album->translate('description'),
        'crumbs' => [
            __('site.nav.gallery') => route('gallery.index'),
            $title => null,
        ],
    ])

    <section class="container pt-5 pb-5">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            @if ($album->event_date)
                <span class="article-meta">{{ $album->event_date->isoFormat('LL') }}</span>
            @endif
            @if ($album->area)
                <span class="chip {{ $album->area->chipClass() }}">{{ $album->area->translate('name') }}</span>
            @endif
            <span class="article-meta">· {{ trans_choice('site.gallery.photos', $total) }}</span>
        </div>

        {{-- Miniaturas --}}
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach ($urls as $i => $url)
                <div class="col">
                    <button type="button" class="thumb-btn"
                            data-bs-toggle="modal" data-bs-target="#lightbox" data-slide-index="{{ $i }}"
                            aria-label="{{ __('site.gallery.open_image', ['n' => $i + 1]) }}">
                        <img src="{{ $url }}" alt="{{ __('site.gallery.image_alt', ['title' => $title, 'n' => $i + 1]) }}" loading="lazy">
                    </button>
                </div>
            @endforeach
        </div>

        <a href="{{ route('gallery.index') }}" class="link-more d-inline-block mt-5">{{ __('site.gallery.back') }}</a>
    </section>

    {{-- Janela com as imagens em tamanho grande --}}
    @if ($total > 0)
        <div class="modal fade lightbox" id="lightbox" tabindex="-1" aria-label="{{ $title }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-0">
                        <span class="lightbox-counter" aria-live="polite"
                              data-template="{{ __('site.gallery.image_of', ['n' => '__N__', 'total' => $total]) }}"></span>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="{{ __('site.gallery.close') }}"></button>
                    </div>
                    <div class="modal-body p-3">
                        <div id="lightboxCarousel" class="carousel slide" data-bs-touch="true">
                            <div class="carousel-inner">
                                @foreach ($urls as $i => $url)
                                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                        <img src="{{ $url }}" class="d-block mx-auto rounded-3"
                                             alt="{{ __('site.gallery.image_alt', ['title' => $title, 'n' => $i + 1]) }}">
                                    </div>
                                @endforeach
                            </div>
                            @if ($total > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#lightboxCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">{{ __('site.gallery.prev') }}</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#lightboxCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">{{ __('site.gallery.next') }}</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($others->isNotEmpty())
        <section class="section section-sand">
            <div class="container">
                <h2 class="section-title mb-4">{{ __('site.gallery.others') }}</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($others as $item)
                        <div class="col">
                            @include('partials.album-card', ['album' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection