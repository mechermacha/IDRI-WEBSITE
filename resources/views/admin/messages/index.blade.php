@extends('layouts.app')

@section('title', __('idri.admin_messages'))

@section('content')
    <div class="container page">
        @include('admin._bar')

        @if ($messages->isEmpty())
            <div class="empty">{{ __('idri.admin_none') }}</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('idri.admin_from') }}</th>
                            <th>{{ __('idri.form_message') }}</th>
                            <th>{{ __('idri.form_department') }}</th>
                            <th>{{ __('idri.admin_status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td>
                                    <strong>{{ $message->name }}</strong>
                                    <div class="muted">{{ $message->contact }}</div>
                                    <div class="muted">{{ __('idri.admin_received') }} {{ $message->created_at->translatedFormat('j M Y H:i') }}</div>
                                </td>
                                <td style="max-width:420px;white-space:pre-line">{{ $message->message }}</td>
                                <td>{{ $message->department?->tr('name') ?? __('idri.form_general') }}</td>
                                <td><span class="pill {{ $message->status === 'new' ? 'pill-live' : '' }}">{{ $message->status === 'new' ? __('idri.admin_new_msg') : __('idri.admin_handled') }}</span></td>
                                <td>
                                    @if ($message->status === 'new')
                                        <form method="POST" action="{{ route('admin.messages.handle', $message) }}">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm" type="submit">{{ __('idri.admin_mark_handled') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $messages->links('vendor.pagination.idri') }}
        @endif
    </div>
@endsection
