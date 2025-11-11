<div class="modal__general {{ $extra_classes ?? '' }}">
    <img src="{{ asset('/images/icons/modal-close.svg') }}" alt="" class="modal__close js-close-modal">

    @isset($title)
        <h4 class="modal__title">{{ $title }}</h4>
    @endisset

    <div class="modal__general__content">
        {{ $slot ?? '' }}
    </div>
</div>
