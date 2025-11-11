<div class="input__group js-input-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea name="{{ $name }}" id="{{ $name }}" placeholder="{{ $placeholder ?? '' }}"
        {!! $attributes ?? '' !!}>{{ $value ?? '' }}</textarea>

    @if (!empty($helper))
        <p class="helper-text">{{ $helper }}</p>
    @endif
</div>
