@extends('layouts.app')

@section('title', __('idri.admin_announcements'))

@section('content')
    <div class="container page">
        @include('admin._bar')

        <div class="actions" style="margin-bottom:20px">
            <a class="btn" href="{{ route('admin.announcements.create') }}">{{ __('idri.admin_new') }}</a>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty">{{ __('idri.admin_none') }}</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('idri.admin_title_en') }}</th>
                            <th>{{ __('idri.admin_scope') }}</th>
                            <th>{{ __('idri.admin_status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($announcements as $announcement)
                            <tr>
                                <td>
                                    <strong>{{ $announcement->title_en }}</strong>
                                    @if ($announcement->is_pinned)<span class="pill pill-live">{{ __('idri.ann_pinned') }}</span>@endif
                                    <div class="muted">
                                        @if ($announcement->published_at){{ $announcement->published_at->translatedFormat('j M Y H:i') }}@endif
                                        @if ($announcement->expires_at) · {{ __('idri.ann_until') }} {{ $announcement->expires_at->translatedFormat('j M Y') }}@endif
                                    </div>
                                </td>
                                <td>{{ $announcement->department?->tr('name') ?? __('idri.admin_company_wide') }}</td>
                                <td><span class="pill {{ $announcement->status === 'published' ? 'pill-live' : '' }}">{{ __('idri.admin_status_' . $announcement->status) }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-sm btn-ghost" style="color:var(--ink)" href="{{ route('admin.announcements.edit', $announcement) }}">{{ __('idri.admin_edit') }}</a>

                                        @if ($announcement->status !== 'published')
                                            <form method="POST" action="{{ route('admin.announcements.status', $announcement) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="published">
                                                <button class="btn btn-sm" type="submit">{{ __('idri.admin_publish') }}</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.announcements.status', $announcement) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="draft">
                                                <button class="btn btn-sm btn-ghost" style="color:var(--ink)" type="submit">{{ __('idri.admin_unpublish') }}</button>
                                            </form>
                                        @endif

                                        @if ($announcement->status !== 'archived')
                                            <form method="POST" action="{{ route('admin.announcements.status', $announcement) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="archived">
                                                <button class="btn btn-sm btn-ghost" style="color:var(--ink)" type="submit">{{ __('idri.admin_archive') }}</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                              onsubmit="return confirm('{{ __('idri.admin_delete_confirm') }}')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">{{ __('idri.admin_delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $announcements->links('vendor.pagination.idri') }}
        @endif
    </div>
@endsection
