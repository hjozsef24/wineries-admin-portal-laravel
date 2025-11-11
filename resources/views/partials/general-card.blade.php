<div class="card__general">
    @if (!empty($image))
        <img src="{{ $image }}" alt="image" class="card__general__image ofi-contain-center-center">
    @endif

    @if (!empty($title))
        <p class="card__general__title">{{ $title }}</p>
    @endif

    @if (!empty($excerpt))
        <p class="card__general__excerpt">{{ $excerpt }}</p>
    @endif

    @if (!empty($highlighted))
        <p class="card__general__highlighted">{{ $highlighted }}</p>
    @endif

    @if (!empty($button) && is_array($button))
        @include('partials.button', [
            'url' => $button['url'],
            'title' => $button['title'],
            'type' => 'secondary',
            'extra_classes' => 'card__general__button',
        ])
    @endif
</div>
