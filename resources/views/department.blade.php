@extends('layouts.app')

@section('title', $department->tr('name'))
@section('description', $department->tr('description'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ $department->tr('name') }}</h1>
            <p>{{ $department->tr('description') }}</p>
        </div>

        <div class="card" style="margin-bottom:32px">
            <h3>{{ __('idri.dept_services') }}</h3>
            <ul>
                @foreach ($department->tr('services') as $service)
                    <li>{{ $service }}</li>
                @endforeach
            </ul>
            <div class="actions">
                <a class="btn" href="{{ route('contact', ['department' => $department->slug]) }}">{{ __('idri.dept_ask') }}</a>
                @if ($department->slug === 'finishing-furniture')
                    <a class="btn btn-ghost" href="{{ route('furniture.index') }}">{{ __('idri.furn_all_link') }}</a>
                @endif
            </div>
        </div>

        @if ($announcements->isNotEmpty())
            <div class="section-head" style="margin-bottom:16px"><h2 style="font-size:26px">{{ __('idri.dept_announcements') }}</h2></div>
            <div class="grid" style="margin-bottom:32px">
                @foreach ($announcements as $announcement)
                    @include('partials.announcement-card', ['announcement' => $announcement])
                @endforeach
            </div>
        @endif

        <div class="section-head" style="margin-bottom:16px"><h2 style="font-size:26px">{{ __('idri.dept_projects') }}</h2></div>
        @if ($projects->isEmpty())
            <div class="empty">{{ __('idri.dept_no_projects') }}</div>
        @else
            <div class="grid">
                @foreach ($projects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        @endif
    </div>
@endsection
