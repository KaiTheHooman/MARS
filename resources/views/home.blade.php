<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majra Archery Shop — Equipment & Range Bookings</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

    <!-- Top Navbar -->
    <header class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/majra-logo.png') }}" alt="Majra Archery Shop">
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="active">Home</a>
                <a href="{{ route('book') }}">Book</a>
                <a href="#support">Support</a>
                <a href="{{ route('login') }}" class="btn-login">Login</a>
            </nav>
        </div>
    </header>

    <!-- Main Homepage Content -->
    <main class="main-container">

        <!-- Hero Banner -->
        <section class="hero-banner">
            <div>
                <p class="eyebrow-yellow">01 / THE EQUIPMENT RENTAL DESK</p>
                <h1 class="hero-title">Book your gear.<br>Take aim.</h1>
                <p class="hero-subtitle">
                    Reserve archery gear for practice, club training or competition. Pick it up at the range counter.
                </p>
                <a href="{{ route('book') }}" class="btn-primary">Book Now &rarr;</a>
            </div>

            <div class="hero-right">
                <span class="eyebrow-yellow" style="margin-bottom: 0;">THE SHOP &amp; ACADEMY</span>
                <img src="{{ asset('images/majra-logo.png') }}" alt="Majra Archery Shop">
                <span class="hero-right-caption">EQUIPMENT RENTALS / RANGE BOOKINGS</span>
            </div>
        </section>

        <!-- Featured Equipment -->
        <section class="section-block">
            <p class="eyebrow-red">GEAR AT THE RANGE</p>
            <h2 class="section-title">Featured equipment</h2>

            <div class="grid-3">
                <div class="card">
                    <span class="eyebrow-red">01 / RECURVE BOW</span>
                    <h3 class="card-title">TARGET RECURVE</h3>
                    <p class="card-text">RM 25.00 / hour</p>
                </div>

                <div class="card">
                    <span class="eyebrow-red">02 / TRADITIONAL BOW</span>
                    <h3 class="card-title">ROLAN SNAKE</h3>
                    <p class="card-text">RM 5.00 / hour</p>
                </div>

                <div class="card">
                    <span class="eyebrow-red">03 / PROTECTION</span>
                    <h3 class="card-title">Safety Kit</h3>
                    <p class="card-text">FREE OF CHARGE (IN TERMS OF USING IN RANGE ONLY)</p>
                </div>
            </div>
        </section>

        <!-- Opening Hours & Location -->
        <section class="grid-2">
            <div class="card">
                <span class="eyebrow-red">OPENING HOURS</span>
                <h3 class="card-title">Everyday &middot; 8 AM – 9 PM</h3>
                <p class="card-text">Closed on published closure dates.</p>
            </div>

            <div class="card">
                <span class="eyebrow-red">LOCATION</span>
                <h3 class="card-title">Majra Archery Shop &middot; Main equipment counter</h3>
                <p class="card-text">Check in at the equipment counter before entering the range.</p>
            </div>
        </section>

        <!-- How Booking Works -->
        <section class="section-block">
            <h2 class="section-title">How booking works</h2>
            <div class="grid-3">
                <div class="card">
                    <span class="eyebrow-red">STEP 01</span>
                    <h3 class="card-title">Choose your gear</h3>
                    <p class="card-text">Browse bows and safety equipment.</p>
                </div>

                <div class="card">
                    <span class="eyebrow-red">STEP 02</span>
                    <h3 class="card-title">Pick a time</h3>
                    <p class="card-text">Reserve a date and an available slot.</p>
                </div>

                <div class="card">
                    <span class="eyebrow-red">STEP 03</span>
                    <h3 class="card-title">Check in</h3>
                    <p class="card-text">Show your booking reference at the counter.</p>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer id="support" class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                MAJRA ARCHERY SHOP <span style="color: #9CA3AF; margin: 0 4px;">/</span> EQUIPMENT RENTALS
            </div>
            <div>
                Need a hand? <a href="#" class="footer-link">Contact range support &#8599;</a>
            </div>
        </div>
    </footer>

</body>
</html>