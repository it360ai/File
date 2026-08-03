@extends('layouts.app')

@section('content')
<div class="space-y-16 py-12">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-12">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl text-gray-900">
            {{ __('home.hero.title') }}
        </h1>
        <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
            {{ __('home.hero.subtitle') }}
        </p>
        <div class="mt-8">
            <a href="#tools" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                {{ __('home.hero.cta') }}
            </a>
        </div>
    </section>

    <!-- Platform Description -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white py-12 rounded-lg shadow-sm border border-gray-100">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ __('home.description.title') }}
            </h2>
            <p class="mt-4 text-lg text-gray-600 leading-relaxed">
                {{ __('home.description.content') }}
            </p>
        </div>
    </section>

    <!-- Tools Placeholder Section -->
    <section id="tools" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-12">
        <div class="inline-block px-3 py-1 bg-indigo-100 text-indigo-800 text-xs font-semibold rounded-full uppercase tracking-wide mb-3">
            {{ __('home.tools_placeholder.badge') }}
        </div>
        <h2 class="text-3xl font-bold text-gray-900">
            {{ __('home.tools_placeholder.title') }}
        </h2>
        <p class="mt-2 text-gray-600">
            {{ __('home.tools_placeholder.subtitle') }}
        </p>
    </section>

    <!-- Account Call-To-Action Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-indigo-50 py-12 rounded-xl text-center border border-indigo-100">
        <h2 class="text-2xl font-bold text-gray-900">
            {{ __('home.cta.title') }}
        </h2>
        <p class="mt-2 text-gray-600">
            {{ __('home.cta.subtitle') }}
        </p>
        <div class="mt-6">
            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ __('home.cta.button') }}
                </a>
            @else
                <a href="#tools" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ __('home.cta.button') }}
                </a>
            @endif
        </div>
    </section>
</div>
@endsection
