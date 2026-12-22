@extends('layouts.app')

@section('title', 'Program Details')

@section('content')

<div class="container py-5">

    <div class="card p-5 mx-auto" style="max-width:600px">

        <h1 class="text-danger mb-4">{{ $program['name'] }}</h1>

        <h5>Category: {{ $program['category'] }}</h5>

        <h5>Training Duration: {{ $program['duration'] }}</h5>

        <h5>Price: ${{ $program['price'] }}</h5>

        <a href="{{ route('programs.index') }}"
           class="btn btn-red mt-4">
            Back to Programs
        </a>

    </div>

</div>

@endsection