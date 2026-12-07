@extends('layouts.app')

@section('title', __('idri.furn_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.furn_title') }}</h1>
            <p>{{ __('idri.furn_sub') }}</p>
        </div>

        <nav class="chips" aria-label="{{ __('idri.furn_title') }}">
            <a href="{{ route('furniture.index') }}" @class(['chip', 'on' => empty($filters['category'])])>{{ __('idri.furn_all') }}</a>
            @foreach ($categories as $category)
                <a href="{{ route('furniture.index', ['category' => $category->slug]) }}"
                   @class(['chip', 'on' => ($filters['category'] ?? null) === $category->slug])>{{ $category->tr('name') }}</a>
            @endforeach
        </nav>

        @if ($products->isEmpty())
            <div class="empty">{{ __('idri.furn_none') }}</div>
        @else
            <div class="grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            {{ $products->links('vendor.pagination.idri') }}
        @endif

        <div class="band">
            <div>
                <h3>{{ __('idri.furn_custom_title') }}</h3>
                <p>{{ __('idri.furn_custom_text') }}</p>
            </div>
            <a class="btn" href="{{ route('contact', ['department' => 'finishing-furniture']) }}">{{ __('idri.furn_custom_cta') }}</a>
        </div>
    </div>
@endsection
