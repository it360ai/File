<div class="appearance-control" data-appearance-control>
    <button type="button" class="icon-button" data-appearance-trigger aria-haspopup="true" aria-expanded="false" aria-label="{{ __('appearance.switcher.label') }}">
        <span aria-hidden="true">@include('partials.icons.sun-moon')</span>
    </button>
    <div class="appearance-menu" data-appearance-menu hidden>
        @foreach (['light', 'dark', 'system'] as $mode)
            <form method="POST" action="{{ route('appearance.switch') }}">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">
                <button type="submit" class="appearance-option {{ ($appearanceMode ?? 'system') === $mode ? 'is-active' : '' }}">
                    <span aria-hidden="true">
                        @if ($mode === 'light') @include('partials.icons.sun')
                        @elseif ($mode === 'dark') @include('partials.icons.moon')
                        @else @include('partials.icons.monitor')
                        @endif
                    </span>
                    <span>{{ __('appearance.modes.' . $mode) }}</span>
                </button>
            </form>
        @endforeach
    </div>
</div>
