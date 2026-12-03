@extends('layouts.site')

@section('title', __('site.news.title'))

@section('content')
@include('partials.page-header', [
        'title' => __('site.news.title'),
        'lead' => __('site.news.lead'),
        'crumbs' => [__('site.nav.news') => null],
        'image' => asset('img/maes.svg'),
    ])

<section class="container pt-5 pb-5 mb-lg-4">
        {{-- Filtro por área --}}
        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="{{ __('site.news.filter_area') }}">
            <a href="{{ route('news.index') }}"
               class="filter-pill {{ ! $currentArea ? 'on' : '' }}"
               @if (! $currentArea) aria-current="true" @endif>{{ __('site.news.all') }}</a>
            @foreach ($areas as $area)
                <a href="{{ route('news.index', ['area' => $area->slug]) }}"
                   class="filter-pill {{ $currentArea === $area->slug ? 'on' : '' }}"
                   @if ($currentArea === $area->slug) aria-current="true" @endif>{{ $area->translate('name') }}</a>
            @endforeach
        </div>

        @if ($posts->isEmpty())
            <div class="text-center py-5">
                <p class="text-secondary mb-3">{{ __('site.news.empty') }}</p>
                <a href="{{ route('news.index') }}" class="btn btn-rv btn-rv-navy">{{ __('site.news.clear') }}</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($posts as $post)
                    <div class="col">
                        @include('partials.news-card', ['post' => $post, 'showExcerpt' => true])
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrap mt-5">
                {{ $posts->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
@endsection