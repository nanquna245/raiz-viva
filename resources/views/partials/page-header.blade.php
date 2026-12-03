<section class="page-header {{ isset($image) ? 'page-header-with-image' : '' }}">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="{{ isset($image) ? 'col-lg-7' : 'col-12' }} d-flex flex-column gap-3">
                <nav class="crumbs" aria-label="breadcrumb">
                    <a href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
                    @foreach ($crumbs ?? [] as $label => $url)
                        / @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif
                    @endforeach
                </nav>
                <h1>{{ $title }}</h1>
                @if (filled($lead ?? null))
                    <p class="lead-text">{{ $lead }}</p>
                @endif
            </div>

            @isset($image)
                <div class="col-lg-5">
                    {{-- Ilustração decorativa (fictícia) --}}
                    <img src="{{ $image }}" alt="" class="page-header-img d-block">
                </div>
            @endisset
        </div>
    </div>
</section>
