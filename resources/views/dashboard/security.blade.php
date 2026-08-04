@extends('dashboard.layouts.dashboard')
@section('title', __('account.security'))
@section('dashboard-content')
<div class="dashboard-heading"><span class="eyebrow">{{ __('account.title') }}</span><h1>{{ __('account.security') }}</h1><p>{{ __('account.security_description') }}</p></div>
<div class="security-grid">
    <section class="dashboard-form-card">
        <h2>{{ __('account.change_password') }}</h2>
        <form method="POST" action="{{ route('user-password.update') }}" class="form-stack">@csrf @method('PUT')
            <div class="field-group"><label for="current_password">{{ __('auth.current_password') }}</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
            <div class="field-group"><label for="password">{{ __('auth.new_password') }}</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
            <div class="field-group"><label for="password_confirmation">{{ __('auth.password_confirmation') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
            <button class="button button-primary" type="submit">{{ __('account.change_password') }}</button>
        </form>
    </section>

    <section class="dashboard-form-card">
        <h2>{{ __('account.two_factor_authentication') }}</h2>
        <p>{{ $user->two_factor_confirmed_at ? __('account.two_factor_enabled') : __('account.two_factor_disabled') }}</p>
        @if (! $user->two_factor_secret)
            <form method="POST" action="{{ route('two-factor.enable') }}">@csrf<button class="button button-secondary" type="submit">{{ __('account.enable_two_factor') }}</button></form>
        @elseif (! $user->two_factor_confirmed_at)
            <div class="two-factor-setup" data-two-factor-setup data-qr-url="{{ route('two-factor.qr-code') }}" data-recovery-url="{{ route('two-factor.recovery-codes') }}"></div>
            <form method="POST" action="{{ route('two-factor.confirm') }}" class="form-stack">@csrf
                <div class="field-group"><label for="code">{{ __('auth.two_factor_code') }}</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required></div>
                <button class="button button-primary" type="submit">{{ __('account.confirm_two_factor') }}</button>
            </form>
        @else
            <div class="two-factor-setup" data-recovery-url="{{ route('two-factor.recovery-codes') }}"></div>
            <form method="POST" action="{{ route('two-factor.disable') }}">@csrf @method('DELETE')<button class="button button-danger" type="submit">{{ __('account.disable_two_factor') }}</button></form>
        @endif
    </section>

    <section class="dashboard-form-card security-span">
        <h2>{{ __('account.passkeys') }}</h2><p>{{ __('account.passkeys_description') }}</p>
        <div class="passkey-register-row">
            <input type="text" data-passkey-name placeholder="{{ __('account.passkey_name') }}" maxlength="255">
            <button type="button" class="button button-secondary" data-passkey-register>{{ __('account.add_passkey') }}</button>
        </div>
        <div class="passkey-list">
            @forelse ($user->passkeys as $passkey)
                <div class="passkey-item"><div><strong>{{ $passkey->name }}</strong><span>{{ $passkey->created_at?->diffForHumans() }}</span></div><form method="POST" action="{{ route('passkey.destroy', $passkey) }}">@csrf @method('DELETE')<button class="text-button danger" type="submit">{{ __('common.delete') }}</button></form></div>
            @empty
                <p class="muted-text">{{ __('account.no_passkeys') }}</p>
            @endforelse
        </div>
    </section>

    <section class="dashboard-form-card security-span">
        <h2>{{ __('account.active_sessions') }}</h2>
        <p>{{ __('account.active_sessions_description') }}</p>

        @if ($sessions->isNotEmpty())
            <div class="session-list">
                @foreach ($sessions as $session)
                    <article class="session-item">
                        <div>
                            <strong>{{ $session->is_current ? __('account.current_session') : __('account.other_session') }}</strong>
                            <span>{{ $session->user_agent ? \Illuminate\Support\Str::limit($session->user_agent, 90) : __('account.unknown_device') }}</span>
                            <small>{{ __('account.session_meta', ['ip' => $session->ip_address ?: __('common.unknown'), 'date' => $session->last_activity_at->diffForHumans()]) }}</small>
                        </div>
                        @if ($session->is_current)
                            <span class="status-pill status-pill-success">{{ __('account.current') }}</span>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($sessions->contains(fn ($session) => ! $session->is_current))
                <form method="POST" action="{{ route('dashboard.security.sessions.revoke') }}" class="form-stack session-revoke-form">
                    @csrf
                    <div class="field-group">
                        <label for="session_current_password">{{ __('auth.current_password') }}</label>
                        <input id="session_current_password" name="current_password" type="password" autocomplete="current-password" required>
                    </div>
                    <button class="button button-danger" type="submit">{{ __('account.revoke_other_sessions') }}</button>
                </form>
            @endif
        @else
            <p class="muted-text">{{ __('account.sessions_unavailable') }}</p>
        @endif
    </section>

</div>
@endsection
