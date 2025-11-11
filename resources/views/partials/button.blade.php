<a href="{{ $url ?? '#' }}" class="btn btn--{{ $type ?? 'primary' }} {{ $extra_classes ?? '' }}">
    {{ $title ?? '' }}

    @if (!empty($icon))
        <img src="{{ $icon }}" alt="">
    @endif
</a>
