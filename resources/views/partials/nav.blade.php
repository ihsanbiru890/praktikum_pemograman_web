<nav class="nav" aria-label="Main Navigation">
    <a href="{{ route('home') }}" class="brand">
        <span class="brand-mark">PB</span>
        <span>Portal Berita</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('home') }}"
            class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>

        @auth
        <a href="{{ route('dashboard') }}"
            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('articles.index') }}"
            class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Artikel</a>
        @endauth
    </div>

    @auth
    <div class="right">
        <span class="user-pill">Hi, {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="btn-sm">Logout</button>
        </form>
    </div>
    @endauth

    @guest
    <div class="right">
        <a href="{{ route('login') }}"
            class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
        <a href="{{ route('register') }}"
            class="btn btn-primary btn-sm">Register</a>
    </div>
    @endguest
</nav>