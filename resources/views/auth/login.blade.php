@extends('layouts.app')

@section('title', __('idri.login_title'))

@section('content')
    <div class="container page">
        <div class="section-head">
            <h1 class="page-title">{{ __('idri.login_title') }}</h1>
            <p>{{ __('idri.login_sub') }}</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="form-card" style="max-width:480px">
            @csrf
            <div class="field">
                <label for="email">{{ __('idri.login_email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')<div class="error" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">{{ __('idri.login_password') }}</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<div class="error" role="alert">{{ $message }}</div>@enderror
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> {{ __('idri.login_remember') }}</label>
            <button class="btn" type="submit" style="align-self:flex-start">{{ __('idri.login_submit') }}</button>
        </form>
    </div>
@endsection
