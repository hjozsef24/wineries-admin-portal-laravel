<div class="tabs__wrapper">
    <div class="tabs__header">
        @foreach ($tabs as $index => $tab)
            <p class="js-tabs-header-item tabs__header__item {{ $loop->first ? 'active' : '' }}"
                data-tab="{{ $tab['id'] }}">
                {{ $tab['label'] }}
            </p>
        @endforeach
    </div>

    <div class="tabs__body">
        @foreach ($tabs as $index => $tab)
            <div id="{{ $tab['id'] }}" class="js-tabs-body-item tabs__body__item {{ $loop->first ? 'active' : '' }}">
                @include($tab['view'], $tab['data'] ?? [])
            </div>
        @endforeach

    </div>
</div>
