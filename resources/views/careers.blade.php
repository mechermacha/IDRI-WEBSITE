@extends('layouts.app')

@section('title', __('idri.careers_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.careers_title') }}</h1>
            <p>{{ __('idri.careers_text') }}</p>
        </div>

        <h2 style="font-size:20px;margin-bottom:12px">{{ __('idri.careers_skills_label') }}</h2>
        <div class="chips">
            @foreach (__('idri.careers_skills') as $skill)
                <span class="chip">{{ $skill }}</span>
            @endforeach
        </div>

        <h2 style="font-size:20px;margin-bottom:12px">{{ __('idri.dept_title') }}</h2>
        <div class="chips">
            @foreach ($departments as $department)
                <a class="chip" href="{{ route('departments.show', $department) }}">{{ $department->tr('name') }}</a>
            @endforeach
        </div>

        <p class="lead" style="border-left:3px solid var(--acc);padding-left:14px;max-width:62ch">{{ __('idri.careers_note') }}</p>
        <p style="margin-top:20px"><a class="btn" href="{{ route('contact') }}">{{ __('idri.nav_contact') }}</a></p>
    </div>
@endsection
