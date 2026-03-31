# Hotel Management Laravel App - TODO Steps

## Phase 1: Project Setup (Current)
- [x] Step 1.1: Delete irrelevant image file
- [x] Step 1.2: Install Laravel 11 via composer create-project
- [x] Step 1.3: Install PHP deps (dompdf, excel, breeze)
- [x] Step 1.4: Install NPM deps (tailwind, alpine, chart.js)
- [x] Step 1.5: Setup Tailwind config with custom colors
- [x] Step 1.6: Create .env.example with Supabase vars
- [x] Step 1.7: php artisan breeze:install blade

## Phase 2: Database (Migrations/Models/Seeders)
- [x] Step 2.1: Configure database.php for PostgreSQL/Supabase
- [x] Step 2.2: Create migrations (rooms, customers, bookings, invoices, users)
- [x] Step 2.3: Create Eloquent Models with UUID, relations, scopes
- [x] Step 2.4: Create Seeders with demo data
- [x] Step 2.5: Add indexes via migration

## Phase 3: Core Backend (Controllers/Services/Requests/Policies)
- [ ] Step 3.1: Create Controllers (Dashboard, Room, Booking, Customer, Invoice, User, Report)
- [ ] Step 3.2: Create Form Requests for validation
- [ ] Step 3.3: Create Services (BookingService, AvailabilityService, InvoiceService)
- [ ] Step 3.4: Create Policies and RoleMiddleware
- [ ] Step 3.5: Setup routes/web.php

## Phase 4: Notifications & PDF
- [ ] Step 4.1: Create Notifications (BookingConfirmed etc.)
- [ ] Step 4.2: Setup Invoice PDF generation

## Phase 5: Frontend (Views/Components)
- [ ] Step 5.1: Create layout/app.blade.php with sidebar/header (Tailwind/Alpine)
- [ ] Step 5.2: Create UI components (x-card, x-badge, x-table etc.)
- [ ] Step 5.3: Build dashboard view with KPIs/Charts
- [ ] Step 5.4: CRUD views for rooms/bookings/customers/invoices
- [ ] Step 5.5: Multi-step booking form
- [ ] Step 5.6: Reports views with Chart.js

## Phase 6: Tests & Polish
- [ ] Step 6.1: Add Feature tests
- [ ] Step 6.2: README.md and final config
- [ ] Step 6.3: Migrate/seed/serve

**Progress: Phase 2 - Migrations created. Next: Models/Seeders**

**Next Action: Complete Models and create seeders**

