<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venue Booking - Majra Archery Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
</head>
<body>

    <!-- Top Navbar -->
    <header class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/majra-logo.png') }}" alt="Majra Archery Shop">
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('book') }}" class="active">Book</a>
                <a href="{{ route('home') }}#support">Support</a>
                <a href="#" class="btn-login">Login</a>
            </nav>
        </div>
    </header>

    <!-- Alpine Wrapper covering both the Full-Width Stepper Bar & Main Booking Card -->
    <div x-data="majraBooking()">

        <!-- Top Horizontal Stepper Bar (Flush under Navbar) -->
        <div class="wizard-stepper-bar">
            <template x-for="(label, idx) in stepLabels" :key="idx">
                <div style="display: inline-flex; align-items: center; gap: 8px;">
                    <div class="wizard-step-item"
                         :class="{
                             'active': step === idx + 1,
                             'completed': step > idx + 1
                         }">
                        <span class="step-num" x-text="String(idx + 1).padStart(2, '0')"></span>
                        <span x-text="label"></span>
                    </div>
                    <span class="wizard-step-arrow" x-show="idx < stepLabels.length - 1">&rsaquo;</span>
                </div>
            </template>
        </div>

        <!-- Main Booking Wizard -->
        <main class="booking-container" style="padding-top: 0;">

            <!-- 6 Pill Tabs
            <div class="pill-stepper">
                <template x-for="(label, index) in stepLabels" :key="index">
                    <div class="pill-tab"
                         :class="step === index + 1 ? 'active' : (step > index + 1 ? 'completed' : '')"
                         x-text="(index + 1) + '. ' + label">
                    </div>
                </template>
            </div> -->

            <!-- White Form Card -->
            <div class="booking-card">

                <!-- ========================================== -->
                <!-- STEP 1: Credentials                        -->
                <!-- ========================================== -->
                <div x-show="step === 1">
                    <span class="step-eyebrow">STEP 01 / DETAILS</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Enter Booking Credentials</h2>
                        <p class="booking-card-subtitle">Required for venue reservation and NRIC verification.</p>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-input" x-model="form.full_name" placeholder="e.g., Muhammad Hafiz">
                        </div>

                        <div>
                            <label class="form-label">NRIC Number *</label>
                            <input type="text" class="form-input" x-model="form.ic_number" placeholder="e.g., 950812-10-5544">
                        </div>

                        <div>
                            <label class="form-label">Contact Number *</label>
                            <input type="text" class="form-input" x-model="form.phone" placeholder="e.g., 012-3456789">
                        </div>

                        <div>
                            <label class="form-label">Booking Category *</label>
                            <select class="form-select" x-model="form.category">
                                <option value="Individual">Individual</option>
                                <option value="Archery Club">Archery Club</option>
                                <option value="Organization">Organization</option>
                            </select>
                        </div>

                        <div class="form-group-full" x-show="form.category !== 'Individual'">
                            <label class="form-label">Club / Organization Name *</label>
                            <input type="text" class="form-input" x-model="form.org_name" placeholder="e.g., Selangor Archery Club / Acme Corp">
                        </div>
                    </div>

                    <div class="form-actions-end">
                        <button type="button" class="btn-dark" @click="goStep2()">
                            Next: Event &amp; Schedule &rarr;
                        </button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 2: Event & Schedule (Venue Only)      -->
                <!-- ========================================== -->
                <div x-show="step === 2">
                    <span class="step-eyebrow">STEP 02 / EVENT &amp; SCHEDULE</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Venue Event &amp; Schedule</h2>
                        <p class="booking-card-subtitle">
                            Venue Rate: <strong>RM 300.00 / day</strong> &middot; Operating Hours: <strong>Open Daily, 8:00 AM – 9:00 PM</strong> (Closed only on published notice dates).
                        </p>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label class="form-label">Event Purpose *</label>
                            <input type="text" class="form-input" x-model="form.event_purpose" placeholder="e.g., Mini Tournament, Club Training, Team Building">
                        </div>

                        <div>
                            <label class="form-label">Estimated Pax *</label>
                            <input type="number" min="1" max="100" class="form-input" x-model.number="form.pax" placeholder="e.g., 20">
                        </div>

                        <div>
                            <label class="form-label">Start Date *</label>
                            <input type="date" class="form-input" x-model="form.start_date" :min="today"
                                   @change="if(form.end_date && form.end_date < form.start_date) form.end_date = form.start_date">
                        </div>

                        <div>
                            <label class="form-label">End Date *</label>
                            <input type="date" class="form-input" x-model="form.end_date" :min="form.start_date || today">
                        </div>

                        <div>
                            <label class="form-label">Start Time (Earliest 8:00 AM) *</label>
                            <input type="time" class="form-input" x-model="form.start_time" min="08:00" max="21:00">
                        </div>

                        <div>
                            <label class="form-label">End Time (Cannot exceed 9:00 PM) *</label>
                            <input type="time" class="form-input" x-model="form.end_time" min="08:00" max="21:00">
                            <p x-show="timeError" style="color: #DC2626; font-size: 12px; margin-top: 6px; font-weight: 600;" x-text="timeError"></p>
                        </div>
                    </div>

                    <!-- Live Day Count Preview -->
                    <div x-show="form.start_date && form.end_date"
                         style="margin-top: 20px; background: #FAF8F3; border: 1px solid #EAE5DA; padding: 14px 18px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
                        <span>Duration: <strong x-text="totalDays() + (totalDays() > 1 ? ' Days' : ' Day')"></strong> (RM 300.00 / day)</span>
                        <strong>Venue Subtotal: RM <span x-text="venueTotal().toFixed(2)"></span></strong>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-outline" @click="step = 1">&larr; Back</button>
                        <button type="button" class="btn-dark" @click="goStep3()">Next: Equipment Rental &rarr;</button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 3: Confirmation Equipment Rental      -->
                <!-- ========================================== -->
                <div x-show="step === 3">
                    <span class="step-eyebrow">STEP 03 / EQUIPMENT</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Confirm Equipment Rental (Optional)</h2>
                        <p class="booking-card-subtitle">Equipment is strictly for on-premise range use only.</p>
                    </div>

                    <!-- Checkbox Toggle to Show/Hide Equipment -->
                    <label style="display: flex; align-items: center; gap: 12px; padding: 16px; background: #FAF8F3; border: 1.5px solid #E5E0D5; border-radius: 12px; cursor: pointer; margin-bottom: 20px;">
                        <input type="checkbox" x-model="form.want_equipment"
                               @change="if(!form.want_equipment) bows.forEach(b => b.qty = 0)"
                               style="width: 18px; height: 18px; accent-color: #121311;">
                        <div>
                            <strong style="font-size: 14px; display: block;">Yes, I want to rent archery equipment for this event</strong>
                            <span style="font-size: 12px; color: #6B7280;">Tick this box to choose bows (Rolan Snake, Compound, or Recurve).</span>
                        </div>
                    </label>

                    <!-- Bow List (Only shows when ticked) -->
                    <div x-show="form.want_equipment">
                        <label class="form-label">Select Bow Type &amp; Quantity</label>
                        <template x-for="bow in bows" :key="bow.id">
                            <div class="equip-row">
                                <div>
                                    <strong style="font-size: 14px;" x-text="bow.name"></strong>
                                    <div style="font-size: 12px; color: #6B7280;"
                                         x-text="'Rental Rate: RM ' + bow.rate.toFixed(2) + ' / bow / day'"></div>
                                </div>
                                <div class="qty-controls">
                                    <button type="button" class="qty-btn" @click="if(bow.qty > 0) bow.qty--">-</button>
                                    <span style="font-weight: 700; min-width: 20px; text-align: center;" x-text="bow.qty"></span>
                                    <button type="button" class="qty-btn" @click="bow.qty++">+</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-outline" @click="step = 2">&larr; Back</button>
                        <button type="button" class="btn-dark" @click="step = 4">Next: Range Rules &rarr;</button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 4: Range Rules (Rahimi)           -->
                <!-- ========================================== -->
                <div x-show="step === 4">
                    <span class="step-eyebrow">STEP 04 / RANGE RULES</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Read before you book</h2>
                        <p class="booking-card-subtitle">Review the rental window, range rules and return process before checkout.</p>
                    </div>

                    <div class="rules-grid-2">
                        <!-- Left Column: 4 Rule Cards -->
                        <div class="rules-stack">
                            <article class="rule-item-card">
                                <h3 class="rule-heading"><span class="rule-num">01</span> Range safety</h3>
                                <p class="rule-body">Staff match bow poundage to the participant's age and ability. Minors must be supervised. Never dry-fire a bow.</p>
                            </article>

                            <article class="rule-item-card">
                                <h3 class="rule-heading"><span class="rule-num">02</span> Damage and loss</h3>
                                <p class="rule-body">Report damage or missing items to staff. Charges may apply to lost or damaged equipment.</p>
                            </article>

                            <article class="rule-item-card">
                                <h3 class="rule-heading"><span class="rule-num">03</span> Return and inspection</h3>
                                <p class="rule-body">Bring all gear back to the counter by the end of your slot. Staff inspect it before closing the rental or releasing any deposit.</p>
                            </article>

                            <article class="rule-item-card">
                                <h3 class="rule-heading"><span class="rule-num">04</span> Refunds and cancellations</h3>
                                <p class="rule-body">Contact range support with your booking reference. Eligibility depends on the cancellation terms for your booking.</p>
                            </article>
                        </div>

                        <!-- Right Column: Dark Time & Duration Summary Card -->
                        <aside class="rules-dark-card">
                            <span class="step-eyebrow" style="color: #FACC15; margin-bottom: 4px;">TIME &amp; DURATION</span>
                            <div class="rules-duration-hero" x-text="totalDays() + (totalDays() > 1 ? ' Days' : ' Day')"></div>
                            <div class="rules-date-sub" x-text="formatDateRange()"></div>

                            <div class="rules-summary-row">
                                <span style="color: #9CA3AF;">Start time</span>
                                <strong style="color: #FFFFFF;" x-text="formatTime(form.start_time)"></strong>
                            </div>

                            <div class="rules-summary-row" style="border-bottom: none;">
                                <span style="color: #9CA3AF;">End time</span>
                                <strong style="color: #FFFFFF;" x-text="formatTime(form.end_time)"></strong>
                            </div>

                            <div class="rules-late-box">
                                <div style="font-weight: 700; color: #FFFFFF; margin-bottom: 4px;">Late returns</div>
                                <div>
                                    Overdue gear may incur a late fee under the range's posted rates. Return all items by <strong style="color: #FFFFFF;" x-text="formatTime(form.end_time)"></strong>.
                                </div>
                            </div>
                        </aside>
                    </div>

                    <!-- Yellow Agreement Banner -->
                    <label class="rules-agreement-box" for="agree-rules">
                        <input type="checkbox" id="agree-rules" x-model="form.agreed_rules">
                        <div>
                            <strong>I have read and agree</strong>
                            <span style="color: #6B7280; margin-left: 8px;">Required to continue</span>
                        </div>
                    </label>

                    <div class="form-actions">
                        <button type="button" class="btn-outline" @click="step = 3">&larr; Back</button>
                        <button type="button" class="btn-dark" :disabled="!form.agreed_rules" @click="goStep5()">
                            Next: Review &amp; Pay &rarr;
                        </button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 5: Review Detail, Total Price & Pay   -->
                <!-- ========================================== -->
                <div x-show="step === 5">
                    <span class="step-eyebrow">STEP 05 / REVIEW</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Review Booking Details &amp; Payment</h2>
                        <p class="booking-card-subtitle">Verify your venue schedule, equipment, and select your payment method.</p>
                    </div>

                    <div class="summary-box" style="margin-bottom: 20px;">
                        <div class="summary-row"><span>Full Name</span><strong x-text="form.full_name"></strong></div>
                        <div class="summary-row"><span>NRIC &amp; Phone</span><strong x-text="form.ic_number + ' / ' + form.phone"></strong></div>
                        <div class="summary-row"><span>Category</span><strong x-text="form.category + (form.org_name ? ' (' + form.org_name + ')' : '')"></strong></div>
                        <div class="summary-row"><span>Event Purpose</span><strong x-text="form.event_purpose + ' (' + form.pax + ' pax)'"></strong></div>
                        <div class="summary-row"><span>Dates</span><strong x-text="form.start_date + ' to ' + form.end_date + ' (' + totalDays() + (totalDays() > 1 ? ' Days' : ' Day') + ')'"></strong></div>
                        <div class="summary-row"><span>Operating Hours</span><strong x-text="formatTime(form.start_time) + ' – ' + formatTime(form.end_time)"></strong></div>

                        <div class="summary-row">
                            <span x-text="'Entire Venue Rental (' + totalDays() + ' day(s) × RM 300.00)'"></span>
                            <strong x-text="'RM ' + venueTotal().toFixed(2)"></strong>
                        </div>

                        <template x-for="bow in bows.filter(b => b.qty > 0)" :key="bow.id">
                            <div class="summary-row">
                                <span x-text="bow.qty + 'x ' + bow.name + ' (' + totalDays() + ' day(s))'"></span>
                                <strong x-text="'RM ' + (bow.qty * bow.rate * totalDays()).toFixed(2)"></strong>
                            </div>
                        </template>
                    </div>

                    <div class="form-grid" style="margin-bottom: 20px;">
                        <div class="form-group-full">
                            <label class="form-label">Select Payment Method *</label>
                            <select class="form-select" x-model="form.payment_method">
                                <option value="FPX Online Banking">FPX Online Banking</option>
                                <!-- <option value="Credit / Debit Card">Credit / Debit Card</option> -->
                                <option value="TnG eWallet">TnG eWallet</option>
                            </select>
                        </div>
                    </div>

                    <label style="display: flex; gap: 10px; align-items: flex-start; font-size: 13px; background: #FAF8F3; padding: 14px; border-radius: 10px; border: 1px solid #EAE5DA; cursor: pointer;">
                        <input type="checkbox" x-model="form.agreed" style="margin-top: 3px;">
                        <span>I confirm all details are correct and agree that all rented archery equipment will <strong>not leave the Majra Archery Shop premises</strong>.</span>
                    </label>

                    <div class="summary-total" style="margin-top: 20px; padding: 16px; background: #121311; color: #ffffff; border-radius: 12px;">
                        <span>Total Amount to Pay</span>
                        <span style="color: #FACC15;" x-text="'RM ' + grandTotal().toFixed(2)"></span>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-outline" @click="step = 4">&larr; Back</button>
                        <button type="button" class="btn-dark" @click="confirmBooking()">Confirm &amp; Pay Now &rarr;</button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- STEP 6: Status & Booking Reference         -->
                <!-- ========================================== -->
                <div x-show="step === 6">
                    <span class="step-eyebrow">STEP 06 / PAYMENT</span>
                    <div id="pdf-receipt-box" style="padding: 16px;">
                        <div class="booking-card-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                            <div>
                                <span class="status-badge">&#10003; BOOKING CONFIRMED</span>
                                <h2 class="booking-card-title">Majra Archery Shop — Booking Details</h2>
                                <p class="booking-card-subtitle">Present your Booking Reference at the main counter upon arrival.</p>
                            </div>
                            <div style="text-align: right;">
                                <span style="font-size: 11px; color: #6B7280; font-weight: 700; letter-spacing: 0.08em; display: block;">BOOKING REFERENCE</span>
                                <strong style="font-size: 24px; color: #121311;" x-text="bookingId"></strong>
                            </div>
                        </div>

                        <div class="summary-box">
                            <div class="summary-row"><span>Customer Name</span><strong x-text="form.full_name"></strong></div>
                            <div class="summary-row"><span>NRIC Number</span><strong x-text="form.ic_number"></strong></div>
                            <div class="summary-row"><span>Contact Number</span><strong x-text="form.phone"></strong></div>
                            <div class="summary-row"><span>Category</span><strong x-text="form.category + (form.org_name ? ' (' + form.org_name + ')' : '')"></strong></div>
                            <div class="summary-row"><span>Event Purpose</span><strong x-text="form.event_purpose + ' (' + form.pax + ' pax)'"></strong></div>
                            <div class="summary-row"><span>Booking Dates</span><strong x-text="form.start_date + ' to ' + form.end_date + ' (' + totalDays() + (totalDays() > 1 ? ' Days' : ' Day') + ')'"></strong></div>
                            <div class="summary-row"><span>Time</span><strong x-text="formatTime(form.start_time) + ' – ' + formatTime(form.end_time)"></strong></div>
                            <div class="summary-row">
                                <span x-text="'Entire Venue Rental (' + totalDays() + ' day(s) × RM 300.00)'"></span>
                                <strong x-text="'RM ' + venueTotal().toFixed(2)"></strong>
                            </div>

                            <template x-for="bow in bows.filter(b => b.qty > 0)" :key="bow.id">
                                <div class="summary-row">
                                    <span x-text="bow.qty + 'x ' + bow.name + ' (' + totalDays() + ' day(s))'"></span>
                                    <strong x-text="'RM ' + (bow.qty * bow.rate * totalDays()).toFixed(2)"></strong>
                                </div>
                            </template>

                            <div class="summary-row"><span>Payment Status</span><strong style="color: #166534;" x-text="'PAID (' + form.payment_method + ')'"></strong></div>
                            
                            <div class="summary-total">
                                <span>Total Paid</span>
                                <span x-text="'RM ' + grandTotal().toFixed(2)"></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('home') }}" class="btn-outline">&larr; Return Home</a>
                        <button type="button" class="btn-dark" @click="downloadPDF()">&#11015; Download PDF</button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-brand">
                MAJRA ARCHERY SHOP <span style="color: #9CA3AF; margin: 0 4px;">/</span> VENUE &amp; EQUIPMENT RENTALS
            </div>
            <div>
                Need a hand? <a href="{{ route('home') }}#support" class="footer-link">Contact range support &#8599;</a>
            </div>
        </div>
    </footer>

    <script>
    function majraBooking() {
        return {
            step: 1,
            stepLabels: [
                'Details',
                'Event & Schedule',
                'Equipment',
                'Range rules',
                'Review',
                'Payment'
            ],
            today: new Date().toISOString().split('T')[0],
            timeError: '',
            bookingId: '',
            bows: [
                { id: 1, name: 'Traditional Bow (Rolan Snake)', rate: 20, qty: 0 },
                { id: 2, name: 'Compound Bow', rate: 40, qty: 0 },
                { id: 3, name: 'Recurve Bow', rate: 30, qty: 0 }
            ],
            form: {
                full_name: '',
                ic_number: '',
                phone: '',
                category: 'Individual',
                org_name: '',
                event_purpose: '',
                pax: 10,
                start_date: '',
                end_date: '',
                start_time: '08:00',
                end_time: '18:00',
                want_equipment: false,
                agreed_rules: false,
                payment_method: 'FPX Online Banking',
                agreed: false
            },

            goStep2() {
                if (!this.form.full_name || !this.form.ic_number || !this.form.phone) {
                    alert('Please fill in Full Name, NRIC Number, and Contact Number.');
                    return;
                }
                if (this.form.category !== 'Individual' && !this.form.org_name) {
                    alert('Please enter your Club or Organization Name.');
                    return;
                }
                this.step = 2;
            },

            goStep3() {
                this.timeError = '';

                if (!this.form.event_purpose || !this.form.start_date || !this.form.end_date || !this.form.start_time || !this.form.end_time) {
                    alert('Please fill in Event Purpose, Start/End Date, and Start/End Time.');
                    return;
                }

                if (this.form.end_date < this.form.start_date) {
                    alert('End Date cannot be earlier than Start Date.');
                    return;
                }

                // Operating hours check: 08:00 AM to 09:00 PM (21:00)
                if (this.form.start_time < '08:00' || this.form.end_time > '21:00') {
                    this.timeError = 'Operating hours are 8:00 AM to 9:00 PM. End time cannot exceed 9:00 PM.';
                    return;
                }

                if (this.form.end_time <= this.form.start_time) {
                    this.timeError = 'End Time must be later than Start Time.';
                    return;
                }

                this.step = 3;
            },

            goStep5() {
                if (!this.form.agreed_rules) {
                    alert('Please tick "I have read and agree" to continue.');
                    return;
                }
                this.step = 5;
            },

            totalDays() {
                if (!this.form.start_date || !this.form.end_date) return 1;
                const start = new Date(this.form.start_date);
                const end = new Date(this.form.end_date);
                const diffTime = end - start;
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
                return diffDays > 0 ? diffDays : 1;
            },

            formatDateRange() {
                if (!this.form.start_date) return '';
                if (!this.form.end_date || this.form.start_date === this.form.end_date) {
                    return this.form.start_date;
                }
                return `${this.form.start_date} to ${this.form.end_date}`;
            },

            venueTotal() {
                return this.totalDays() * 300;
            },

            grandTotal() {
                const days = this.totalDays();
                const bowTotal = this.bows.reduce((sum, b) => sum + (b.qty * b.rate * days), 0);
                return this.venueTotal() + bowTotal;
            },

            formatTime(time24) {
                if (!time24) return '';
                const [h, m] = time24.split(':');
                const hour = parseInt(h, 10);
                const ampm = hour >= 12 ? 'PM' : 'AM';
                const hour12 = hour % 12 || 12;
                return `${hour12}:${m} ${ampm}`;
            },

            confirmBooking() {
                if (!this.form.agreed) {
                    alert('Please tick the confirmation checkbox first.');
                    return;
                }
                this.bookingId = 'MAJ-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
                this.step = 6;
            },

            // downloadPDF() {
            //     const el = document.getElementById('pdf-receipt-box');
                
            //     // Scroll to top briefly so html2canvas doesn't clip the bottom
            //     window.scrollTo(0, 0);

            //     const opt = {
            //         margin:       [0.4, 0.4, 0.4, 0.4],
            //         filename:     this.bookingId + '_Booking_Details.pdf',
            //         image:        { type: 'jpeg', quality: 1 },
            //         html2canvas:  { 
            //             scale: 2, 
            //             useCORS: true, 
            //             scrollY: 0,
            //             windowWidth: 900 // Forces clean desktop width so nothing wraps or overflows
            //         },
            //         jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' },
            //         pagebreak:    { mode: ['avoid-all'] }
            //     };

            //     html2pdf().set(opt).from(el).save();
            // }

            downloadPDF() {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ unit: 'pt', format: 'a4' });

                // Status Badge (Clean centered text + proper pill width)
                const badgeText = 'BOOKING CONFIRMED';
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(9);
                const badgeWidth = doc.getTextWidth(badgeText) + 28;

                doc.setFillColor(220, 252, 231);
                doc.roundedRect(40, 40, badgeWidth, 22, 11, 11, 'F');
                doc.setTextColor(22, 101, 52);
                doc.text(badgeText, 40 + (badgeWidth / 2), 54, { align: 'center' });

                // Header Title & Subtitle
                doc.setTextColor(22, 23, 21);
                doc.setFontSize(18);
                doc.setFont('helvetica', 'bold');
                doc.text('Majra Archery Shop — Booking Details', 40, 84);

                doc.setTextColor(107, 114, 128);
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.text('Present your Booking Reference at the main counter upon arrival.', 40, 102);

                // Top Right Booking Reference
                doc.setTextColor(107, 114, 128);
                doc.setFontSize(9);
                doc.setFont('helvetica', 'bold');
                doc.text('BOOKING REFERENCE', 555, 52, { align: 'right' });

                doc.setTextColor(18, 19, 17);
                doc.setFontSize(18);
                doc.setFont('helvetica', 'bold');
                doc.text(this.bookingId, 555, 74, { align: 'right' });

                // Divider Line
                doc.setDrawColor(234, 229, 218);
                doc.line(40, 118, 555, 118);

                // Build Table Rows
                const rows = [
                    ['Customer Name', this.form.full_name],
                    ['NRIC Number', this.form.ic_number],
                    ['Contact Number', this.form.phone],
                    ['Category', this.form.category + (this.form.org_name ? ` (${this.form.org_name})` : '')],
                    ['Event Purpose', `${this.form.event_purpose} (${this.form.pax} pax)`],
                    ['Booking Dates', `${this.form.start_date} to ${this.form.end_date} (${this.totalDays()} ${this.totalDays() > 1 ? 'Days' : 'Day'})`],
                    ['Time', `${this.formatTime(this.form.start_time)} – ${this.formatTime(this.form.end_time)}`],
                    [`Entire Venue Rental (${this.totalDays()} day(s) × RM 300.00)`, `RM ${this.venueTotal().toFixed(2)}`]
                ];

                // Add any rented bows
                this.bows.filter(b => b.qty > 0).forEach(b => {
                    rows.push([
                        `${b.qty}x ${b.name} (${this.totalDays()} day(s))`,
                        `RM ${(b.qty * b.rate * this.totalDays()).toFixed(2)}`
                    ]);
                });

                rows.push(['Payment Status', `PAID (${this.form.payment_method})`]);

                // Render Details Table
                doc.autoTable({
                    startY: 135,
                    margin: { left: 40, right: 40 },
                    body: rows,
                    foot: [['Total Paid', `RM ${this.grandTotal().toFixed(2)}`]],
                    theme: 'plain',
                    styles: {
                        font: 'helvetica',
                        fontSize: 10.5,
                        cellPadding: { top: 10, bottom: 10, left: 14, right: 14 },
                        fillColor: [250, 248, 243],
                        textColor: [22, 23, 21],
                        lineColor: [234, 229, 218],
                        lineWidth: { bottom: 0.5 }
                    },
                    columnStyles: {
                        0: { fontStyle: 'normal', textColor: [55, 65, 81] },
                        1: { halign: 'right', fontStyle: 'bold' }
                    },
                    footStyles: {
                        fillColor: [250, 248, 243],
                        textColor: [18, 19, 17],
                        fontSize: 13,
                        fontStyle: 'bold',
                        cellPadding: { top: 14, bottom: 14, left: 14, right: 14 }
                    },
                    didParseCell: function(data) {
                        if (data.row.index === rows.length - 1 && data.column.index === 1) {
                            data.cell.styles.textColor = [22, 101, 52]; // Green PAID text
                        }
                        if (data.section === 'foot' && data.column.index === 1) {
                            data.cell.styles.halign = 'right';
                        }
                    }
                });

                doc.save(`${this.bookingId}_Booking_Details.pdf`);
            }
        }
    }
    </script>
</body>
</html>