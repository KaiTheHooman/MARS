# Majra Archery Shop — System Documentation & Progress Checklist

## 1. System Overview & Business Rules
* **Facility Scope:** Single venue-only archery range rented out per day at **RM 300.00/day** (training and Fun Archery were removed).
* **Operating Hours:** Open daily from **8:00 AM – 9:00 PM** (no Monday closure).
* **Equipment Rental:** Optional add-ons (Traditional/Rolan Snake, Compound, and Recurve bows priced per day) strictly for on-premise use. Equipment fields remain hidden unless explicitly ticked by the guest.
* **User Roles:** Unified portal supporting both **Customers** (booking, history, and PDF receipts) and **Staff/Admins** (managing schedules, bookings, and equipment inventory).

---

## 2. Tech Stack & Architecture
* **Backend & Database:** Laravel with **MySQL** (managed via phpMyAdmin).
* **Frontend:** Laravel Blade views + **Alpine.js** (CDN) for UI interactivity (tabs, password toggles, live calculations).
* **Styling:** Single plain CSS file (`public/css/styles.css`) — no Vite, Tailwind, or NPM build steps.
* **PDF Export:** Vector-based **jsPDF + jsPDF-AutoTable** (replaces `html2pdf.js` to prevent viewport clipping and blank margins).
* **Brand Color Palette:**
  * Dark Charcoal: `#121311`
  * Warm Cream: `#FAF8F3`
  * Gold / Yellow Accent: `#FACC15`
  * Border / Divider: `#EAE5DA`
  * Muted Text: `#6B7280`
  * Success Status: `#DCFCE7` (bg) / `#166534` (text)

---

## 3. Current Files & Pages Built

| File / Route | Purpose | Status |
| :--- | :--- | :--- |
| `routes/web.php` | Defines preview routes (`/`, `/booking`, `/login`, `/register`) | Frontend Ready |
| `public/css/style.css` | Centralized brand styles, cards, forms, buttons, and `.auth-*` classes | Complete for Current Views |
| `resources/views/home.blade.php` | Main landing page for Majra Archery Shop | Frontend Ready |
| `resources/views/booking.blade.php` | 6-step Booking Wizard + Step 6 full details + vector PDF export | Frontend Ready (Simulated) |
| `resources/views/login.blade.php` | Unified Login card (Email, Password w/ show/hide, Remember me) | Frontend Ready (Static) |
| `resources/views/register.blade.php` | Customer Registration card (Name, Phone, Email, Password confirm) | Frontend Ready (Static) |
| `majra_archery_frontend_standards.pdf` | Reference guide documenting CSS/UI standards for your developer | Generated |

---

## 4. Project Progress Checklist

### Phase 1: Planning & Frontend UI (Completed)
- [x] Define business scope, flowchart, and ERD
- [x] Set up Laravel environment and switch database from SQLite to **MySQL**
- [x] Build Homepage (`home.blade.php`)
- [x] Build 6-step Booking Wizard (`booking.blade.php`) with live pricing calculations
- [x] Fix Step 6 (`Status & Booking Reference`) layout and vector PDF export (`jsPDF` + `AutoTable`)
- [x] Fix centered `BOOKING CONFIRMED` badge on exported PDF
- [x] Generate `majra_archery_frontend_standards.pdf` for frontend team
- [x] Build Login page frontend (`login.blade.php`)
- [x] Build Register page frontend (`register.blade.php`)

### Phase 2: Database & Authentication (Next Up)
- [ ] Update `users` migration to include `phone` and `role` (`customer` / `admin`) columns
- [ ] Create database migrations for:
  - [ ] `bookings` (reference ID, user ID/guest info, dates, time, pax, event purpose, venue rate, total, payment status)
  - [ ] `equipment` (bow name, daily rate, available stock)
  - [ ] `booking_equipment` (pivot table linking bookings to rented bows, quantity, and subtotal)
- [ ] Run `php artisan migrate` and verify tables in phpMyAdmin
- [ ] Create Eloquent Models (`User`, `Booking`, `Equipment`) with relationships
- [ ] Connect `register.blade.php` and `login.blade.php` to an `AuthController` (with validation, password hashing, and logout)
- [ ] Seed at least one default **Admin** account and the bow inventory

### Phase 3: Booking Backend Integration
- [ ] Create `BookingController` to handle form submissions from `booking.blade.php`
- [ ] Replace frontend Alpine.js simulation with a real `POST` request saving bookings to MySQL
- [ ] Add **date/availability validation** (prevent double-booking the same range on overlapping dates)
- [ ] Add simulated payment status handling (`PAID` / `PENDING`) tied to the saved record
- [ ] Fetch real booking data from MySQL to render Step 6 and generate the PDF receipt

### Phase 4: Dashboards & Final Polish
- [ ] Build **Customer Dashboard** (view own booking history, status, and re-download PDF receipts)
- [ ] Build **Admin Dashboard** (view all bookings, approve/cancel reservations, manage equipment stock/rates)
- [ ] Protect admin routes with middleware so only `role = admin` can access them
- [ ] Test full end-to-end flow: Register → Login → Book Range + Bows → Verify in phpMyAdmin → Download PDF → Admin View