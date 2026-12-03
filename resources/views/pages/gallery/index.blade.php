@extends('layouts.site')

@section('title', __('site.gallery.title'))

@section('content')
    @include('partials.page-header', [
        'title' => __('site.gallery.title'),
        'lead' => __('site.gallery.lead'),
        'crumbs' => [__('site.nav.gallery') => null],
        'image' => asset('img/header-galeria.svg'),
    ])

    <section class="container pt-5 pb-5 mb-lg-4">
        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="{{ __('site.gallery.filter_area') }}">
            <a href="{{ route('gallery.index') }}"
               class="filter-pill {{ ! $currentArea ? 'on' : '' }}"
               @if (! $currentArea) aria-current="true" @endif>{{ __('site.gallery.all') }}</a>
            @foreach ($areas as $area)
                <a href="{{ route('gallery.index', ['area' => $area->slug]) }}"
                   class="filter-pill {{ $currentArea === $area->slug ? 'on' : '' }}"
                   @if ($currentArea === $area->slug) aria-current="true" @endif>{{ $area->translate('name') }}</a>
            @endforeach
        </div>

        @if ($albums->isEmpty())
            <div class="text-center py-5">
                <p class="text-secondary mb-3">{{ __('site.gallery.empty') }}</p>
                <a href="{{ route('gallery.index') }}" class="btn btn-rv btn-rv-navy">{{ __('site.gallery.clear') }}</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($albums as $album)
                    <div class="col">
                        @include('partials.album-card', ['album' => $album])
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrap mt-5">
                {{ $albums->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
@endsection