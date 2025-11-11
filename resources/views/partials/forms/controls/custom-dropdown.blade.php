@php
    $selectedOption = collect($options ?? [])->firstWhere('value', $selected) ?? null;
@endphp

<div class="input__group js-input-group {{ $extra_classes ?? '' }}">
    @if (!empty($label))
        <label for="{{ $select_name }}">{{ $label }}</label>
    @endif

    <div class="js-custom-dropdown custom-dropdown">
        <p class="selected-option">
            {{ $selectedOption['name'] ?? ($placeholder ?? '') }}
        </p>

        @if (!empty($options))
            <div class="dropdown-list">
                @if (!empty($placeholder))
                    <p data-value="" class="{{ is_null($selectedOption) ? 'is-selected' : '' }}">
                        {{ $placeholder }}
                    </p>
                @endif

                @foreach ($options as $o)
                    <p data-value="{{ $o['value'] }}"
                        class="{{ ($selectedOption['value'] ?? null) == $o['value'] ? 'is-selected' : '' }}">
                        {{ $o['name'] }}
                    </p>
                @endforeach
            </div>

            <select class="js-original-select original-select d-none" name="{{ $select_name ?? '' }}">
                @if (!empty($placeholder))
                    <option value="" {{ is_null($selectedOption) ? 'selected' : '' }}>{{ $placeholder }}
                    </option>
                @endif

                @foreach ($options as $o)
                    <option value="{{ $o['value'] }}"
                        {{ ($selectedOption['value'] ?? null) == $o['value'] ? 'selected' : '' }}>
                        {{ $o['name'] }}
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    @if (!empty($error))
        <p class="helper-text">{!! $error !!}</p>
    @endif

    @if (!empty($helper))
        <p class="helper-text">{{ $helper }}</p>
    @endif
</div>
