<article class="card">
    <div class="meta">
        <span>{{ $project->department->tr('name') }}</span>
        <span class="pill {{ $project->status === 'ongoing' ? 'pill-live' : '' }}">{{ __('idri.status_' . $project->status) }}</span>
    </div>
    <h3>{{ $project->tr('title') }}</h3>
    <p>{{ $project->tr('description') }}</p>
    @if ($project->location)
        <div class="muted">{{ __('idri.proj_location') }}: {{ $project->location }}</div>
    @endif
    <div class="muted">{{ __('idri.photo_soon') }}</div>
</article>
