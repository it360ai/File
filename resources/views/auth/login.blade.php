@extends('layouts.app')
@section('title', __('auth.login'))
@section('content')
<section class="auth-section">
    <div class="auth-shell">
        <div class="auth-panel auth-intro">
            <span class="eyebrow">{{ __('common.app_name') }}</span>
            <h1>{{ __('auth.login') }}</h1>
            <p>{{ __('auth.login_description') }}</p>
            <div class="auth-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
        </div>
        <div class="auth-panel auth-form-panel">
            @include('partials.form-errors')
            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <div class="field-group">
                    <label for="email">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div class="field-group">
                    <div class="field-label-row">
                        <label for="password">{{ __('auth.password') }}</label>
                        <a href="{{ route('password.request') }}">{{ __('auth.forgot_password') }}</a>
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label class="check-field"><input type="checkbox" name="remember" value="1"><span>{{ __('auth.remember_me') }}</span></label>
                <button type="submit" class="button button-primary button-full button-large">{{ __('auth.login') }}</button>
            </form>

            @if (Route::has('passkey.login-options'))
                <div class="auth-divider"><span>{{ __('auth.or') }}</span></div>
                <button type="button" class="button button-secondary button-full" data-passkey-login>{{ __('auth.passkey_login') }}</button>
            @endif

            <p class="auth-switch">{{ __('auth.not_registered') }} <a href="{{ route('register') }}">{{ __('auth.register') }}</a></p>
        </div>
    </div>
</section>
@endsection
