@php
    $tableHeaders = [
        'email' => [
            'label' => 'E-mail cím',
            'sortable' => false,
        ],
        'actions' => [
            'label' => 'Műveletek',
            'sortable' => false,
        ],
    ];

    $tableRows = $adminUsers
        ->map(function ($u) use ($currentUserId) {
            $actions = [];

            if ($u->id !== $currentUserId) {
                $actions[] = [
                    'url' => '#',
                    'icon' => asset('images/icons/trash.svg'),
                    'alt' => 'Törlés',
                    'title' => 'Törlés',
                    'class' => 'action-icon action-icon--delete js-open-delete-user-modal',
                    'data-id' => $u->id,
                    'data-title' => $u->email,
                ];
            }

            return [
                'email' => $u->email,
                'actions' => $actions,
            ];
        })
        ->toArray();

@endphp

@extends('layouts.app-auth')
@section('title', 'Admin felhasználók')
@section('body-class', 'template--admin-settings')

@section('content')
    @include('partials.alerts')

    @include('partials.table', [
        'headers' => $tableHeaders,
        'rows' => $tableRows,
        'title' => 'Admin felhasználók listája',
    ])

    <hr>

    <h6>Új admin felhasználó hozzáadása</h6>
    @include('partials.forms.admin.auth.register', ['action' => route('admin.superadmins.store')])

    @component('modals.general-modal', [
        'extra_classes' => 'js-delete-user-modal modal__delete-user',
    ])
        @include('partials.delete-user-modal-content')
    @endcomponent

    @component('modals.general-modal', [
        'extra_classes' => 'js-delete-user-result-modal modal__delete-user modal__delete-user--result',
    ])
        @include('partials.delete-user-result-modal-content')
    @endcomponent

@endsection

@section('scripts')
    @vite('resources/js/components/passwordInputControls.js')
    @vite('resources/js/components/deleteUserModal.js')
@endsection
