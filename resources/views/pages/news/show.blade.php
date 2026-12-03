@extends('layouts.site')

@section('title', $post->translate('title'))

@section('content')
    @include('partials.page-header', [
        'title' => $post->translate('title'),
        'crumbs' => [
            __('site.nav.news') => route('news.index'),
            $post->translate('title') => null,
        ],
    ])

    <section class="container pt-5 pb-5">
        <article class="article-wrap mx-auto d-flex flex-column gap-4">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="article-meta">
                    {{ __('site.news.published_on', ['date' => $post->published_at->isoFormat('LL')]) }}
                </span>
                @if ($post->area)
                    <span class="chip {{ $post->area->chipClass() }}">{{ $post->area->translate('name') }}</span>
                @endif
            </div>

            <img src="{{ $post->imageUrl() }}" alt="" class="detail-img d-block">

            @if ($post->translate('excerpt'))
                <p class="detail-summary mb-0">{{ $post->translate('excerpt') }}</p>
            @endif

            @if ($post->translate('body'))
                {{-- Texto do painel (editor de texto rico), limpo de scripts e código perigoso --}}
                <div class="rich-text">{!! str($post->translate('body'))->sanitizeHtml() !!}</div>
            @endif

            <a href="{{ route('news.index') }}" class="link-more">{{ __('site.news.back') }}</a>
        </article>
    </section>

    @if ($others->isNotEmpty())
        <section class="section section-sand">
            <div class="container">
                <h2 class="section-title mb-4">{{ __('site.news.others') }}</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($others as $item)
                        <div class="col">
                            @include('partials.news-card', ['post' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection