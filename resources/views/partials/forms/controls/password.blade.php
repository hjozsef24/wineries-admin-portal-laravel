<div class="input__group input__group--password js-input-group {{ $extra_classes ?? '' }}">
    <label for="{{ $name }}">{{ $label }}</label>

    <div class="input__wrapper input__wrapper--password">
        <input type="password" name="{{ $name }}" id="{{ $name }}" placeholder="{{ $placeholder ?? '' }}"
            {!! $attributes ?? '' !!}>

        <img src="{{ asset('/images/icons/eye-opened.svg') }}" alt="" class="js-show-password">
        <img src="{{ asset('/images/icons/eye-closed.svg') }}" alt="" class="js-hide-password d-none">
    </div>

    @if (!empty($helper))
        <p class="helper-text">{{ $helper }}</p>
    @endif
</div>
