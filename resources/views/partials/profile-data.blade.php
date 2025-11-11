<div class="profile-data__wrapper">
    <p class="profile-data__title">Borászat adatai</p>

    <div class="profile-data__group">
        <p class="profile-data__label">Cégnév</p>
        <p class="profile-data__value">{{ $user->basicData->company ?? '-' }}</p>
    </div>

    <div class="profile-data__group">
        <p class="profile-data__label">Borászat</p>
        <p class="profile-data__value">{{ $user->winery_name ?? '-' }}</p>
    </div>

    <div class="profile-data__group">
        <p class="profile-data__label">Pincészet használatos neve</p>
        <p class="profile-data__value">{{ $user->basicData->winery_hu ?? '-' }}</p>
    </div>

    <div class="profile-data__group">
        <p class="profile-data__label">Pincészet használatos angol neve</p>
        <p class="profile-data__value">{{ $user->basicData->winery_en ?? '-' }}</p>
    </div>

    <div class="profile-data__group">
        <p class="profile-data__label">Cím</p>
        <p class="profile-data__value">{{ $user->location->address ?? '-' }}</p>
    </div>
</div>
