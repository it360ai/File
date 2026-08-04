@extends('layouts.app')
@section('title', __('auth.reset_password'))
@section('content')
<section class="auth-section compact-auth"><div class="auth-card">
    <span class="eyebrow">{{ __('common.app_name') }}</span><h1>{{ __('auth.reset_password') }}</h1><p>{{ __('auth.reset_password_description') }}</p>
    @include('partials.form-errors')
    <form method="POST" action="{{ route('password.update') }}" class="form-stack">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="field-group"><label for="email">{{ __('auth.email') }}</label><input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required></div>
        <div class="field-group"><label for="password">{{ __('auth.new_password') }}</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
        <div class="field-group"><label for="password_confirmation">{{ __('auth.password_confirmation') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button button-primary button-full" type="submit">{{ __('auth.reset_password') }}</button>
    </form>
</div></section>
@endsection
