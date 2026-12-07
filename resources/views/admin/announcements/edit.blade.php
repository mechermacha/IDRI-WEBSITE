@extends('layouts.app')

@section('title', __('idri.admin_edit'))

@section('content')
    <div class="container page">
        @include('admin._bar')
        <h1 class="page-title" style="margin-bottom:20px">{{ __('idri.admin_edit') }}</h1>
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="form-card" style="max-width:720px">
            @method('PUT')
            @include('admin.announcements._form')
        </form>
    </div>
@endsection
