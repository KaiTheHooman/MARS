<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Majra Archery Shop</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
</head>
<body>

    @include('partials.header')

    <main class="dashboard-main">
        <!-- Page Header Row -->
        <div class="dashboard-header">
            <div class="dashboard-header-text">
                <h1>Admin Dashboard</h1>
                <p>Manage bookings, view range schedule, register members, and track bow inventory.</p>
            </div>
            <div class="dashboard-header-actions">
                <span class="status-pill">MYSQL LIVE DATABASE</span>
                <a href="{{ url('/book') }}" class="btn-primary-dark">+ Create Booking</a>
            </div>
        </div>

        <!-- KPI Stats Grid (Live dari MySQL) -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">TOTAL BOOKINGS</span>
                <div class="stat-value">{{ $totalBookings }}</div>
                <span class="stat-sub">All recorded reservations</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">CONFIRMED REVENUE</span>
                <div class="stat-value">RM {{ number_format($confirmedRevenue, 2) }}</div>
                <span class="stat-sub">Confirmed &amp; completed</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">UPCOMING EVENTS</span>
                <div class="stat-value">{{ $upcomingEvents }}</div>
                <span class="stat-sub">8:00 AM – 9:00 PM daily</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">AVAILABLE BOWS</span>
                <div class="stat-value">{{ $availableBows }}</div>
                <span class="stat-sub">Across {{ $bowCategoriesCount }} bow categories</span>
            </div>
        </section>

        <!-- Navigation Tabs -->
        <nav class="dashboard-tabs">
            <button type="button" class="tab-btn active" onclick="switchTab('bookings', this)">Manage Bookings</button>
            <button type="button" class="tab-btn" onclick="switchTab('schedule', this)">Available Schedule</button>
            <button type="button" class="tab-btn" onclick="switchTab('members', this)">Manage Users (Members)</button>
            <button type="button" class="tab-btn" onclick="switchTab('inventory', this)">Inventory Tracking</button>
        </nav>

        <!-- Tab 1: Manage Bookings -->
        <section id="tab-bookings" class="tab-panel active">
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>REFERENCE</th>
                            <th>CUSTOMER / EVENT</th>
                            <th>DATE &amp; TIME</th>
                            <th>EQUIPMENT</th>
                            <th class="text-right">TOTAL</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td class="col-ref">
                                    <strong>{{ $booking->booking_ref }}</strong>
                                </td>
                                <td>
                                    <div class="customer-name">{{ $booking->full_name }}</div>
                                    <div class="customer-event">{{ $booking->event_purpose }} ({{ $booking->estimated_pax }} pax)</div>
                                </td>
                                <td>
                                    <div class="booking-date">
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('Y-m-d') }} &rarr;
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('Y-m-d') }}
                                    </div>
                                    <div class="booking-time">
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }} –
                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}
                                    </div>
                                </td>
                                <td class="col-equipment">
                                    @if($booking->equipment->isEmpty())
                                        Venue only
                                    @else
                                        @foreach($booking->equipment as $eq)
                                            <div>{{ $eq->pivot->quantity }}x {{ $eq->name }}</div>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="col-total text-right">
                                    <strong>RM {{ number_format($booking->total_amount, 2) }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge-confirmed">{{ strtoupper($booking->status) }}</span>
                                </td>
                                <td class="col-actions text-right">
                                    <a href="#edit-{{ $booking->id }}" class="action-link action-edit">Edit</a>
                                    <a href="#pdf-{{ $booking->id }}" class="action-link action-pdf">PDF</a>
                                    <a href="#delete-{{ $booking->id }}" class="action-link action-delete">Delete</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="placeholder-card">No bookings found in database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab 2: Available Schedule -->
        <section id="tab-schedule" class="tab-panel">
            <div class="table-card placeholder-card">
                <p>Upcoming confirmed dates from database: <strong>{{ $upcomingEvents }}</strong> event(s).</p>
            </div>
        </section>

        <!-- Tab 3: Manage Users (Members) -->
        <section id="tab-members" class="tab-panel">
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>FULL NAME</th>
                            <th>NRIC</th>
                            <th>EMAIL</th>
                            <th>DISCOUNT</th>
                            <th class="text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td><strong>{{ $member->full_name }}</strong></td>
                                <td>{{ $member->nric }}</td>
                                <td>{{ $member->email ?? '—' }}</td>
                                <td>{{ number_format($member->discount_rate, 0) }}%</td>
                                <td class="text-center">
                                    <span class="badge-confirmed">{{ strtoupper($member->membership_status ?? 'ACTIVE') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="placeholder-card">No members registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab 4: Inventory Tracking -->
        <section id="tab-inventory" class="tab-panel">
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>BOW CATEGORY</th>
                            <th>RATE / DAY</th>
                            <th class="text-center">AVAILABLE STOCK</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipments as $eq)
                            <tr>
                                <td><strong>{{ $eq->name }}</strong></td>
                                <td>RM {{ number_format($eq->rate_per_day, 2) }}</td>
                                <td class="text-center"><strong>{{ $eq->available_stock }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function switchTab(tabName, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + tabName).classList.add('active');
        }
    </script>
</body>
</html>