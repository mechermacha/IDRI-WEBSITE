<article @class(['card', 'pinned' => $announcement->is_pinned])>
    <div class="meta">
        <span>{{ $announcement->department?->tr('name') ?? __('idri.ann_company') }}</span>
        @if ($announcement->is_pinned)
            <span class="pill pill-live">{{ __('idri.ann_pinned') }}</span>
        @endif
    </div>
    <h3>{{ $announcement->tr('title') }}</h3>
    <p>{{ $announcement->tr('body') }}</p>
    <div class="muted">
        @if ($announcement->published_at)
            {{ $announcement->published_at->translatedFormat('j F Y') }}
        @endif
        @if ($announcement->expires_at)
            · {{ __('idri.ann_until') }} {{ $announcement->expires_at->translatedFormat('j F Y') }}
        @endif
    </div>
</article>
