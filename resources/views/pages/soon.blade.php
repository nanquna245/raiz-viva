@extends('layouts.site')

@section('title', __('site.nav.' . $page))

@section('content')
    <section class="container py-5 my-5 text-center">
        <h1 class="mb-3">{{ __('site.nav.' . $page) }}</h1>
        <p class="text-secondary mb-0">{{ __('site.soon') }}</p>
    </section>
@endsection