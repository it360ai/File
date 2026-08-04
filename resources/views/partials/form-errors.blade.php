@if ($errors->any())
    <div class="form-alert form-alert-error" role="alert">
        <strong>{{ __('common.validation_error') }}</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
