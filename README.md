# Fees Management Module – Phase 1

A school fees management system built with **Laravel 11 + MySQL + Tailwind/Blade**.
Implements the Phase 1 spec: student-wise fee setup, payment entry, receipt generation,
pending dues tracking, payment history, and a fees dashboard.

## Features (Phase 1)

- Student CRUD with class / section / academic year tagging.
- Per-student fee structures (yearly / monthly / quarterly / one-time, with discount).
- Payment entry with auto-generated unique receipt numbers (`RCP-0001`, `RCP-0002`, …).
- Payment cancellation with reason (soft-cancel — payments are never hard-deleted).
- Pending dues list with class / status filters and live totals.
- Fees dashboard with today's collection, monthly collection, total pending,
  students-with-dues count, and recent payments.
- Printable receipt page (`window.print()` ready, stripped of nav chrome).
- Role-based permissions via [Spatie Permission](https://spatie.be/docs/laravel-permission)
  (Admin, Accountant, Principal, Viewer).
- Search across name / admission no. / mobile / receipt no. / reference no.

## Tech Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 11 |
| Database | MySQL 8 |
| Auth + UI starter | Laravel Breeze (Blade + Tailwind + Alpine) |
| Roles / permissions | spatie/laravel-permission |
| Frontend build | Vite + Tailwind |

## Quick Start

### 1. Prerequisites

- PHP 8.3+ with extensions: `mbstring`, `xml`, `bcmath`, `mysql`, `zip`, `intl`, `gd`
- Composer 2.x
- MySQL 8.x (or compatible MariaDB)
- Node.js 18+ and npm

### 2. Setup

```bash
git clone <this repo>
cd fees-management

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Edit `.env` and set the MySQL credentials (default expects):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fees_management
DB_USERNAME=fees_user
DB_PASSWORD=fees_password
```

Create the database / user (one-time):

```sql
CREATE DATABASE fees_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'fees_user'@'localhost' IDENTIFIED BY 'fees_password';
GRANT ALL PRIVILEGES ON fees_management.* TO 'fees_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Migrate + seed

```bash
php artisan migrate:fresh --seed
```

This creates the schema and seeds:

- 4 roles with permissions
- 3 demo users (password is `password` for all):
  - `admin@school.test`        – full access
  - `accountant@school.test`   – record / view payments
  - `principal@school.test`    – read-only dashboard / reports
- 8 sample students with mixed paid / partial / unpaid status

### 4. Run

```bash
npm run build         # one-time asset build
php artisan serve     # http://127.0.0.1:8000
```

For development with hot-reloading assets, run `npm run dev` in a second terminal.

Login at `http://127.0.0.1:8000/login` with one of the demo accounts.

## Module Layout

```
app/
  Http/
    Controllers/
      DashboardController.php
      StudentController.php
      FeeStructureController.php
      FeePaymentController.php
      PendingFeesController.php
      ReceiptController.php
    Requests/                 # form-request validation
      StoreStudentRequest.php
      UpdateStudentRequest.php
      StoreFeeStructureRequest.php
      UpdateFeeStructureRequest.php
      StoreFeePaymentRequest.php
      CancelFeePaymentRequest.php
  Models/
    Student.php
    FeeStructure.php
    FeePayment.php
    FeeAdjustment.php
  Services/
    FeeCalculationService.php # all fee maths in one place
    ReceiptNumberGenerator.php

database/
  migrations/
    *_create_students_table.php
    *_create_fee_structures_table.php
    *_create_fee_payments_table.php
    *_create_fee_adjustments_table.php
  seeders/
    RoleSeeder.php
    DemoDataSeeder.php

resources/views/
  dashboard.blade.php         # Fees dashboard
  students/                   # index / create / edit / show
  fee_structures/             # create / edit (assignment form)
  payments/                   # create / index (payment history)
  pending/                    # index (pending fees list)
  receipts/                   # show (printable receipt)
```

## Domain Rules

- **Pending = Total Fees − Discount − Adjustments − Posted Payments.** Cancelled payments
  do not count.
- **One active fee structure per student per academic year.** Storing a new active
  structure for the same year deactivates the previous one (preserved as `inactive`).
- **Receipt numbers are sequential and unique** (`RCP-0001`, …) — generated inside
  a transaction with `lockForUpdate()` to avoid duplicates under concurrency.
- **Soft-deletes everywhere.** Students, structures, payments, and adjustments are never
  hard-deleted, so audit trails are preserved.
- **Cancelled payments are kept** with `cancel_reason`, `cancelled_at`, `cancelled_by` —
  never deleted.
- **Validation** matches the spec exactly:
  - amount must be `> 0`
  - `payment_date` cannot be in the future
  - `discount_amount ≤ total_fees`
  - `payment_mode` must be one of `cash, upi, bank, cheque, card, other`

## Roles & Permissions

| Role | Manage students | Manage structures | Record payments | Cancel payments | View pending / dashboard / reports |
| --- | --- | --- | --- | --- | --- |
| admin | ✓ | ✓ | ✓ | ✓ | ✓ |
| accountant |   | ✓ | ✓ |   | ✓ |
| principal |   |   |   |   | ✓ |
| viewer |   |   |   |   | ✓ (no reports) |

## Out-of-scope (per Phase 1 spec)

- Online payment gateway integration
- SMS / WhatsApp reminders
- Installment scheduler
- Scholarship workflow
- GST / tax invoice
- Multi-school support
- Parent portal
