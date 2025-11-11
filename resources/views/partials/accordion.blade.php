<div class="js-accordion-toggle accordion-toggle {{ $extra_classes ?? '' }}">
    <div class="accordion-toggle__header js-accordion-header">
        @if (!empty($title))
            <p class="body-2">{{ $title }}</p>
        @endif
        <span class="chevron">
            {!! str_contains($extra_classes, 'bigger')
                ? file_get_contents(public_path('images/icons/chevron-accordion.svg'))
                : file_get_contents(public_path('images/icons/chevron.svg')) !!}

        </span>
    </div>

    <div class="js-accordion-body accordion-toggle__body">
        {!! $body ?? '' !!}
    </div>
</div>
