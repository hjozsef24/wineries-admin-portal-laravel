<div class="radio-buttons__wrapper">
    <label class="radio-button">
        <input type="radio" name="{{ $name }}" value="1" @checked($value === true || $value === 'true' || $value === 1 || $value === '1')>
        <span class="custom-radio"></span>
        {{ $labelTrue ?? 'True' }}
    </label>

    <label class="radio-button">
        <input type="radio" name="{{ $name }}" value="0" @checked($value === false || $value === 'false' || $value === 0 || $value === '0')>
        <span class="custom-radio"></span>
        {{ $labelFalse ?? 'False' }}
    </label>
</div>
