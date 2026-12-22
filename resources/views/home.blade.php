@extends('layouts.app')

@section('title', 'Home - Super Star Gym')

@section('content')

<section class="hero">
    <div class="container">
      <h1 class="display-3 fw-bold">Your Strength Starts Here</h1>
<p class="fs-4 mt-3">Build Your Body, Improve Your Fitness, and Achieve Your Goals</p>

<a href="{{ route('programs.index') }}" class="btn btn-red btn-lg mt-4">
    Explore Our Programs
</a>
    </div>
</section>

<div class="container text-center py-5">
   <h2 style="color: #4a2638; font-weight: bold;"> Welcome to Super Star Gym</h2>
   <p style="color: #000000;">We help you become the best version of yourself through a variety of fitness programs.</p>
    <a href="{{ route('about') }}" class="btn btn-outline-light mt-3" style="font-weight: bold;">About Us</a>
</div>

@endsection
