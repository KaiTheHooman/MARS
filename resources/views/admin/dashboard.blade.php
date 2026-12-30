<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Majra Archery Shop</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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
            @if(session('success'))
                <div class="alert-success-box">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error-box">
                    {{ $errors->first() }}
                </div>
            @endif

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
                                    <button
                                        type="button"
                                        class="action-link action-edit"
                                        style="background:none; border:none; cursor:pointer; font-family:inherit;"
                                        onclick="openEditModal(
                                            {{ $booking->id }},
                                            '{{ addslashes($booking->booking_ref) }}',
                                            '{{ addslashes($booking->full_name) }}',
                                            '{{ addslashes($booking->event_purpose) }}',
                                            {{ $booking->estimated_pax }},
                                            '{{ \Carbon\Carbon::parse($booking->start_date)->format('Y-m-d') }}',
                                            '{{ \Carbon\Carbon::parse($booking->end_date)->format('Y-m-d') }}',
                                            '{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}',
                                            '{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}',
                                            '{{ $booking->status }}'
                                        )"
                                    >Edit</button>

                                    @php
                                        $receiptData = [
                                            'ref' => $booking->booking_ref,
                                            'name' => $booking->full_name,
                                            'event' => $booking->event_purpose,
                                            'pax' => $booking->estimated_pax,
                                            'start_date' => \Carbon\Carbon::parse($booking->start_date)->format('d M Y'),
                                            'end_date' => \Carbon\Carbon::parse($booking->end_date)->format('d M Y'),
                                            'time' => \Carbon\Carbon::parse($booking->start_time)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($booking->end_time)->format('g:i A'),
                                            'status' => strtoupper($booking->status),
                                            'total' => number_format($booking->total_amount, 2),
                                            'equipment' => $booking->equipment->map(fn($eq) => $eq->pivot->quantity . 'x ' . $eq->name . ' (RM ' . number_format($eq->rate_per_day, 2) . '/day)')->values()->toArray(),
                                        ];
                                    @endphp

                                    <button
                                        type="button"
                                        class="action-link action-pdf"
                                        style="background:none; border:none; cursor:pointer; font-family:inherit;"
                                        onclick='downloadReceipt(@json($receiptData))'
                                    >PDF</button>

                                    <form
                                        action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Delete booking {{ $booking->booking_ref }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="action-link action-delete"
                                            style="background:none; border:none; cursor:pointer; font-family:inherit;"
                                        >Delete</button>
                                    </form>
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
            <div class="table-card schedule-header-card">
                <div>
                    <h3 class="card-section-title">Range Occupancy Schedule</h3>
                    <p class="card-section-sub">Operating hours: <strong>8:00 AM – 9:00 PM daily</strong>. Dates listed below are already occupied and blocked for new bookings.</p>
                </div>
                <span class="status-pill">{{ $scheduledBookings->count() }} UPCOMING SLOT(S)</span>
            </div>

            <div class="table-card" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>DATE</th>
                            <th>TIME SLOT</th>
                            <th>EVENT / BOOKED BY</th>
                            <th>REFERENCE</th>
                            <th class="text-center">VENUE STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($scheduledBookings as $slot)
                            <tr>
                                <td>
                                    <strong>
                                        {{ \Carbon\Carbon::parse($slot->start_date)->format('d M Y') }}
                                        @if($slot->start_date != $slot->end_date)
                                            &rarr; {{ \Carbon\Carbon::parse($slot->end_date)->format('d M Y') }}
                                        @endif
                                    </strong>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} –
                                    {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                                </td>
                                <td>
                                    <div class="customer-name">{{ $slot->event_purpose }}</div>
                                    <div class="customer-event">{{ $slot->full_name }} ({{ $slot->estimated_pax }} pax)</div>
                                </td>
                                <td class="col-ref"><strong>{{ $slot->booking_ref }}</strong></td>
                                <td class="text-center">
                                    <span class="badge-occupied">OCCUPIED</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="placeholder-card">No upcoming bookings. The range is fully available!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab 3: Manage Users (Members) -->
        <section id="tab-members" class="tab-panel">
            @if(session('success'))
                <div class="alert-success-box">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Borang Register Member -->
            <div class="table-card member-form-card">
                <h3 class="card-section-title">Register New Member</h3>
                <p class="card-section-sub">Only Full Name and NRIC are required for membership discount eligibility.</p>

                <form action="{{ route('admin.members.store') }}" method="POST" class="member-form-grid">
                    @csrf
                    <div class="member-field">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="e.g., Muhammad Hafiz" required>
                    </div>

                    <div class="member-field">
                        <label for="nric">NRIC Number *</label>
                        <input type="text" id="nric" name="nric" value="{{ old('nric') }}" placeholder="e.g., 960515-10-4321" required>
                    </div>

                    <div class="member-field">
                        <label for="email">Email (Optional)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="member@email.com">
                    </div>

                    <div class="member-field">
                        <label for="phone">Phone (Optional)</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="012-3456789">
                    </div>

                    <div class="member-field">
                        <label for="discount_rate">Discount Rate (%)</label>
                        <input type="number" id="discount_rate" name="discount_rate" value="{{ old('discount_rate', 10) }}" min="0" max="100" step="0.5">
                    </div>

                    <div class="member-field member-field-btn">
                        <button type="submit" class="btn-primary-dark">+ Register Member</button>
                    </div>
                </form>
            </div>

            <!-- Senarai Members -->
            <div class="table-card" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>FULL NAME</th>
                            <th>NRIC</th>
                            <th>EMAIL</th>
                            <th>DISCOUNT</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-right">ACTION</th>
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
                                <td class="col-actions text-right">
                                    <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Revoke membership for {{ $member->full_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-link action-delete" style="background:none; border:none; cursor:pointer; font-family:inherit;">Revoke</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="placeholder-card">No members registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab 4: Inventory Tracking -->
        <section id="tab-inventory" class="tab-panel">
            @if(session('success'))
                <div class="alert-success-box">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>BOW CATEGORY</th>
                            <th>RATE / DAY</th>
                            <th class="text-center">AVAILABLE STOCK</th>
                            <th class="text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipments as $eq)
                            <tr>
                                <td><strong>{{ $eq->name }}</strong></td>
                                <td>RM {{ number_format($eq->rate_per_day, 2) }}</td>
                                <td class="text-center">
                                    <div class="stock-controls">
                                        <form action="{{ route('admin.equipment.stock', $eq->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="decrement">
                                            <button type="submit" class="stock-btn" {{ $eq->available_stock <= 0 ? 'disabled' : '' }}>&minus;</button>
                                        </form>

                                        <span class="stock-count">{{ $eq->available_stock }}</span>

                                        <form action="{{ route('admin.equipment.stock', $eq->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="increment">
                                            <button type="submit" class="stock-btn">&plus;</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($eq->available_stock > 0)
                                        <span class="badge-confirmed">IN STOCK</span>
                                    @else
                                        <span class="badge-out">OUT OF STOCK</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Edit Booking Modal -->
        <div id="editBookingModal" class="modal-backdrop" style="display: none;">
            <div class="modal-card">
                <div class="modal-header">
                    <h3 id="editModalTitle">Edit Booking</h3>
                    <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
                </div>

                <form id="editBookingForm" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-grid">
                        <div class="member-field">
                            <label for="edit_full_name">Full Name</label>
                            <input type="text" id="edit_full_name" name="full_name" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_event_purpose">Event Purpose</label>
                            <input type="text" id="edit_event_purpose" name="event_purpose" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_estimated_pax">Estimated Pax</label>
                            <input type="number" id="edit_estimated_pax" name="estimated_pax" min="1" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_status">Status</label>
                            <select id="edit_status" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled (Triggers Refund)</option>
                            </select>
                        </div>

                        <div class="member-field">
                            <label for="edit_start_date">Start Date</label>
                            <input type="date" id="edit_start_date" name="start_date" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_end_date">End Date</label>
                            <input type="date" id="edit_end_date" name="end_date" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_start_time">Start Time</label>
                            <input type="time" id="edit_start_time" name="start_time" min="08:00" max="21:00" required>
                        </div>

                        <div class="member-field">
                            <label for="edit_end_time">End Time</label>
                            <input type="time" id="edit_end_time" name="end_time" min="08:00" max="21:00" required>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="tab-btn" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn-primary-dark" style="border:none; cursor:pointer;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function switchTab(tabName, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + tabName).classList.add('active');
        }

        // Kekalkan tab aktif lepas redirect (contoh: ?tab=members)
        const activeTab = new URLSearchParams(window.location.search).get('tab');
        if (activeTab) {
            const targetBtn = document.querySelector(`.tab-btn[onclick*="'${activeTab}'"]`);
            if (targetBtn) switchTab(activeTab, targetBtn);
        }

        function openEditModal(id, ref, fullName, eventPurpose, pax, startDate, endDate, startTime, endTime, status) {
            document.getElementById('editModalTitle').textContent = 'Edit Booking — ' + ref;
            document.getElementById('editBookingForm').action = '/admin/bookings/' + id;

            document.getElementById('edit_full_name').value = fullName;
            document.getElementById('edit_event_purpose').value = eventPurpose;
            document.getElementById('edit_estimated_pax').value = pax;
            document.getElementById('edit_start_date').value = startDate;
            document.getElementById('edit_end_date').value = endDate;
            document.getElementById('edit_start_time').value = startTime;
            document.getElementById('edit_end_time').value = endTime;
            document.getElementById('edit_status').value = status;

            document.getElementById('editBookingModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editBookingModal').style.display = 'none';
        }

        function downloadReceipt(data) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // Header Hitam / Tema Majra Archery
            doc.setFillColor(18, 19, 17);
            doc.rect(0, 0, 210, 42, 'F');

            doc.setTextColor(250, 204, 21); // Kuning emas
            doc.setFontSize(22);
            doc.setFont(undefined, 'bold');
            doc.text('MAJRA ARCHERY SHOP', 20, 22);

            doc.setTextColor(255, 255, 255);
            doc.setFontSize(10);
            doc.setFont(undefined, 'normal');
            doc.text('OFFICIAL BOOKING RECEIPT', 20, 31);
            doc.text('Ref: ' + data.ref, 190, 22, { align: 'right' });
            doc.text('Status: ' + data.status, 190, 31, { align: 'right' });

            // Maklumat Pelanggan & Tempahan
            doc.setTextColor(18, 19, 17);
            let y = 58;

            doc.setFontSize(11);
            doc.setFont(undefined, 'bold');
            doc.text('CUSTOMER & EVENT DETAILS', 20, y);
            y += 4;
            doc.setDrawColor(234, 229, 218);
            doc.line(20, y, 190, y);
            y += 10;

            doc.setFontSize(10);
            doc.setFont(undefined, 'normal');
            const details = [
                ['Customer Name', data.name],
                ['Event Purpose', data.event + ' (' + data.pax + ' pax)'],
                ['Booking Date', data.start_date + (data.start_date !== data.end_date ? ' to ' + data.end_date : '')],
                ['Time Slot', data.time],
            ];

            details.forEach(([label, value]) => {
                doc.setFont(undefined, 'bold');
                doc.text(label + ':', 20, y);
                doc.setFont(undefined, 'normal');
                doc.text(String(value), 65, y);
                y += 8;
            });

            // Peralatan / Venue
            y += 8;
            doc.setFontSize(11);
            doc.setFont(undefined, 'bold');
            doc.text('RENTAL BREAKDOWN', 20, y);
            y += 4;
            doc.line(20, y, 190, y);
            y += 10;

            doc.setFontSize(10);
            doc.setFont(undefined, 'normal');
            doc.text('- Venue Rental (Majra Archery Range)', 20, y);
            y += 8;

            if (data.equipment && data.equipment.length > 0) {
                data.equipment.forEach(item => {
                    doc.text('- ' + item, 20, y);
                    y += 8;
                });
            } else {
                doc.setTextColor(107, 114, 128);
                doc.text('  (No additional bow equipment rented)', 20, y);
                doc.setTextColor(18, 19, 17);
                y += 8;
            }

            // Kotak Jumlah Bayaran
            y += 10;
            doc.setFillColor(250, 248, 243);
            doc.setDrawColor(234, 229, 218);
            doc.rect(20, y, 170, 20, 'FD');

            doc.setFontSize(12);
            doc.setFont(undefined, 'bold');
            doc.text('TOTAL AMOUNT', 28, y + 13);
            doc.setFontSize(14);
            doc.text('RM ' + data.total, 182, y + 13, { align: 'right' });

            // Footer
            doc.setFontSize(9);
            doc.setFont(undefined, 'normal');
            doc.setTextColor(107, 114, 128);
            doc.text('Thank you for booking with Majra Archery Shop!', 105, 272, { align: 'center' });
            doc.text('Operating Hours: 8:00 AM - 9:00 PM Daily  |  Generated automatically', 105, 278, { align: 'center' });

            doc.save('Receipt-' + data.ref + '.pdf');
        }
    </script>
</body>
</html>