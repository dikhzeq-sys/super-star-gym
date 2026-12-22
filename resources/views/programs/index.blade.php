@extends('layouts.app')

@section('title', 'Fitness Programs')

@section('content')

<style>
    .program-card {
        background: #100a44ea;
        border: 1px solid #333;
        border-radius: 12px;
        transition: 0.3s;
    }

    .program-card:hover {
        transform: translateY(-7px);
        border-color: #745a5c;
    }

    .first-program {
        border: 2px solid #00ffff;
        box-shadow: 0 0 15px rgba(230, 57, 70, 0.25);
    }

    .last-program {
        border: 2px solid #00ffff;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
    }
</style>

<div class="container-fluid px-4 py-5">

    <h1 class="text-center text-danger mb-5">Our Fitness Programs</h1>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3">

        @forelse($programs as $id => $program)

        <div class="col">
            <div @class([
                'card p-3 h-100 program-card',
                'first-program' => $loop->first,
                'last-program' => $loop->last
            ])>

                <h5 class="text-secondary">
                    Program #{{ $loop->iteration }}
                </h5>

                <h3 class="text-danger mt-3">{{ $program['name'] }}</h3>

                <p>Category: {{ $program['category'] }}</p>
                <p>Duration: {{ $program['duration'] }}</p>
                <p>Price: ${{ $program['price'] }}</p>

                @if($program['price'] < 50)
                    <span class="badge bg-warning text-dark mb-3">Special Offer</span>
                @endif

                <a href="{{ route('programs.show', $id) }}"
                   class="btn btn-red mt-auto">
                    View Details
                </a>

            </div>
        </div>

        @empty

        <div class="col-12 text-center">
            <h4>No programs available at the moment.</h4>
        </div>

        @endforelse

    </div>
</div>

@endsection