<header class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/majra-logo.png') }}" alt="Majra Archery Shop">
        </a>

        <!-- Navigation Links -->
        <nav class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('booking') }}" class="{{ request()->routeIs('booking') || request()->routeIs('book') ? 'active' : '' }}">Book</a>
            <a href="{{ route('home') }}#support">Support</a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                @else
                    <a href="{{ route('member.dashboard') }}" class="{{ request()->routeIs('member.dashboard') ? 'active' : '' }}">Dashboard</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-login" style="cursor: pointer;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">Login</a>
            @endauth
        </nav>
    </div>
</header>

@if(session('logout_success'))
    <div id="logout-toast" class="logout-toast">
        <span class="logout-toast-dot"></span>
        <span>{{ session('logout_success') }}</span>
        <button type="button" class="logout-toast-close" onclick="document.getElementById('logout-toast').remove()">&times;</button>
    </div>

    <script>
        setTimeout(() => {
            const toast = document.getElementById('logout-toast');
            if (toast) toast.remove();
        }, 3500);
    </script>
@endif