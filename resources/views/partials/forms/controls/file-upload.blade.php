<div class="input__group js-input-group input__group--file {{ $extra_classes ?? '' }}">
    @if (!empty($label) || !empty($helper))
        <div class="input__group--file__header">
            @if (!empty($label))
                <label for="{{ $name }}">{{ $label }}</label>
            @endif
            @if (!empty($helper))
                <p class="helper-text">{{ $helper }}</p>
            @endif
        </div>
    @endif

    <input type="file" name="{{ $name }}{{ !empty($multiple) ? '[]' : '' }}" id="{{ $name }}"
        accept="{{ !empty($isImage) && $isImage ? 'image/*' : '*' }}" @if (!empty($multiple)) multiple @endif
        {!! $attributes ?? '' !!}>

    @if (!empty($previewUrl))
        <div
            class="input__group--file__preview__wrapper js-multiple-preview-wrapper {{ !empty($multiple) ? 'has-multiple' : '' }}">
            @foreach ((array) $previewUrl as $index => $url)
                @php
                    $extension = strtolower(pathinfo($url, PATHINFO_EXTENSION));
                @endphp
                <div class="input__group--file__preview js-preview-item" data-index="{{ $index }}">
                    <p class="mb-1">Feltöltött fájl</p>


                    @if (in_array($extension, ['jpg', 'jpeg', 'png']))
                        <img src="{{ $url }}" alt="Preview" class="object-fit-contain-contain" />
                    @else
                        <a href="{{ $url }}" target="_blank">{{ basename($url) }}</a>
                    @endif
                    <button type="button" class="btn btn--danger js-remove-file mt-2"
                        data-index="{{ $index }}">Fájl törlése</button>
                    <input type="hidden" name="{{ $name }}_existing[]" value="{{ $url }}">
                    <input type="hidden" name="{{ $name }}_remove[]" value="0" class="js-remove-flag"
                        data-index="{{ $index }}">
                </div>
            @endforeach
        </div>
    @endif
</div>
