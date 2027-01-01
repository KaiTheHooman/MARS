<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Venue Booking - Majra Archery Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="{{ asset('js/receipt.js') }}?v=2"></script>
</head>
<body>
    <!-- Top Navbar -->
    @include('partials.header')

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
                            <div style="display: flex; gap: 8px;">
                                <input type="text" class="form-input" x-model="form.ic_number" @input="formatIc($event)" maxlength="14" inputmode="numeric" @blur="verifyMemberNric()" placeholder="e.g., 950812-10-5544">
                                <button type="button" class="btn-outline" style="white-space: nowrap; padding: 0 14px;" @click="verifyMemberNric()">Check</button>
                            </div>
                            <p x-show="memberMessage"
                               :style="memberDiscountRate > 0 ? 'color: #166534;' : 'color: #6B7280;'"
                               style="font-size: 12px; margin-top: 6px; font-weight: 600;"
                               x-text="memberMessage"></p>
                        </div>

                        <div>
                            <label class="form-label">Contact Number *</label>
                            <input type="text" class="form-input" x-model="form.phone" placeholder="e.g., 012-3456789">
                        </div>

                        <div>
                            <label class="form-label">Email Address (Optional)</label>
                            <input type="email" class="form-input" x-model="form.email" placeholder="e.g., hafiz@email.com">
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
                                   @change="if(form.end_date && form.end_date < form.start_date) form.end_date = form.start_date; checkDateConflict()">
                        </div>

                        <div>
                            <label class="form-label">End Date *</label>
                            <input type="date" class="form-input" x-model="form.end_date" :min="form.start_date || today"
                                   @change="checkDateConflict()">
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

                    <p x-show="dateConflictError" style="color: #DC2626; font-size: 13px; margin-top: 12px; font-weight: 600;" x-text="dateConflictError"></p>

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
                            <span style="font-size: 12px; color: #6B7280;">Tick this box to choose bows (live stock from Majra Archery inventory).</span>
                        </div>
                    </label>

                    <!-- Bow List (Live dari MySQL) -->
                    <div x-show="form.want_equipment">
                        <label class="form-label">Select Bow Type &amp; Quantity</label>
                        <template x-for="bow in bows" :key="bow.id">
                            <div class="equip-row">
                                <div>
                                    <strong style="font-size: 14px;" x-text="bow.name"></strong>
                                    <div style="font-size: 12px; color: #6B7280;"
                                         x-text="'Rental Rate: RM ' + bow.rate.toFixed(2) + ' / bow / day · Available: ' + bow.stock + ' unit(s)'"></div>
                                </div>
                                <div class="qty-controls">
                                    <button type="button" class="qty-btn" @click="if(bow.qty > 0) bow.qty--">-</button>
                                    <span style="font-weight: 700; min-width: 20px; text-align: center;" x-text="bow.qty"></span>
                                    <button type="button" class="qty-btn" :disabled="bow.qty >= bow.stock" @click="if(bow.qty < bow.stock) bow.qty++">+</button>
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
                <!-- STEP 4: Range Rules                        -->
                <!-- ========================================== -->
                <div x-show="step === 4">
                    <span class="step-eyebrow">STEP 04 / RANGE RULES</span>
                    <div class="booking-card-header">
                        <h2 class="booking-card-title">Read before you book</h2>
                        <p class="booking-card-subtitle">Review the rental window, range rules and return process before checkout.</p>
                    </div>

                    <div class="rules-grid-2">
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

                        <div class="summary-row" x-show="discountAmount() > 0" style="color: #166534;">
                            <span x-text="'Member Discount (' + memberDiscountRate + '%)'"></span>
                            <strong x-text="'- RM ' + discountAmount().toFixed(2)"></strong>
                        </div>
                    </div>

                    <div class="form-grid" style="margin-bottom: 20px;">
                        <div class="form-group-full">
                            <label class="form-label">Select Payment Method *</label>
                            <select class="form-select" x-model="form.payment_method">
                                <option value="FPX Online Banking">FPX Online Banking</option>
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
                        <button type="button" class="btn-dark" :disabled="submitting" @click="openGateway()">
                            <span x-show="!submitting">Confirm &amp; Pay Now &rarr;</span>
                            <span x-show="submitting">Processing...</span>
                        </button>
                    </div>
                </div>

                    <!-- MOCK PAYMENT GATEWAY (demo sahaja, tiada duit sebenar) -->
                    <div x-show="showGateway" style="display: none; position: fixed; inset: 0; z-index: 1000; background: #EEF0F3; color: #121311; overflow-y: auto; padding: 32px 16px;">
                        <style>@keyframes gw-spin { to { transform: rotate(360deg); } }</style>
                        <div style="max-width: 440px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                            <div style="background: #0F2A4A; color: #ffffff; padding: 16px 24px; display: flex; justify-content: space-between; gap: 12px;">
                                <strong>MajraPay (DEMO)</strong>
                                <span style="font-size: 13px;" x-text="'Time left ' + gwClock()"></span>
                            </div>
                            <div style="background: #FEF9C3; font-size: 12px; text-align: center; padding: 6px;">Simulation only. Do not enter real banking details.</div>

                            <div style="padding: 24px;">
                                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #6B7280;"><span>Merchant</span><span>Majra Archery Shop</span></div>
                                <div style="display: flex; justify-content: space-between; font-size: 13px; color: #6B7280;"><span>Method</span><span x-text="form.payment_method"></span></div>
                                <div style="font-size: 28px; font-weight: 700; margin: 10px 0 18px; border-bottom: 1px solid #E5E7EB; padding-bottom: 14px;" x-text="'RM ' + grandTotal().toFixed(2)"></div>

                                <div x-show="gwStep === 'start' && isFpx()">
                                    <label class="form-label">Select Bank</label>
                                    <select class="form-select" x-model="bank">
                                        <option value="">-- Choose your bank --</option>
                                        <option>Maybank2u</option>
                                        <option>CIMB Clicks</option>
                                        <option>Bank Islam</option>
                                        <option>RHB Now</option>
                                        <option>Public Bank</option>
                                    </select>
                                </div>

                                <div x-show="gwStep === 'start' && !isFpx()" style="text-align: center;">
                                    <div style="width: 160px; height: 160px; margin: 0 auto; border: 2px dashed #9CA3AF; display: flex; align-items: center; justify-content: center; color: #6B7280;">DEMO QR</div>
                                    <p style="font-size: 12px; margin-top: 8px;">Pretend to scan with your eWallet, then continue.</p>
                                </div>

                                <div x-show="gwStep === 'login'">
                                    <strong x-text="isFpx() ? bank + ' (demo login)' : 'eWallet (demo login)'"></strong>
                                    <label class="form-label" style="margin-top: 12px;">Username</label>
                                    <input class="form-select" type="text" value="demo_user" readonly>
                                    <label class="form-label" style="margin-top: 12px;">Password</label>
                                    <input class="form-select" type="password" value="demo1234" readonly>
                                </div>

                                <div x-show="gwStep === 'tac'">
                                    <strong>Enter verification code</strong>
                                    <p style="font-size: 13px; color: #6B7280;">Demo code: 123456</p>
                                    <input class="form-select" type="text" inputmode="numeric" maxlength="6" x-model="tac" placeholder="6-digit code">
                                    <p style="font-size: 13px; color: #B91C1C;" x-show="gwError" x-text="gwError"></p>
                                </div>

                                <div x-show="gwStep === 'processing' || gwStep === 'success'" style="text-align: center; padding: 16px 0;">
                                    <div x-show="gwStep === 'processing'" style="width: 48px; height: 48px; margin: 0 auto; border: 5px solid #E5E7EB; border-top-color: #0F2A4A; border-radius: 50%; animation: gw-spin 1s linear infinite;"></div>
                                    <div x-show="gwStep === 'success'" style="font-size: 48px; color: #166534;">&#10003;</div>
                                    <p x-text="gwStep === 'success' ? 'Payment successful. Redirecting...' : 'Processing payment. Please do not close this page.'"></p>
                                </div>

                                <div class="form-actions" style="margin-top: 20px;" x-show="['start', 'login', 'tac'].includes(gwStep)">
                                    <button type="button" class="btn-outline" @click="closeGateway()">Cancel</button>
                                    <button type="button" class="btn-dark" @click="gwNext()" x-text="gwStep === 'tac' ? 'Confirm Payment' : 'Continue'"></button>
                                </div>
                            </div>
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

                            <div class="summary-row" x-show="discountAmount() > 0" style="color: #166534;">
                                <span x-text="'Member Discount (' + memberDiscountRate + '%)'"></span>
                                <strong x-text="'- RM ' + discountAmount().toFixed(2)"></strong>
                            </div>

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

    @php
        $bowsJson = $equipments->map(fn($eq) => [
            'id' => $eq->id,
            'name' => $eq->name,
            'rate' => (float) $eq->rate_per_day,
            'stock' => (int) $eq->available_stock,
            'qty' => 0,
        ])->values();

        $bookedDatesJson = $bookedDates->map(fn($b) => [
            'start_date' => \Carbon\Carbon::parse($b->start_date)->format('Y-m-d'),
            'end_date' => \Carbon\Carbon::parse($b->end_date)->format('Y-m-d'),
        ])->values();
    @endphp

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
            dateConflictError: '',
            bookingId: '',
            submitting: false,
            showGateway: false,
            bank: '',
            gwStep: 'start',
            gwError: '',
            tac: '',
            gwSeconds: 300,
            gwTimer: null,
            memberDiscountRate: 0,
            memberMessage: '',
            bookedDates: @json($bookedDatesJson),
            bows: @json($bowsJson),
            form: {
                full_name: '',
                ic_number: '',
                phone: '',
                email: '',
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

            // Nombor sahaja, max 12 digit, auto letak dash: 950812-10-5544
            formatIc(e) {
                const d = e.target.value.replace(/\D/g, '').slice(0, 12);
                const ic = [d.slice(0, 6), d.slice(6, 8), d.slice(8)].filter(Boolean).join('-');
                e.target.value = ic;
                this.form.ic_number = ic;
            },

            async verifyMemberNric() {
                if (!this.form.ic_number) {
                    this.memberDiscountRate = 0;
                    this.memberMessage = '';
                    return;
                }

                try {
                    const res = await fetch("{{ route('booking.check-member') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ nric: this.form.ic_number })
                    });
                    const data = await res.json();
                    if (data.valid) {
                        this.memberDiscountRate = data.discount_rate;
                        this.memberMessage = `Member found (${data.full_name}) — Discount ${data.discount_rate}% will be applied!`;
                    } else {
                        this.memberDiscountRate = 0;
                        this.memberMessage = 'Not a registered member (standard pricing).';
                    }
                } catch (e) {
                    this.memberDiscountRate = 0;
                    this.memberMessage = '';
                }
            },

            checkDateConflict() {
                this.dateConflictError = '';
                if (!this.form.start_date || !this.form.end_date) return false;

                const conflict = this.bookedDates.some(b =>
                    b.start_date <= this.form.end_date && b.end_date >= this.form.start_date
                );

                if (conflict) {
                    this.dateConflictError = 'Date is occupied. Please select another date range.';
                    return true;
                }
                return false;
            },

            goStep2() {
                if (!this.form.full_name || !this.form.ic_number || !this.form.phone) {
                    alert('Please fill in Full Name, NRIC Number, and Contact Number.');
                    return;
                }
                if (this.form.ic_number.length !== 14) {
                    alert('NRIC must be 12 digits.');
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

                if (this.checkDateConflict()) {
                    return;
                }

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

            subtotal() {
                const days = this.totalDays();
                const bowTotal = this.bows.reduce((sum, b) => sum + (b.qty * b.rate * days), 0);
                return this.venueTotal() + bowTotal;
            },

            discountAmount() {
                if (this.memberDiscountRate <= 0) return 0;
                return (this.subtotal() * this.memberDiscountRate) / 100;
            },

            grandTotal() {
                return Math.max(0, this.subtotal() - this.discountAmount());
            },

            formatTime(time24) {
                if (!time24) return '';
                const [h, m] = time24.split(':');
                const hour = parseInt(h, 10);
                const ampm = hour >= 12 ? 'PM' : 'AM';
                const hour12 = hour % 12 || 12;
                return `${hour12}:${m} ${ampm}`;
            },

            openGateway() {
                if (!this.form.agreed) {
                    alert('Please tick the confirmation checkbox first.');
                    return;
                }
                this.bank = '';
                this.tac = '';
                this.gwError = '';
                this.gwStep = 'start';
                this.gwSeconds = 300;
                this.showGateway = true;

                clearInterval(this.gwTimer);
                this.gwTimer = setInterval(() => {
                    this.gwSeconds--;
                    if (this.gwSeconds <= 0) {
                        this.closeGateway();
                        alert('Payment session expired. Please try again.');
                    }
                }, 1000);
            },

            closeGateway() {
                clearInterval(this.gwTimer);
                this.showGateway = false;
            },

            isFpx() {
                return this.form.payment_method === 'FPX Online Banking';
            },

            gwClock() {
                const m = Math.floor(this.gwSeconds / 60);
                const sec = String(this.gwSeconds % 60).padStart(2, '0');
                return `${m}:${sec}`;
            },

            async gwNext() {
                if (this.gwStep === 'start') {
                    if (this.isFpx() && !this.bank) {
                        alert('Please choose your bank.');
                        return;
                    }
                    this.gwStep = 'login';
                } else if (this.gwStep === 'login') {
                    this.gwStep = 'tac';
                } else if (this.gwStep === 'tac') {
                    if (this.tac !== '123456') {
                        this.gwError = 'Wrong code. Use 123456.';
                        return;
                    }
                    clearInterval(this.gwTimer);
                    this.gwStep = 'processing';
                    const wait = ms => new Promise(resolve => setTimeout(resolve, ms));
                    await wait(2000);
                    await this.confirmBooking();

                    // confirmBooking() tukar ke step 6 hanya kalau berjaya simpan
                    if (this.step === 6) {
                        this.gwStep = 'success';
                        await wait(1500);
                    }
                    this.showGateway = false;
                }
            },

            async confirmBooking() {
                this.submitting = true;

                // Bina object equipment [equipment_id => qty]
                const equipmentPayload = {};
                this.bows.forEach(b => {
                    if (b.qty > 0) equipmentPayload[b.id] = b.qty;
                });

                try {
                    const res = await fetch("{{ route('booking.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            full_name: this.form.full_name,
                            email: this.form.email || 'guest@majraarchery.com',
                            phone: this.form.phone,
                            nric: this.form.ic_number,
                            event_purpose: this.form.event_purpose,
                            estimated_pax: this.form.pax,
                            start_date: this.form.start_date,
                            end_date: this.form.end_date,
                            start_time: this.form.start_time,
                            end_time: this.form.end_time,
                            equipment: equipmentPayload,
                            payment_method: this.form.payment_method
                        })
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        const msg = data.message || 'Failed to save booking. Please check your information.';
                        alert(msg);
                        this.submitting = false;
                        return;
                    }

                    this.bookingId = data.booking_ref;
                    this.step = 6;
                } catch (err) {
                    alert('Error connecting to server. Please try again.');
                } finally {
                    this.submitting = false;
                }
            },

            downloadPDF() {
                const selectedEquipment = this.bows
                    .filter(b => b.qty > 0)
                    .map(b => `${b.qty}x ${b.name} (RM ${b.rate.toFixed(2)}/day)`);

                window.generateMajraReceipt({
                    ref: this.bookingId,
                    status: 'CONFIRMED',
                    name: this.form.full_name,
                    nric: this.form.ic_number,
                    phone: this.form.phone,
                    purpose: this.form.event_purpose,
                    pax: this.form.pax,
                    dates: this.formatDateRange(),
                    time: `${this.formatTime(this.form.start_time)} - ${this.formatTime(this.form.end_time)}`,
                    equipment: selectedEquipment,
                    payment_method: this.form.payment_method,
                    discount: this.discountAmount(),
                    total: this.grandTotal()
                });
            }
        }
    }
    </script>
</body>
</html>