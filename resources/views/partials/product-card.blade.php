<article class="card">
    <div class="meta">
        <span>{{ $product->category->tr('name') }}</span>
        <span class="pill {{ $product->availability === 'ready_made' ? 'pill-live' : '' }}">{{ __('idri.furn_' . $product->availability) }}</span>
    </div>
    <h3>{{ $product->tr('name') }}</h3>
    @if ($product->dimensions)
        <div class="spec">{{ $product->dimensions }}</div>
    @endif
    @if ($product->tr('materials'))
        <p>{{ $product->tr('materials') }}</p>
    @endif
    <strong>
        @if ($product->quotation_only || ! $product->indicative_price)
            {{ __('idri.furn_quote_only') }}
        @else
            {{ __('idri.furn_indicative') }}: {{ number_format((float) $product->indicative_price, 0) }}
        @endif
    </strong>
    <div class="muted">{{ __('idri.photo_soon') }}</div>
</article>
