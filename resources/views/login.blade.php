<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Majra Archery Shop</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="auth-body">
    
    <!-- Minimal Header -->
    <header class="auth-header">
        <a href="{{ route('home') }}" class="site-logo">
            <img src="{{ asset('images/majra-logo.png') }}" alt="Majra Archery Shop">
        </a>
        <a href="{{ route('home') }}" class="auth-back-link">&larr; Back to Home</a>
    </header>

    <!-- Centered Login Card -->
    <main class="auth-wrapper">
        <div class="auth-card" x-data="{ showPassword: false }">
            <span class="auth-badge">MAJRA ARCHERY PORTAL</span>
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to view your bookings or manage the facility.</p>

            @if(session('error'))
                <div style="background: #FEE2E2; color: #991B1B; font-size: 13px; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px;">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #FEE2E2; color: #991B1B; font-size: 13px; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="login">Email Address or NRIC</label>
                    <input
                        type="text"
                        id="login"
                        name="login"
                        value="{{ old('login') }}"
                        placeholder="admin@majraarchery.test or 950812-10-5544"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            @click="showPassword = !showPassword"
                            x-text="showPassword ? 'Hide' : 'Show'"
                        ></button>
                    </div>
                </div>

                <div class="auth-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#" class="auth-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-dark auth-submit">Sign In</button>
            </form>

            <div class="auth-footer">
                New to Majra Archery? <a href="{{ route('register') }}" class="auth-link">Create an account</a>
            </div>
        </div>
    </main>

</body>
</html>