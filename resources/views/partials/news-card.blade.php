<article class="news-card d-flex flex-column gap-2 h-100">
    <a href="{{ route('news.show', $post) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $post->imageUrl() }}" alt="" loading="lazy">
    </a>
    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
        <span class="news-date">{{ $post->published_at?->isoFormat('LL') }}</span>
        @if ($post->area)
            <span class="chip {{ $post->area->chipClass() }}">{{ $post->area->translate('name') }}</span>
        @endif
    </div>
    <h3>
        <a href="{{ route('news.show', $post) }}" class="title-link">{{ $post->translate('title') }}</a>
    </h3>
    @if (($showExcerpt ?? false) && $post->translate('excerpt'))
        <p>{{ $post->translate('excerpt') }}</p>
    @endif
    <a href="{{ route('news.show', $post) }}" class="link-more mt-auto">{{ __('site.home.read_more') }}</a>
</article>