<article class="album-card">
    <a href="{{ route('gallery.show', $album) }}" class="album-cover" tabindex="-1" aria-hidden="true">
        <img src="{{ $album->coverOrFallback() }}" alt="" loading="lazy">
        <span class="photo-count">{{ trans_choice('site.gallery.photos', $album->imageCount()) }}</span>
    </a>
    <div class="p-4 d-flex flex-column gap-2 flex-grow-1">
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if ($album->event_date)
                <span class="news-date">{{ $album->event_date->isoFormat('LL') }}</span>
            @endif
            @if ($album->area)
                <span class="chip {{ $album->area->chipClass() }}">{{ $album->area->translate('name') }}</span>
            @endif
        </div>
        <h3>
            <a href="{{ route('gallery.show', $album) }}" class="title-link">{{ $album->translate('title') }}</a>
        </h3>
        <a href="{{ route('gallery.show', $album) }}" class="link-more mt-auto">{{ __('site.gallery.open') }}</a>
    </div>
</article>