<div class="input__group js-input-group {{ $extra_classes ?? '' }}">
    <label for="{{ $name }}-{{ $value ?? '' }}">{!! $label !!}</label>

    <input type="{{ $type ?? 'text' }}" name="{{ ($type ?? 'text') === 'checkbox' ? $name . '[]' : $name }}"
        id="{{ $name }}-{{ $value ?? '' }}" value="{{ $value ?? '' }}" placeholder="{{ $placeholder ?? '' }}"
        {!! $attributes ?? '' !!} @if (!empty($checked)) checked @endif>


    @if (!empty($error))
        <p class="helper-text">{{ $error }}</p>
    @endif

    @if (!empty($helper))
        <p class="helper-text">{{ $helper }}</p>
    @endif
</div>
