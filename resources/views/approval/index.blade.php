@extends('layouts.app')
@section('title', 'Borászat jóváhagyása')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-12">
                @include('partials.forms.approve-form')
            </div>
        </div>
    </div>
@endsection
