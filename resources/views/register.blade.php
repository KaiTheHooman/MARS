<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Majra Archery Shop</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="auth-body">

    <!-- Minimal Header -->
    <header class="auth-header">
        <a href="{{ route('home') }}" class="auth-brand">Majra Archery Shop</a>
        <a href="{{ route('home') }}" class="auth-back-link">&larr; Back to Home</a>
    </header>

    <!-- Centered Register Card -->
    <main class="auth-wrapper">
        <div class="auth-card" x-data="{ showPassword: false, showConfirm: false }">
            <span class="auth-badge">CUSTOMER REGISTRATION</span>
            <h1 class="auth-title">Create an Account</h1>
            <p class="auth-subtitle">Sign up to book the range and track your reservations easily.</p>

            <!-- Static form for frontend design first -->
            <form action="#" method="POST" @submit.prevent>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="e.g. Ahmad bin Ali" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="e.g. 012-3456789" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password" placeholder="Create a password" required>
                        <button type="button" class="toggle-password" @click="showPassword = !showPassword" x-text="showPassword ? 'Hide' : 'Show'"></button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="password-wrapper">
                        <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" required>
                        <button type="button" class="toggle-password" @click="showConfirm = !showConfirm" x-text="showConfirm ? 'Hide' : 'Show'"></button>
                    </div>
                </div>

                <button type="submit" class="btn-dark auth-submit">Create Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a>
            </div>
        </div>
    </main>

</body>
</html>