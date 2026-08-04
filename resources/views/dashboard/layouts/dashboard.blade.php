@extends('layouts.app')

@section('content')
<section class="dashboard-section">
    <div class="site-container dashboard-shell">
        <aside class="dashboard-sidebar">
            <div class="account-summary">
                @if ($user->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->display_name ?: $user->name }}" class="account-avatar">
                @else
                    <span class="account-avatar account-avatar-placeholder" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->display_name ?: $user->name, 0, 1)) }}</span>
                @endif
                <div><strong>{{ $user->display_name ?: $user->name }}</strong><span>{{ '@' . $user->username }}</span></div>
            </div>
            <nav class="dashboard-nav" aria-label="{{ __('navigation.account_navigation') }}">
                <a class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">{{ __('navigation.dashboard') }}</a>
                @if ($user->hasPermission('account.edit_profile'))<a class="{{ request()->routeIs('dashboard.profile*') ? 'is-active' : '' }}" href="{{ route('dashboard.profile') }}">{{ __('navigation.profile') }}</a>@endif
                @if ($user->hasPermission('account.manage_security'))<a class="{{ request()->routeIs('dashboard.security') ? 'is-active' : '' }}" href="{{ route('dashboard.security') }}">{{ __('navigation.security') }}</a>@endif
                <a class="{{ request()->routeIs('dashboard.preferences*') ? 'is-active' : '' }}" href="{{ route('dashboard.preferences') }}">{{ __('navigation.preferences') }}</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="dashboard-logout" type="submit">{{ __('navigation.logout') }}</button></form>
        </aside>
        <div class="dashboard-content">
            @if (session('status'))<div class="form-alert form-alert-success">{{ session('status') }}</div>@endif
            @include('partials.form-errors')
            @yield('dashboard-content')
        </div>
    </div>
</section>
@endsection
