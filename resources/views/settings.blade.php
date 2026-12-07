@extends('layouts.app')

@section('title', __('idri.settings_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.settings_title') }}</h1>
            <p>{{ __('idri.settings_sub') }}</p>
        </div>

        @if (session('saved'))
            <div class="flash" role="status">{{ __('idri.settings_saved') }}</div>
        @endif

        <form method="POST" action="{{ route('settings.update') }}" class="form-card" style="max-width:640px">
            @csrf
            <fieldset style="border:0;padding:0;margin:0">
                <legend class="label" style="margin-bottom:8px">{{ __('idri.settings_language') }}</legend>
                <div class="radio-row">
                    <label><input type="radio" name="locale" value="sw" @checked($locale === 'sw')> Kiswahili</label>
                    <label><input type="radio" name="locale" value="en" @checked($locale === 'en')> English</label>
                </div>
            </fieldset>
            <fieldset style="border:0;padding:0;margin:0">
                <legend class="label" style="margin-bottom:8px">{{ __('idri.settings_theme') }}</legend>
                <div class="radio-row">
                    <label><input type="radio" name="theme" value="system" @checked($theme === 'system')> {{ __('idri.theme_system') }}</label>
                    <label><input type="radio" name="theme" value="light" @checked($theme === 'light')> {{ __('idri.theme_light') }}</label>
                    <label><input type="radio" name="theme" value="dark" @checked($theme === 'dark')> {{ __('idri.theme_dark') }}</label>
                </div>
            </fieldset>
            <button class="btn" type="submit" style="align-self:flex-start">{{ __('idri.settings_save') }}</button>
        </form>
    </div>
@endsection
