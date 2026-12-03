@extends('layouts.site')

@section('title', __('site.projects.title'))

@section('content')
    @include('partials.page-header', [
        'title' => __('site.projects.title'),
        'lead' => __('site.projects.lead'),
        'crumbs' => [__('site.nav.projects') => null],
        'image' => asset('img/header-projetos.svg'),
    ])

    <section class="container pt-5 pb-5 mb-lg-4">
        {{-- Filtros --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="{{ __('site.projects.filter_area') }}">
                <a href="{{ route('projects.index', array_filter(['status' => $currentStatus])) }}"
                   class="filter-pill {{ ! $currentArea ? 'on' : '' }}"
                   @if (! $currentArea) aria-current="true" @endif>{{ __('site.projects.all') }}</a>
                @foreach ($areas as $area)
                    <a href="{{ route('projects.index', array_filter(['area' => $area->slug, 'status' => $currentStatus])) }}"
                       class="filter-pill {{ $currentArea === $area->slug ? 'on' : '' }}"
                       @if ($currentArea === $area->slug) aria-current="true" @endif>{{ $area->translate('name') }}</a>
                @endforeach
            </div>
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="{{ __('site.projects.filter_status') }}">
                @foreach (\App\Models\Project::STATUSES as $status)
                    @php $isOn = $currentStatus === $status; @endphp
                    <a href="{{ route('projects.index', array_filter(['area' => $currentArea, 'status' => $isOn ? null : $status])) }}"
                       class="filter-pill {{ $isOn ? 'on' : '' }}"
                       @if ($isOn) aria-current="true" @endif>{{ __('site.projects.filters.' . $status) }}</a>
                @endforeach
            </div>
        </div>

        {{-- Lista --}}
        @if ($projects->isEmpty())
            <div class="text-center py-5">
                <p class="text-secondary mb-3">{{ __('site.projects.empty') }}</p>
                <a href="{{ route('projects.index') }}" class="btn btn-rv btn-rv-navy">{{ __('site.projects.clear') }}</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($projects as $project)
                    <div class="col">
                        @include('partials.project-card', ['project' => $project, 'bordered' => true])
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrap mt-5">
                {{ $projects->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
@endsection