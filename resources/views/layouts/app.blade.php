<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System') | POS System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #252b42;
        }

        .navbar {
            background: #202944;
            padding: 0 7%;
            min-height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .nav-links a {
            color: #dce3f5;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-button, .btn, button {
            background: #4169e1;
            color: white;
            padding: 10px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
        }

        .container {
            width: 86%;
            max-width: 1150px;
            margin: 45px auto;
            min-height: 65vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(32,41,68,.06);
            margin-bottom: 25px;
        }

        h1, h2, h3 { color: #202944; }

        p {
            color: #68738b;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #202944;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #edf0f5;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d9deea;
            border-radius: 7px;
            margin: 7px 0 15px;
            font-size: 14px;
        }

        .alert {
            padding: 14px 18px;
            margin-bottom: 20px;
            background: #e5f7ec;
            color: #176b3a;
            border-radius: 8px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #8a93a7;
            font-size: 13px;
            border-top: 1px solid #e5e9f1;
        }

        @media(max-width: 650px) {
            .navbar { padding: 18px 5%; }
            .container { width: 92%; margin: 25px auto; }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand">POS SYSTEM</a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>

            @auth
                <a href="{{ route('customers.index') }}">Customers</a>
                <a href="{{ route('users.index') }}">Users</a>

                <span style="color:white;">
                    {{ Auth::user()->full_name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-button">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="nav-button">Register</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')

        {{ $slot ?? '' }}
    </main>

    <footer class="footer">
        © {{ date('Y') }} POS System. All rights reserved.
    </footer>
</body>
</html>