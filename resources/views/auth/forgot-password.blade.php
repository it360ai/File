@extends('layouts.app')
@section('title', __('auth.forgot_password'))
@section('content')
<section class="auth-section compact-auth"><div class="auth-card">
    <span class="eyebrow">{{ __('common.app_name') }}</span>
    <h1>{{ __('auth.forgot_password') }}</h1><p>{{ __('auth.forgot_password_description') }}</p>
    @include('partials.form-errors')
    @if (session('status'))<div class="form-alert form-alert-success">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}" class="form-stack">
        @csrf
        <div class="field-group"><label for="email">{{ __('auth.email') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
        <button class="button button-primary button-full" type="submit">{{ __('auth.send_reset_link') }}</button>
    </form>
</div></section>
@endsection
