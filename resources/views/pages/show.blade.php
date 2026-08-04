@extends('layouts.app')

@section('title', $page->getLocalizedSeoTitle() ?: $page->getLocalizedTitle())
@section('meta_description', $page->getLocalizedSeoDescription() ?: $page->getLocalizedExcerpt() ?: '')

@section('content')
<section class="page-hero">
    <div class="site-container {{ $page->template === 'wide' ? 'page-container-wide' : 'page-container' }}">
        <span class="eyebrow">{{ __('pages.singular') }}</span>
        <h1>{{ $page->getLocalizedTitle() }}</h1>
        @if ($page->getLocalizedExcerpt())
            <p>{{ $page->getLocalizedExcerpt() }}</p>
        @endif
    </div>
</section>
<section class="page-content-section">
    <div class="site-container {{ $page->template === 'wide' ? 'page-container-wide' : 'page-container' }}">
        <article class="prose-content">{!! $page->getLocalizedContent() !!}</article>
    </div>
</section>
@endsection
