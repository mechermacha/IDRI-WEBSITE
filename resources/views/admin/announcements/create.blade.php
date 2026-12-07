@extends('layouts.app')

@section('title', __('idri.admin_new'))

@section('content')
    <div class="container page">
        @include('admin._bar')
        <h1 class="page-title" style="margin-bottom:20px">{{ __('idri.admin_new') }}</h1>
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="form-card" style="max-width:720px">
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
