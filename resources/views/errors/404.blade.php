@php
    // A página de erro pode aparecer antes de a língua ser definida
    // (endereço inexistente): deteta-a a partir do endereço.
    $segment = request()->segment(1);
    $locale = in_array($segment, ['pt', 'fr', 'en'], true) ? $segment : 'pt';
    app()->setLocale($locale);
    \Illuminate\Support\Facades\URL::defaults(['locale' => $locale]);
@endphp

@extends('layouts.site')

@section('title', __('site.errors.404_title'))

@section('content')
    <section class="container py-5 my-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center d-flex flex-column align-items-center gap-3">

                {{-- Ilustração: rebento da Raiz Viva --}}
                <svg width="96" height="96" viewBox="0 0 48 48" aria-hidden="true">
                    <circle cx="24" cy="24" r="24" fill="#F1E8DA"/>
                    <path d="M24 34V20" stroke="#17325C" stroke-width="3" stroke-linecap="round"/>
                    <path d="M24 22c-6 0-9-4-9-9 5 0 9 3 9 9zM24 26c5 0 8-3 8-8-5 0-8 3-8 8z" fill="#E07A2E"/>
                    <path d="M16 36c3-2 5-2 8-2s5 0 8 2" stroke="#17325C" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                </svg>

                <span class="font-display" style="font-size: clamp(88px, 16vw, 160px); line-height: 1; color: var(--rv-orange);" aria-hidden="true">404</span>

                <h1 class="mb-0" style="font-size: clamp(30px, 4vw, 42px);">{{ __('site.errors.404_title') }}</h1>

                <p class="about-text mb-2" style="max-width: 560px;">{{ __('site.errors.404_text') }}</p>

                <a href="{{ route('home') }}" class="btn btn-rv btn-rv-navy">{{ __('site.errors.back_home') }}</a>

                <div class="mt-4 pt-3 w-100" style="border-top: 1px solid var(--rv-line);">
                    <p class="where-label mb-3">{{ __('site.errors.useful_links') }}</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('projects.index') }}" class="filter-pill">{{ __('site.nav.projects') }}</a>
                        <a href="{{ route('news.index') }}" class="filter-pill">{{ __('site.nav.news') }}</a>
                        <a href="{{ route('documents.index') }}" class="filter-pill">{{ __('site.nav.documents') }}</a>
                        <a href="{{ route('contact') }}" class="filter-pill">{{ __('site.nav.contact') }}</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection