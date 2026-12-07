@extends('layouts.app')

@section('title', __('idri.proj_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.proj_title') }}</h1>
            <p>{{ __('idri.proj_sub') }}</p>
        </div>

        <form method="GET" action="{{ route('projects.index') }}" class="filters">
            <div class="field" style="flex:1 1 240px">
                <label for="q">{{ __('idri.proj_search') }}</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('idri.proj_search_ph') }}">
            </div>
            <div class="field" style="flex:1 1 220px">
                <label for="department">{{ __('idri.proj_department') }}</label>
                <select id="department" name="department">
                    <option value="">{{ __('idri.proj_all_depts') }}</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->slug }}" @selected(($filters['department'] ?? null) === $department->slug)>{{ $department->tr('name') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="flex:1 1 200px">
                <label for="status">{{ __('idri.proj_status') }}</label>
                <select id="status" name="status">
                    <option value="">{{ __('idri.proj_any_status') }}</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>{{ __('idri.status_' . $status) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn" type="submit">{{ __('idri.proj_apply') }}</button>
            <a class="btn btn-ghost" style="color:var(--ink)" href="{{ route('projects.index') }}">{{ __('idri.proj_clear') }}</a>
        </form>

        @if ($projects->isEmpty())
            <div class="empty">{{ __('idri.proj_none') }}</div>
        @else
            <div class="grid">
                @foreach ($projects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
            {{ $projects->links('vendor.pagination.idri') }}
        @endif
    </div>
@endsection
