@extends('layouts.app')
@section('title', $title)

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-12">
                @include('partials.general-card', $card)
            </div>
        </div>
    </div>
@endsection
