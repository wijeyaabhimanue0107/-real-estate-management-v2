<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Property Listings')</title>
    <style>
        body { margin: 0; color: #222; background: #f5f5f5; font: 16px Arial, sans-serif; }
        header { padding: 14px 20px; background: #fff; border-bottom: 1px solid #ccc; }
        nav, .nav-links { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; }
        nav { justify-content: space-between; max-width: 1000px; margin: auto; }
        a { color: #174f75; }
        nav a { text-decoration: none; }
        main { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        .panel, .property { padding: 18px; background: #fff; border: 1px solid #ccc; border-radius: 4px; }
        .panel { max-width: 520px; margin: auto; }
        .property-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .property img { width: 100%; max-height: 220px; object-fit: cover; }
        label { display: block; margin: 14px 0 5px; font-weight: bold; }
        input, textarea { box-sizing: border-box; width: 100%; padding: 9px; border: 1px solid #999; border-radius: 3px; font: inherit; }
        textarea { min-height: 110px; }
        button, .button { display: inline-block; margin-top: 12px; padding: 9px 13px; color: #fff; background: #285d78; border: 0; border-radius: 3px; text-decoration: none; cursor: pointer; font: inherit; }
        .danger { background: #8c2828; }
        .inline { display: inline; }
        .error { color: #a00000; }
        .status { padding: 10px; background: #e4f2e4; border: 1px solid #9c9; }
        .muted { color: #555; }
        .pagination { margin: 20px 0; }
        @media (max-width: 600px) { nav { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="nav-links">
                <a href="{{ route('properties.index') }}"><strong>Property Listings</strong></a>
                @auth
                    <a href="{{ route('properties.index') }}">All Properties</a>
                    <a href="{{ route('properties.mine') }}">My Listings</a>
                    <a href="{{ route('properties.create') }}">Add Property</a>
                @endauth
            </div>
            <div class="nav-links">
                @auth
                    <span>{{ auth()->user()->name }}</span>
                    <form class="inline" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </nav>
    </header>
    <main>
        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
