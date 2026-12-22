<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Super Star Gym')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <style>
        body {
            background: #a3859f8f;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #000000;
        }

        .navbar-brand {
           font-family: 'Great Vibes', cursive;
           color: #e63946 !important;
           font-size: 36px;
           font-weight: bold;
        }

        .nav-link {
            color: white !important;
        }

        .nav-link.active {
            color: #e63946 !important;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(90deg, #111, #3a090d);
            padding: 100px 20px;
            text-align: center;
        }

        .btn-red {
            background: #e63946;
            color: white;
            border: none;
        }

        .btn-red:hover {
            background: #b8202d;
            color: white;
        }

        .card {
            background: #202020;
            color: white;
            border: 1px solid #333;
        }

        footer {
            background: #080808;
            padding: 20px;
            text-align: center;
            margin-top: 60px;
        }
        html, body {
         min-height: 100%;
        }

        body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        }

        footer {
        margin-top: auto;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Super Star Gym</a>

        <div class="navbar-nav">
            <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">Home</a>

            <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">About Us</a>

            <a @class(['nav-link', 'active' => request()->routeIs('programs.*')]) href="{{ route('programs.index') }}">Programs</a>

            <a @class(['nav-link', 'active' => request()->routeIs('membership')]) href="{{ route('membership') }}">Membership</a>

            <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">Contact Us</a>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <p>© {{ date('Y') }} Super Star Gym. All Rights Reserved.</p>
</footer>

</body>
</html>