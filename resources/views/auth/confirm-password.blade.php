@extends('layouts.app')
@section('title', __('auth.confirm_password'))
@section('content')
<section class="auth-section compact-auth"><div class="auth-card">
    <span class="eyebrow">{{ __('common.app_name') }}</span><h1>{{ __('auth.confirm_password') }}</h1><p>{{ __('auth.confirm_password_description') }}</p>
    @include('partials.form-errors')
    <form method="POST" action="{{ route('password.confirm.store') }}" class="form-stack">@csrf
        <div class="field-group"><label for="password">{{ __('auth.password') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required autofocus></div>
        <button class="button button-primary button-full" type="submit">{{ __('auth.confirm_password') }}</button>
    </form>
</div></section>
@endsection
