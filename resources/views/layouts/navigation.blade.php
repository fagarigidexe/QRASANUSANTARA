@unless (request()->routeIs('dashboard') ||
        request()->is('dashboard*') ||
        request()->is('admin/*') ||
        request()->is('orders*') ||
        request()->is('pesanan*') ||
        request()->is('menu-management'))
    <nav class="site-nav">
        <div class="nav-brand">
            <a href="{{ route('dashboard') }}">{{ config('app.name', 'QRASANUSANTARA') }}</a>
        </div>
        <div class="nav-links">
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="nav-form">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>
@endunless
