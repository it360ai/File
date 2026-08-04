@extends('layouts.app')

@section('title', __('navigation.home'))
@section('meta_description', __('home.hero.description'))

@section('content')
    @if ($sections->isEmpty())
        <section class="hero-section">
            <div class="site-container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow">{{ __('home.eyebrow') }}</span>
                    <h1>{{ __('home.hero.title') }}</h1>
                    <p>{{ __('home.hero.description') }}</p>
                    <div class="hero-actions">
                        <a class="button button-primary button-large" href="#tools">{{ __('home.hero.action') }}</a>
                        @guest
                            <a class="button button-secondary button-large" href="{{ route('register') }}">{{ __('home.hero.secondary_action') }}</a>
                        @endguest
                    </div>
                    <div class="trust-row" aria-label="{{ __('home.features.title') }}">
                        <span>{{ __('home.features.localization.title') }}</span>
                        <span>{{ __('home.features.security.title') }}</span>
                        <span>{{ __('home.features.control.title') }}</span>
                    </div>
                </div>
                <div class="hero-visual" aria-hidden="true">
                    <div class="visual-orbit orbit-one"></div>
                    <div class="visual-orbit orbit-two"></div>
                    <div class="visual-core">
                        <span>{{ __('common.brand_mark') }}</span>
                    </div>
                    <div class="visual-card visual-card-one"><span></span><span></span><span></span></div>
                    <div class="visual-card visual-card-two"><span></span><span></span></div>
                </div>
            </div>
        </section>

        <section class="platform-section">
            <div class="site-container split-section">
                <div>
                    <span class="section-kicker">{{ __('home.eyebrow') }}</span>
                    <h2>{{ __('home.description.title') }}</h2>
                </div>
                <p>{{ __('home.description.description') }}</p>
            </div>
        </section>

        <section id="tools" class="tools-section">
            <div class="site-container">
                <div class="section-heading centered">
                    <span class="section-kicker">{{ __('home.tools_placeholder.badge') }}</span>
                    <h2>{{ __('home.tools_placeholder.title') }}</h2>
                    <p>{{ __('home.tools_placeholder.description') }}</p>
                </div>
                <div class="placeholder-grid">
                    @foreach (['convert', 'organize', 'create'] as $placeholder)
                        <article class="placeholder-card">
                            <span class="placeholder-icon" aria-hidden="true"></span>
                            <div class="placeholder-line is-wide"></div>
                            <div class="placeholder-line"></div>
                            <span class="placeholder-status">{{ __('home.tools_placeholder.badge') }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="feature-section">
            <div class="site-container">
                <div class="section-heading centered">
                    <h2>{{ __('home.features.title') }}</h2>
                </div>
                <div class="feature-grid">
                    @foreach (['localization', 'security', 'control'] as $feature)
                        <article class="feature-card">
                            <div class="feature-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                            <h3>{{ __('home.features.' . $feature . '.title') }}</h3>
                            <p>{{ __('home.features.' . $feature . '.description') }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="site-container">
                <div class="cta-panel">
                    <div>
                        <h2>{{ __('home.cta.title') }}</h2>
                        <p>{{ __('home.cta.description') }}</p>
                    </div>
                    @guest
                        <a class="button button-light button-large" href="{{ route('register') }}">{{ __('home.cta.action') }}</a>
                    @else
                        <a class="button button-light button-large" href="{{ auth()->user()->isAdminUser() ? url('/admin') : route('dashboard') }}">{{ __('navigation.dashboard') }}</a>
                    @endguest
                </div>
            </div>
        </section>
    @else
        @foreach ($sections as $section)
            @php($actionUrl = $section->resolvedActionUrl())

            @switch($section->type)
                @case('hero')
                    <section id="{{ $section->key }}" class="hero-section">
                        <div class="site-container hero-grid">
                            <div class="hero-copy">
                                <span class="eyebrow">{{ __('home.eyebrow') }}</span>
                                @if ($section->getLocalizedTitle())<h1>{{ $section->getLocalizedTitle() }}</h1>@endif
                                @if ($section->getLocalizedDescription())<p>{{ $section->getLocalizedDescription() }}</p>@endif
                                @if ($actionUrl && $section->getLocalizedActionLabel())
                                    <div class="hero-actions"><a class="button button-primary button-large" href="{{ $actionUrl }}">{{ $section->getLocalizedActionLabel() }}</a></div>
                                @endif
                                <div class="trust-row" aria-label="{{ __('home.features.title') }}">
                                    <span>{{ __('home.features.localization.title') }}</span>
                                    <span>{{ __('home.features.security.title') }}</span>
                                    <span>{{ __('home.features.control.title') }}</span>
                                </div>
                            </div>
                            <div class="hero-visual" aria-hidden="true">
                                <div class="visual-orbit orbit-one"></div>
                                <div class="visual-orbit orbit-two"></div>
                                <div class="visual-core"><span>{{ __('common.brand_mark') }}</span></div>
                                <div class="visual-card visual-card-one"><span></span><span></span><span></span></div>
                                <div class="visual-card visual-card-two"><span></span><span></span></div>
                            </div>
                        </div>
                    </section>
                    @break

                @case('content')
                    <section id="{{ $section->key }}" class="platform-section">
                        <div class="site-container split-section">
                            <div>
                                <span class="section-kicker">{{ __('home.eyebrow') }}</span>
                                @if ($section->getLocalizedTitle())<h2>{{ $section->getLocalizedTitle() }}</h2>@endif
                            </div>
                            <div>
                                @if ($section->getLocalizedDescription())<p>{{ $section->getLocalizedDescription() }}</p>@endif
                                @if ($actionUrl && $section->getLocalizedActionLabel())
                                    <a class="button button-secondary" href="{{ $actionUrl }}">{{ $section->getLocalizedActionLabel() }}</a>
                                @endif
                            </div>
                        </div>
                    </section>
                    @break

                @case('tools')
                    <section id="{{ $section->key === 'tools_placeholder' ? 'tools' : $section->key }}" class="tools-section">
                        <div class="site-container">
                            <div class="section-heading centered">
                                <span class="section-kicker">{{ __('home.tools_placeholder.badge') }}</span>
                                @if ($section->getLocalizedTitle())<h2>{{ $section->getLocalizedTitle() }}</h2>@endif
                                @if ($section->getLocalizedDescription())<p>{{ $section->getLocalizedDescription() }}</p>@endif
                            </div>
                            <div class="placeholder-grid">
                                @foreach (['convert', 'organize', 'create'] as $placeholder)
                                    <article class="placeholder-card">
                                        <span class="placeholder-icon" aria-hidden="true"></span>
                                        <div class="placeholder-line is-wide"></div>
                                        <div class="placeholder-line"></div>
                                        <span class="placeholder-status">{{ __('home.tools_placeholder.badge') }}</span>
                                    </article>
                                @endforeach
                            </div>
                            @if ($actionUrl && $section->getLocalizedActionLabel())
                                <div class="section-action"><a class="button button-primary" href="{{ $actionUrl }}">{{ $section->getLocalizedActionLabel() }}</a></div>
                            @endif
                        </div>
                    </section>
                    @break

                @case('cta')
                    <section id="{{ $section->key }}" class="cta-section">
                        <div class="site-container">
                            <div class="cta-panel">
                                <div>
                                    @if ($section->getLocalizedTitle())<h2>{{ $section->getLocalizedTitle() }}</h2>@endif
                                    @if ($section->getLocalizedDescription())<p>{{ $section->getLocalizedDescription() }}</p>@endif
                                </div>
                                @if ($actionUrl && $section->getLocalizedActionLabel())
                                    <a class="button button-light button-large" href="{{ $actionUrl }}">{{ $section->getLocalizedActionLabel() }}</a>
                                @endif
                            </div>
                        </div>
                    </section>
                    @break

                @default
                    <section id="{{ $section->key }}" class="managed-section">
                        <div class="site-container"><div class="managed-section-inner">
                            @if ($section->getLocalizedTitle())<h2>{{ $section->getLocalizedTitle() }}</h2>@endif
                            @if ($section->getLocalizedDescription())<p>{{ $section->getLocalizedDescription() }}</p>@endif
                            @if ($actionUrl && $section->getLocalizedActionLabel())
                                <a class="button button-primary" href="{{ $actionUrl }}">{{ $section->getLocalizedActionLabel() }}</a>
                            @endif
                        </div></div>
                    </section>
            @endswitch
        @endforeach
    @endif
@endsection
