@extends('layouts.app')
@section('title', __('auth.two_factor_title'))
@section('content')
<section class="auth-section compact-auth"><div class="auth-card">
    <span class="eyebrow">{{ __('common.app_name') }}</span><h1>{{ __('auth.two_factor_title') }}</h1><p>{{ __('auth.two_factor_description') }}</p>
    @include('partials.form-errors')
    <form method="POST" action="{{ route('two-factor.login.store') }}" class="form-stack" data-two-factor-form>@csrf
        <div class="field-group" data-auth-code><label for="code">{{ __('auth.two_factor_code') }}</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus></div>
        <div class="field-group" data-recovery-code hidden><label for="recovery_code">{{ __('auth.two_factor_recovery_code') }}</label><input id="recovery_code" name="recovery_code" autocomplete="one-time-code"></div>
        <button class="button button-primary button-full" type="submit">{{ __('auth.login') }}</button>
        <button class="text-button" type="button" data-recovery-toggle data-use-recovery="{{ __('auth.use_recovery_code') }}" data-use-code="{{ __('auth.use_authentication_code') }}">{{ __('auth.use_recovery_code') }}</button>
    </form>
</div></section>
@endsection
