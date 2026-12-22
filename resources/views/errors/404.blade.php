@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')

<div class="container text-center py-5">
    <h1 class="display-1 text-danger fw-bold">404</h1>

    <h2>Page Not Found!</h2>

    <p class="mt-3">Sorry, the page you are looking for is not available.</p>

    <a href="{{ route('home') }}" class="btn btn-red mt-3">
        Back to Home
    </a>
</div>

@endsection