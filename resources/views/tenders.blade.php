@extends('layouts.app')

@section('title', __('idri.tenders_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.tenders_title') }}</h1>
            <p>{{ __('idri.tenders_sub') }}</p>
        </div>
        <div class="grid">
            <article class="card">
                <h3>{{ __('idri.tenders_in_title') }}</h3>
                <p>{{ __('idri.tenders_in_text') }}</p>
            </article>
            <article class="card">
                <h3>{{ __('idri.tenders_out_title') }}</h3>
                <p>{{ __('idri.tenders_out_text') }}</p>
                <p><strong style="color:var(--ink)">{{ __('idri.tenders_out_empty') }}</strong></p>
            </article>
        </div>
    </div>
@endsection
