# Bremb E-Commerce (Tech Market)

A Laravel 12 marketplace where buyers browse products, place orders, and upload
payment proofs, while sellers manage their listings and orders, delivery riders
handle fulfilment, and admins monitor the whole marketplace.

## Features

- Public product catalog with search, category filter, product details, and comments.
- Role-based accounts: **buyer**, **seller**, **delivery**, and **admin**.
- Buyer checkout with payment proof upload and order cancellation requests.
- Seller dashboard for product CRUD, order approval, delivery assignment, payment
  verification, and order reports/export.
- Delivery dashboard with requirement submission, live location updates, and
  delivery status/proof of delivery.
- Admin dashboard for users, orders, seller reports, activity logs, and delivery
  document review.
- Profile management with photo upload.

## Tech stack

- PHP 8.2+ / Laravel 12
- Blade templates, Tailwind CSS 4, Vite 7
- SQLite locally and on Render
- Docker image based on `php:8.3-apache`

## Quick start (local)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

The included `.env.example` uses SQLite and file-backed local storage. After
running migrations, visit <http://localhost:8000>.

To create an admin, register normally and run:

```bash
php artisan tinker --execute="\App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);"
```

## Deployment

The project deploys from GitHub to [Render](https://render.com) using the
included `Dockerfile` and `render.yaml` blueprint. Render uses SQLite and local
file storage on a persistent disk; see **[DEPLOYMENT.md](DEPLOYMENT.md)** for
setup and plan requirements.

## License

MIT
