@extends('layouts.app')
@section('title', __('auth.register'))
@section('content')
<section class="auth-section">
    <div class="auth-shell">
        <div class="auth-panel auth-intro">
            <span class="eyebrow">{{ __('common.app_name') }}</span>
            <h1>{{ __('auth.register') }}</h1>
            <p>{{ __('auth.register_description') }}</p>
            <div class="auth-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
        </div>
        <div class="auth-panel auth-form-panel">
            @include('partials.form-errors')
            <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                @csrf
                <div class="field-grid">
                    <div class="field-group"><label for="name">{{ __('auth.name') }}</label><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus></div>
                    <div class="field-group"><label for="username">{{ __('auth.username') }}</label><input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required></div>
                </div>
                <div class="field-group"><label for="email">{{ __('auth.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
                <div class="field-grid">
                    <div class="field-group"><label for="password">{{ __('auth.password') }}</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
                    <div class="field-group"><label for="password_confirmation">{{ __('auth.confirm_password') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                </div>
                <button type="submit" class="button button-primary button-full button-large">{{ __('auth.register') }}</button>
            </form>
            <p class="auth-switch">{{ __('auth.already_registered') }} <a href="{{ route('login') }}">{{ __('auth.login') }}</a></p>
        </div>
    </div>
</section>
@endsection
