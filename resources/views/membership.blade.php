@extends('layouts.app')

@section('title', 'Membership')

@section('content')

<div class="container py-5 text-center">
    <h1 class="text-danger mb-5">Membership Plans</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4">
                <h3>Monthly Membership</h3>
                <h2 class="text-danger my-3">$25</h2>
                <p>One month of gym access</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4">
                <h3>3-Month Membership</h3>
                <h2 class="text-danger my-3">$60</h2>
                <p>Three months of gym access</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4">
                <h3>Annual Membership</h3>
                <h2 class="text-danger my-3">$180</h2>
                <p>One full year of gym access</p>
            </div>
        </div>
    </div>
</div>

@endsection