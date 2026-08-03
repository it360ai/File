@extends('layouts.app')

@section('content')
<div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4 py-12">
    <span class="text-6xl font-extrabold text-indigo-600">403</span>
    <h1 class="mt-4 text-3xl font-bold text-gray-900">
        {{ __('errors.403.title') }}
    </h1>
    <p class="mt-2 text-base text-gray-600 max-w-md">
        {{ __('errors.403.message') }}
    </p>
    <div class="mt-6">
        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
            {{ __('errors.back_home') }}
        </a>
    </div>
</div>
@endsection
