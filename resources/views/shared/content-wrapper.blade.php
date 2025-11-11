<div class="content__wrapper">
    @isset($title)
        <h3 class="content__wrapper__title">{{ $title }}</h3>
    @endisset

    {!! $slot ?? ($content ?? '') !!}
</div>
