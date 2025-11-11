@php $models = config('formdata.models') @endphp

<div class="status-table__wrapper">
    <h6>A profil aktuális kitöltöttségének állapota</h6>

    <div class="status-table">
        <div class="status-table__head status-table__row">
            <div class="status-table__column">
                <p>Profil elem</p>
            </div>
            <div class="status-table__column">
                <p>Állapot</p>
            </div>
        </div>

        <div class="status-table__body">
            @foreach ($statuses as $i => $status)
                <div class="status-table__row">
                    @php
                        $route = 'profile' . '.' . $i . '.' . 'index';
                        $title = $models[$i];
                        $statusValue = $status ? 'checked' : 'missing';
                    @endphp

                    <div class="status-table__column">
                        <a href="{{ route($route) }}">
                            {{ $title }}
                            <img src="{{ asset('images/icons/external-link.svg') }}" alt="{{ $statusValue }}">
                        </a>
                    </div>
                    <div class="status-table__column status-table__column--status">
                        <img src="{{ asset('images/icons/' . $statusValue . '.svg') }}" alt="{{ $statusValue }}">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
