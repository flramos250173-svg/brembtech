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
- Firebase Authentication with Google and email/password sign-in, Firestore-backed marketplace records, and Neocities file uploads.

## Tech stack

- PHP 8.2+ / Laravel 12
- Blade templates, Tailwind CSS 4, Vite 7
- SQLite locally, with Firestore-backed records and Neocities-hosted uploads on Render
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

The included `.env.example` uses SQLite and file-backed local storage. The
Firebase mirror is disabled locally until a Firebase service account file is
provided. After running migrations, visit <http://localhost:8000>.

Set `NEOCITIES_API_KEY` in `.env` for uploads. Product images and avatars are
public. Receipts, delivery proofs, and ID/license files are encrypted with
`APP_KEY` before upload and served only through authenticated app routes. Keep
the same `APP_KEY` to preserve access to encrypted uploads.

For local admin access, set `ADMIN_EMAIL`, `ADMIN_NAME`, and `ADMIN_PASSWORD` in
`.env`, then run `php artisan app:create-admin`. With Firestore enabled, the
command also provisions the Firebase Authentication account from the service
account secret.

Firebase's web configuration is public and is included in `.env.example`. Never
put a service-account key or admin password in source control.

## Deployment

The project deploys from GitHub to [Render](https://render.com) using the
included `Dockerfile` and `render.yaml` blueprint. Firestore persists marketplace
records, Neocities persists uploads, and SQLite is restored as a local
query cache on startup. See **[DEPLOYMENT.md](DEPLOYMENT.md)** for setup.

For the role-by-role presentation flow and preflight checklist, see
**[DEFENSE_DEMO_GUIDE.md](DEFENSE_DEMO_GUIDE.md)**.

## License

MIT
