@extends('layouts.site')

@section('title', __('site.documents.title'))

@section('content')
@include('partials.page-header', [
        'title' => __('site.documents.title'),
        'lead' => __('site.documents.lead'),
        'crumbs' => [__('site.nav.documents') => null],
        'image' => asset('img/header-documentos.svg'),
    ])

    <section class="container pt-5 pb-5 mb-lg-4">
        <div class="row g-4 align-items-start">

            {{-- Categorias --}}
            <aside class="col-lg-3">
                <nav class="cat-box d-flex flex-row flex-lg-column flex-nowrap gap-2 gap-lg-1 overflow-auto" aria-label="{{ __('site.documents.categories') }}">
                    <span class="cat-box-title d-none d-lg-block">{{ __('site.documents.categories') }}</span>
                    <a href="{{ route('documents.index', array_filter(['q' => $search])) }}"
                       class="cat-link text-nowrap flex-shrink-0 {{ ! $currentCategory ? 'on' : '' }}"
                       @if (! $currentCategory) aria-current="true" @endif>
                        {{ __('site.documents.all') }} <span class="cat-count">{{ $total }}</span>
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('documents.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                           class="cat-link text-nowrap flex-shrink-0 {{ $currentCategory === $category->slug ? 'on' : '' }}"
                           @if ($currentCategory === $category->slug) aria-current="true" @endif>
                            {{ $category->translate('name') }} <span class="cat-count">{{ $category->documents_count }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            {{-- Pesquisa e lista --}}
            <div class="col-lg-9 d-flex flex-column gap-3">
                <form method="GET" action="{{ route('documents.index') }}" class="search-box" role="search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#5B6577" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <label for="doc-search" class="visually-hidden">{{ __('site.documents.search_label') }}</label>
                    <input id="doc-search" type="search" name="q" value="{{ $search }}"
                           placeholder="{{ __('site.documents.search_placeholder') }}">
                    @if ($currentCategory)
                        <input type="hidden" name="category" value="{{ $currentCategory }}">
                    @endif
                    <button type="submit" class="btn btn-rv btn-rv-navy">{{ __('site.documents.search_button') }}</button>
                </form>

                @if ($search !== '')
                    <p class="doc-meta mb-0" aria-live="polite">
                        {{ trans_choice('site.documents.results', $documents->total(), ['q' => $search]) }}
                    </p>
                @endif

                @forelse ($documents as $document)
                    <div class="doc-row">
                        <span class="pdf-badge" aria-hidden="true">PDF</span>
                        <span class="d-flex flex-column flex-grow-1" style="flex-basis: 260px;">
                            <span class="doc-title">{{ $document->translate('title') }}</span>
                            @if ($document->translate('description'))
                                <span class="doc-desc">{{ $document->translate('description') }}</span>
                            @endif
                            <span class="doc-meta">
                                {{ $document->category?->translate('name') }}
                                @if ($document->year) · {{ $document->year }} @endif
                                · {{ $document->sizeLabel() }}
                            </span>
                        </span>
                        <a href="{{ $document->fileUrl() }}" class="btn-download"
                           download="{{ $document->file_name }}" target="_blank" rel="noopener">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
                            {{ __('site.home.download') }}
                        </a>
                    </div>
                @empty
                    <div class="text-center py-5">
                @if ($search === '')
                    <p class="text-secondary mb-3">{{ __('site.documents.empty') }}</p>
                @endif
                        <a href="{{ route('documents.index') }}" class="btn btn-rv btn-rv-navy">{{ __('site.documents.clear') }}</a>
                    </div>
                @endforelse

                <div class="pagination-wrap mt-3">
                    {{ $documents->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </section>

    {{-- No telemóvel: desliza a lista de categorias até à categoria ativa --}}
    <script>
        (() => {
            const nav = document.querySelector('.cat-box');
            const active = nav?.querySelector('.cat-link.on');
            if (nav && active && nav.scrollWidth > nav.clientWidth) {
                nav.scrollLeft = active.offsetLeft - nav.offsetLeft - 16;
            }
        })();
    </script>
@endsection
