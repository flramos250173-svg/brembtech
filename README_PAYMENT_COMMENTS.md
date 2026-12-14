# Bremb Shop — Payment Methods and Product Comments

## Features included
- Login, logout, buyer/seller registration, and password-reset email request.
- Buyer product catalog and search, product detail, checkout, order history.
- Payment choices: Cash on Delivery (COD), GCash manual transfer, and bank transfer.
- Upload of receipt screenshot plus transaction/reference number for manual payment methods.
- Admin payment verification and rejection with notes.
- Product rating/comment (one review per buyer per product); users can delete their own comments, admins can moderate.
- Role middleware for buyer, seller, and admin routes.
- Server-side validation, CSRF forms, owner checks, stock validation/decrement in a database transaction.

## Setup (Windows/XAMPP PowerShell)
1. Extract this ZIP into `C:\xampp\htdocs\bremb`.
2. Copy `.env.example` to `.env` (do not share your real `.env` publicly).
3. Set database credentials in `.env`, then create the database in phpMyAdmin.
4. Run:
   ```powershell
   composer install
   php artisan key:generate
   php artisan optimize:clear
   php artisan migrate
   php artisan storage:link
   ```
5. Start Apache/MySQL in XAMPP and run `php artisan serve`, or configure the project public folder in Apache.
6. Register an account. New accounts can only register as buyer or seller. To create an admin, update a trusted account's `role` to `admin` directly in the database.
7. Add products from a seller account. Test checkout, then log in as admin and open Admin > Payment Verification.

## Important payment notes
GCash and bank transfer are **manual proof-of-payment workflows**, not live payment gateway integrations. No money is charged by this code. Before real use, configure and communicate verified payment details securely. Never mark a transfer paid unless you independently verify it in the official account. For live payments, integrate an official provider API and signed webhooks.

## Email password reset
The password reset form uses Laravel's password broker. Configure `MAIL_*` values in `.env` for reset emails to be delivered.

## Database note
The migrations create the shop tables and add payment fields to orders. If your existing database was modified manually or older migrations have already run against a different schema, back it up first and inspect the schema before migrating. Do not run `migrate:fresh` on a database with data you need to keep.

## PDF mockup coverage
The provided 42-page PDF is treated as a visual reference. This update implements the main product, checkout/payment, order, admin verification, and product review/comment flows. It does not claim every static mockup screen (for example all profile-edit, refund, and analytics screens) is implemented end-to-end.
