<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Majra Archery Shop</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/member/dashboard.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="{{ asset('js/receipt.js') }}?v=2"></script>
</head>
<body>
    @include('partials.header')

    <main class="member-wrap">
        <div class="member-header">
            <div>
                <h1>Welcome, {{ $user->full_name }}</h1>
                <p>
                    Membership Status:
                    <span class="member-badge">{{ $user->membership_status ?? 'active' }}</span>
                    &nbsp;|&nbsp; Member Discount: <strong>{{ (float) $user->discount_rate }}%</strong>
                </p>
            </div>
            <a href="{{ route('booking') }}" class="btn-primary-link">+ New Booking</a>
        </div>

        <!-- Summary Statistics -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Bookings</div>
                <div class="value">{{ $totalBookings }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Active / Upcoming Bookings</div>
                <div class="value">{{ $activeBookings }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Member Discount Rate</div>
                <div class="value">{{ (float) $user->discount_rate }}%</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Spent (Confirmed)</div>
                <div class="value">RM {{ number_format($totalSpent, 2) }}</div>
            </div>
        </section>

        <!-- Member Profile -->
        <section class="panel">
            <h2>Membership Profile</h2>
            <div class="profile-grid">
                <div class="profile-item">
                    <span>Full Name</span>
                    <strong>{{ $user->full_name }}</strong>
                </div>
                <div class="profile-item">
                    <span>NRIC Number</span>
                    <strong>{{ $user->nric ?? '-' }}</strong>
                </div>
                <div class="profile-item">
                    <span>Email</span>
                    <strong>{{ $user->email ?? '-' }}</strong>
                </div>
                <div class="profile-item">
                    <span>Role</span>
                    <strong>{{ ucfirst($user->role) }}</strong>
                </div>
            </div>
        </section>

        <!-- Booking History -->
        <section class="panel">
            <h2>My Booking History</h2>

            @if($bookings->isEmpty())
                <div class="empty-state">
                    <p>You don't have any bookings yet.</p>
                    <a href="{{ route('booking') }}" class="btn-primary-link">Make Your First Booking</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="booking-table">
                        <thead>
                            <tr>
                                <th>Reference No.</th>
                                <th>Purpose & Pax</th>
                                <th>Date & Time</th>
                                <th>Equipment</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                                <tr>
                                    <td><strong>{{ $booking->booking_ref }}</strong></td>
                                    <td>
                                        {{ $booking->event_purpose }}<br>
                                        <small style="color:#6b7280;">{{ $booking->estimated_pax }} pax</small>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                        @if($booking->start_date !== $booking->end_date)
                                            – {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                        @endif
                                        <br>
                                        <small style="color:#6b7280;">{{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}</small>
                                    </td>
                                    <td>
                                        @if($booking->equipment->isEmpty())
                                            <span style="color:#6b7280;">Venue only</span>
                                        @else
                                            @foreach($booking->equipment as $eq)
                                                <div>{{ $eq->name }} &times; {{ $eq->pivot->quantity }}</div>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        <strong>RM {{ number_format($booking->total_amount, 2) }}</strong>
                                        @if($booking->discount_amount > 0)
                                            <br><small style="color:#166534;">Discount: -RM {{ number_format($booking->discount_amount, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $booking->status === 'confirmed' ? 'status-confirmed' : 'status-cancelled' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $equipmentList = $booking->equipment->isEmpty()
                                                ? 'Venue only'
                                                : $booking->equipment->map(fn($eq) => $eq->pivot->quantity . 'x ' . $eq->name . ' (RM ' . number_format($eq->rate_per_day, 2) . '/day)')->values()->toArray();

                                            $receiptData = [
                                                'ref' => $booking->booking_ref,
                                                'status' => strtoupper($booking->status),
                                                'name' => $booking->full_name,
                                                'nric' => $booking->nric,
                                                'phone' => $booking->contact_number,
                                                'purpose' => $booking->event_purpose,
                                                'pax' => $booking->estimated_pax,
                                                'dates' => \Carbon\Carbon::parse($booking->start_date)->format('d M Y') . ($booking->start_date != $booking->end_date ? ' to ' . \Carbon\Carbon::parse($booking->end_date)->format('d M Y') : ''),
                                                'time' => \Carbon\Carbon::parse($booking->start_time)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($booking->end_time)->format('g:i A'),
                                                'equipment' => $equipmentList,
                                                'payment_method' => $booking->payment->payment_method ?? '-',
                                                'discount' => (float) ($booking->discount_amount ?? 0),
                                                'total' => (float) $booking->total_amount,
                                            ];
                                        @endphp
                                        <button
                                            type="button"
                                            class="btn-sm"
                                            data-receipt="{{ json_encode($receiptData) }}"
                                            onclick="window.generateMajraReceipt(JSON.parse(this.dataset.receipt))"
                                        >
                                            PDF
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>