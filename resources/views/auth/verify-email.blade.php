@extends('layouts.app')
@section('title', __('auth.verify_email'))
@section('content')
<section class="auth-section compact-auth"><div class="auth-card">
    <span class="eyebrow">{{ __('common.app_name') }}</span><h1>{{ __('auth.verify_email') }}</h1><p>{{ __('auth.verify_email_notice') }}</p>
    @if (session('status') === 'verification-link-sent')<div class="form-alert form-alert-success">{{ __('auth.verify_email_sent') }}</div>@endif
    <div class="auth-actions-stack">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="button button-primary button-full" type="submit">{{ __('auth.resend_verification') }}</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-ghost button-full" type="submit">{{ __('auth.logout') }}</button></form>
    </div>
</div></section>
@endsection
