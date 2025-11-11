@php
    $tableHeaders = [
        'winery_name' => [
            'label' => 'Borászat neve',
            'sortable' => true,
        ],
        'email' => [
            'label' => 'E-mail cím',
            'sortable' => false,
        ],
        'actions' => [
            'label' => 'Műveletek',
            'sortable' => false,
        ],
    ];

    $tableRows = $wineries
        ->map(function ($w) {
            return [
                'winery_name' => $w->winery_name,
                'email' => $w->email,
                'actions' => [
                    [
                        'url' => route('admin.wineries.edit', $w->id),
                        'icon' => asset('images/icons/edit.svg'),
                        'alt' => 'Szerkesztés',
                        'title' => 'Szerkesztés',
                        'class' => 'action-icon action-icon--edit',
                    ],
                    [
                        'url' => '#',
                        'icon' => asset('images/icons/trash.svg'),
                        'alt' => 'Részletek',
                        'title' => 'Törlés',
                        'class' => 'action-icon action-icon--delete js-open-delete-user-modal',
                        'data-id' => $w->id,
                        'data-title' => $w->winery_name,
                    ],
                ],
            ];
        })
        ->toArray();
@endphp

@extends('layouts.app-auth')
@section('title', 'Borászatok')

@section('content')
    @include('partials.forms.filters.admin-wineries-filter')

    @include('partials.table', [
        'headers' => $tableHeaders,
        'rows' => $tableRows,
        'sort' => $sort,
        'direction' => $direction,
    ])

    {{ $wineries->links('partials.pagination') }}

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
    @vite('resources/js/components/deleteUserModal.js')
@endsection
