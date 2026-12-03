@php
    $locales = ['pt' => 'Português', 'fr' => 'Français', 'en' => 'English'];
    $current = app()->getLocale();

    // Mesmo endereço noutra língua: troca só o primeiro segmento (/pt/... → /fr/...)
    $rest = implode('/', array_slice(request()->segments(), 1));
    $query = request()->getQueryString();
    $switchUrl = fn (string $l) => url($l . ($rest ? '/' . $rest : '')) . ($query ? '?' . $query : '');

    $nav = [
        'home' => 'home',
        'about' => 'about',
        'projects.index' => 'projects',
        'news.index' => 'news',
        'gallery.index' => 'gallery',
        'documents.index' => 'documents',
        'contact' => 'contact',
    ];
@endphp
<!doctype html>
<html lang="{{ $current }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ __('site.org_name') }}</title>
    <meta name="robots" content="noindex">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @php
        $waUrl = 'https://wa.me/' . config('site.gebatech.whatsapp') . '?text=' . rawurlencode(__('site.gebatech.whatsapp_message'));
    @endphp
    <div class="demo-bar">
        {{ __('site.demo_bar') }}
        <span class="d-none d-md-inline" aria-hidden="true">·</span>
        <a href="{{ $waUrl }}" class="demo-bar-cta" target="_blank" rel="noopener" aria-label="{{ __('site.gebatech.whatsapp_aria') }}">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/></svg>
            {{ __('site.gebatech.cta') }} {{ __('site.gebatech.whatsapp_cta') }}
        </a>
    </div>

    <header class="site-header">
        <nav class="navbar navbar-expand-xl" aria-label="{{ __('site.main_menu') }}">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-3 me-4" href="{{ route('home') }}">
                    <svg width="48" height="48" viewBox="0 0 48 48" aria-hidden="true">
                        <circle cx="24" cy="24" r="24" fill="#17325C"/>
                        <path d="M24 34V20" stroke="#FBF7F0" stroke-width="3" stroke-linecap="round"/>
                        <path d="M24 22c-6 0-9-4-9-9 5 0 9 3 9 9zM24 26c5 0 8-3 8-8-5 0-8 3-8 8z" fill="#E07A2E"/>
                        <path d="M16 36c3-2 5-2 8-2s5 0 8 2" stroke="#FBF7F0" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    </svg>
                    <span class="d-flex flex-column">
                        <span class="font-display brand-name">{{ __('site.org_name') }}</span>
                        <span class="brand-tagline d-none d-sm-inline">{{ __('site.org_tagline') }}</span>
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" aria-label="{{ __('site.menu') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav mx-auto gap-xl-4 pt-3 pt-xl-0">
                        @foreach ($nav as $routeName => $key)
                            @php $active = request()->routeIs(str_replace('.index', '.*', $routeName)); @endphp
                            <li class="nav-item align-self-start align-self-xl-auto">
                                <a class="nav-link text-nowrap {{ $active ? 'active' : '' }}"
                                   href="{{ route($routeName) }}"
                                   @if ($active) aria-current="page" @endif>
                                    {{ __('site.nav.' . $key) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex align-items-center gap-3 py-3 py-xl-0">
                        <div class="dropdown">
                            <button class="btn lang-toggle dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false"
                                    aria-label="{{ __('site.lang_label') }}: {{ $locales[$current] }}">
                                <img src="{{ asset('img/flags/' . $current . '.svg') }}" alt="" class="flag">
                                <span>{{ strtoupper($current) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-xl-end lang-menu">
                                @foreach ($locales as $code => $name)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 {{ $code === $current ? 'active' : '' }}"
                                           href="{{ $switchUrl($code) }}" hreflang="{{ $code }}" lang="{{ $code }}"
                                           @if ($code === $current) aria-current="true" @endif>
                                            <img src="{{ asset('img/flags/' . $code . '.svg') }}" alt="" class="flag">
                                            {{ $name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ route('contact') }}" class="btn btn-rv btn-rv-orange" style="min-height: 44px; padding: 0 18px;">
                            {{ __('site.support') }}
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container pt-5 pb-4">
            <div class="row g-4">
                <div class="col-md-4 d-flex flex-column gap-2">
                    <span class="font-display text-white" style="font-size: 22px;">{{ __('site.org_name') }}</span>
                    <p class="mb-0">{{ __('site.footer.about') }}</p>
                </div>
                <div class="col-md-4 d-flex flex-column gap-2">
                    <span class="footer-title">{{ __('site.footer.pages') }}</span>
                    <a href="{{ route('about') }}">{{ __('site.nav.about') }}</a>
                    <a href="{{ route('projects.index') }}">{{ __('site.nav.projects') }}</a>
                    <a href="{{ route('documents.index') }}">{{ __('site.nav.documents') }}</a>
                </div>
                <div class="col-md-4 d-flex flex-column gap-2">
                    <span class="footer-title">{{ __('site.footer.contacts') }}</span>
                    <span>{{ __('site.footer.phone') }}</span>
                    <span>{{ __('site.footer.email') }}</span>
                    <span>{{ __('site.footer.address') }}</span>
                </div>
            </div>
        </div>
        <div class="container footer-bottom py-3 d-flex flex-wrap justify-content-between gap-2">
            <span>{{ __('site.footer.copyright', ['year' => now()->year]) }}</span>
            <span class="d-inline-flex flex-wrap align-items-center gap-2">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="footer-credit">{{ __('site.gebatech.made_by_link') }}</a>
                <span aria-hidden="true">·</span>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="footer-credit d-inline-flex align-items-center gap-1" aria-label="{{ __('site.gebatech.whatsapp_aria') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.1-4.6A8 8 0 1 1 21 12z"/></svg>
                    WhatsApp {{ config('site.gebatech.whatsapp_display') }}
                </a>
            </span>
        </div>
    </footer>

</body>
</html>