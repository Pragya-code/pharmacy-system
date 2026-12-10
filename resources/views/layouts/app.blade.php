<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Pharmacy Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Pharmacy Management System
        </a>

        <div class="d-flex align-items-center gap-3">

            @auth

                @if (in_array(auth()->user()->role, ['owner', 'staff']))
                    <a href="{{ route('medicines.index') }}"
                       class="text-white text-decoration-none">
                        Medicines
                    </a>
                @endif

                <span class="text-white">
                    {{ auth()->user()->name }}
                    ({{ ucfirst(auth()->user()->role) }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}"
                   class="text-white text-decoration-none">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-light btn-sm">
                    Register
                </a>

            @endauth

        </div>
    </div>
</nav>

<main class="container py-4">

    @yield('content')

</main>

</body>
</html>