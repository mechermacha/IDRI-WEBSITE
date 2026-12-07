@extends('layouts.app')

@section('title', __('idri.contact_title'))

@section('content')
    <div class="container page">
        <div class="two-col">
            <div>
                <div class="section-head">
                    <h1 class="page-title">{{ __('idri.contact_title') }}</h1>
                    <p>{{ __('idri.contact_sub') }}</p>
                </div>
                <dl class="details">
                    <div><dt>{{ __('idri.contact_address') }}</dt><dd>{{ __('idri.ph_address') }}</dd></div>
                    <div><dt>{{ __('idri.contact_phone') }}</dt><dd>{{ __('idri.ph_phone') }}</dd></div>
                    <div><dt>{{ __('idri.contact_email') }}</dt><dd>{{ __('idri.ph_email') }}</dd></div>
                    <div><dt>{{ __('idri.contact_hours') }}</dt><dd>{{ __('idri.ph_hours') }}</dd></div>
                    <div><dt>{{ __('idri.contact_whatsapp') }}</dt><dd>{{ __('idri.ph_whatsapp') }}</dd></div>
                </dl>
            </div>

            <div>
                @if (session('sent'))
                    <div class="flash" role="status">{{ __('idri.form_sent') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="form-card">
                    @csrf
                    <div class="field">
                        <label for="name">{{ __('idri.form_name') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120">
                        @error('name')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="contact">{{ __('idri.form_contact') }}</label>
                        <input id="contact" type="text" name="contact" value="{{ old('contact') }}" required maxlength="190">
                        @error('contact')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="department">{{ __('idri.form_department') }}</label>
                        <select id="department" name="department">
                            <option value="">{{ __('idri.form_general') }}</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->slug }}" @selected(old('department', $selected) === $department->slug)>{{ $department->tr('name') }}</option>
                            @endforeach
                        </select>
                        @error('department')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="message">{{ __('idri.form_message') }}</label>
                        <textarea id="message" name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea>
                        @error('message')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    {{-- Honeypot: hidden from people, filled in by spam bots --}}
                    <div class="hp" aria-hidden="true">
                        <label for="website">Website</label>
                        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <p class="hint">{{ __('idri.form_privacy') }}</p>
                    <button class="btn" type="submit" style="align-self:flex-start">{{ __('idri.form_send') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
