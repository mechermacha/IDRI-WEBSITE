@extends('layouts.app')

@section('title', __('idri.nav_home'))

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero-text">
                <div class="eyebrow">{{ __('idri.hero_tag') }}</div>
                <h1>{{ __('idri.hero_title') }}</h1>
                <p>{{ __('idri.hero_sub') }}</p>
                <div class="actions">
                    <a class="btn" href="{{ route('contact') }}">{{ __('idri.cta_quote') }}</a>
                    <a class="btn btn-ghost" href="{{ route('projects.index') }}">{{ __('idri.cta_projects') }}</a>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <svg viewBox="0 0 360 270" style="width:100%;height:auto;display:block">
                    <g fill="none" stroke="#FFFFFF" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" opacity="0.9">
                        <line x1="12" y1="228" x2="348" y2="228"/>
                        <rect x="60" y="120" width="240" height="108"/>
                        <rect x="160" y="158" width="40" height="70"/>
                        <rect x="88" y="152" width="44" height="38"/>
                        <line x1="110" y1="152" x2="110" y2="190"/>
                        <rect x="228" y="152" width="44" height="38"/>
                        <line x1="250" y1="152" x2="250" y2="190"/>
                        <line x1="60" y1="120" x2="180" y2="66" opacity="0.5"/>
                        <line x1="300" y1="120" x2="180" y2="66" opacity="0.5"/>
                        <line x1="180" y1="66" x2="180" y2="120" opacity="0.5"/>
                    </g>
                    <polygon points="40,126 180,42 320,126" fill="none" stroke="#E0A526" stroke-width="3" stroke-linejoin="round"/>
                    <g stroke="#FFFFFF" stroke-width="1" fill="none" opacity="0.8">
                        <line x1="60" y1="244" x2="300" y2="244"/>
                        <line x1="60" y1="239" x2="60" y2="249"/>
                        <line x1="300" y1="239" x2="300" y2="249"/>
                        <line x1="336" y1="42" x2="336" y2="228"/>
                        <line x1="331" y1="42" x2="341" y2="42"/>
                        <line x1="331" y1="228" x2="341" y2="228"/>
                    </g>
                    <g fill="#FFFFFF" font-family="Inter, sans-serif" font-size="11" opacity="0.9">
                        <text x="180" y="260" text-anchor="middle">6.00 m</text>
                        <text x="330" y="140" text-anchor="end">+4.20 m</text>
                    </g>
                </svg>
            </div>
        </div>
    </section>

    {{-- Announcements and advertisements posted by admins (FR-06) --}}
    <section class="announce" id="announcements">
        <div class="container section">
            <div class="section-head">
                <h2>{{ __('idri.ann_title') }}</h2>
                <p>{{ __('idri.ann_sub') }}</p>
            </div>
            @if ($announcements->isEmpty())
                <div class="empty">
                    <strong>{{ __('idri.ann_empty_title') }}</strong>
                    {{ __('idri.ann_empty_text') }}
                </div>
            @else
                <div class="grid">
                    @foreach ($announcements as $announcement)
                        @include('partials.announcement-card', ['announcement' => $announcement])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section" id="departments">
        <div class="container">
            <div class="section-head">
                <h2>{{ __('idri.dept_title') }}</h2>
                <p>{{ __('idri.dept_sub') }}</p>
            </div>
            <div class="grid">
                @foreach ($departments as $department)
                    <article class="card">
                        <h3>{{ $department->tr('name') }}</h3>
                        <p>{{ $department->tr('description') }}</p>
                        <ul>
                            @foreach ($department->tr('services') as $service)
                                <li>{{ $service }}</li>
                            @endforeach
                        </ul>
                        <a class="more" href="{{ route('departments.show', $department) }}">{{ __('idri.dept_open') }}</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2>{{ __('idri.proj_title') }}</h2>
                <p>{{ __('idri.proj_sub') }}</p>
            </div>
            @if ($projects->isEmpty())
                <div class="empty">{{ __('idri.dept_no_projects') }}</div>
            @else
                <div class="grid">
                    @foreach ($projects as $project)
                        @include('partials.project-card', ['project' => $project])
                    @endforeach
                </div>
            @endif
            <p style="margin-top:16px"><a href="{{ route('projects.index') }}"><strong>{{ __('idri.proj_all') }}</strong></a></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2>{{ __('idri.furn_title') }}</h2>
                <p>{{ __('idri.furn_sub') }}</p>
            </div>
            @if ($products->isNotEmpty())
                <div class="grid">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
            <p style="margin-top:16px"><a href="{{ route('furniture.index') }}"><strong>{{ __('idri.furn_all_link') }}</strong></a></p>
            <div class="band">
                <div>
                    <h3>{{ __('idri.furn_custom_title') }}</h3>
                    <p>{{ __('idri.furn_custom_text') }}</p>
                </div>
                <a class="btn" href="{{ route('contact', ['department' => 'finishing-furniture']) }}">{{ __('idri.furn_custom_cta') }}</a>
            </div>
        </div>
    </section>
@endsection
