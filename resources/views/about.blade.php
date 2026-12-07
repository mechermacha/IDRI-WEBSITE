@extends('layouts.app')

@section('title', __('idri.about_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.about_title') }}</h1>
            <p>{{ __('idri.about_sub') }}</p>
        </div>
        <div class="grid">
            @foreach (['history', 'mission', 'vision', 'values'] as $key)
                <div style="border-top:3px solid var(--ink);padding-top:14px">
                    <h2 style="font-size:20px;margin-bottom:8px">{{ __('idri.about_' . $key) }}</h2>
                    <p class="lead" style="font-size:15px">{{ __('idri.about_tbc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
