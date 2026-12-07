@extends('layouts.app')

@section('title', __('idri.admin_title'))

@section('content')
    <div class="container page">
        @include('admin._bar')

        <div class="stats">
            <div class="stat"><b>{{ $liveAnnouncements }}</b>{{ __('idri.admin_stat_live') }}</div>
            <div class="stat"><b>{{ $draftAnnouncements }}</b>{{ __('idri.admin_stat_drafts') }}</div>
            <div class="stat"><b>{{ $newMessages }}</b>{{ __('idri.admin_stat_messages') }}</div>
            <div class="stat"><b>{{ $projects }}</b>{{ __('idri.admin_stat_projects') }}</div>
        </div>

        <div class="actions">
            <a class="btn" href="{{ route('admin.announcements.create') }}">{{ __('idri.admin_new') }}</a>
            <a class="btn btn-ghost" style="color:var(--ink)" href="{{ route('admin.messages.index') }}">{{ __('idri.admin_messages') }}</a>
        </div>
    </div>
@endsection
