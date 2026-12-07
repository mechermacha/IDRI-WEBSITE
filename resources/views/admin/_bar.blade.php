<div class="admin-bar">
    <a href="{{ route('admin.dashboard') }}">{{ __('idri.admin_title') }}</a>
    <a href="{{ route('admin.announcements.index') }}">{{ __('idri.admin_announcements') }}</a>
    <a href="{{ route('admin.messages.index') }}">{{ __('idri.admin_messages') }}</a>
    <span class="muted" style="margin-left:auto">
        {{ __('idri.admin_welcome') }} {{ auth()->user()->name }}
        ({{ __('idri.admin_role_' . auth()->user()->role) }})
    </span>
</div>
@if (session('status'))
    <div class="flash" role="status">{{ session('status') }}</div>
@endif
