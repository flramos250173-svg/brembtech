# Deployment Guide

The application builds as a Docker image and deploys from GitHub to Render.
Production uses SQLite and Laravel's local filesystem; no external database or
cloud file-storage service is configured.

## Deploy from GitHub to Render

1. Push the project to the `main` branch on GitHub. Keep `.env` out of Git; it
   is ignored. Production settings and secrets belong in Render environment
   variables.
2. In Render, choose **New + → Blueprint**, connect the GitHub repository, and
   apply its `render.yaml`.
3. Use the `brembtech` web service created by the Blueprint. Commits to the
   connected branch trigger a new deploy.
4. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in the service environment. Optionally
   set `ADMIN_NAME`. The password is only used when creating the account.
5. After deploy, open the service URL and sign in. The health check is `GET /up`.

The Blueprint generates `APP_KEY`; Render supplies the public service URL. The
container builds frontend assets and production Composer dependencies, runs
pending migrations on startup, creates/promotes the optional admin, and caches
the application configuration.

## Persistent local data on Render

The Blueprint attaches a 1 GB persistent disk at
`/var/www/html/storage`. SQLite, product/profile images, payment and delivery
proofs, private delivery documents, sessions, and file cache are stored on this
disk. Laravel serves public uploads through its `public/storage` symlink.

Render persistent disks require a paid web-service plan. The Blueprint uses
Render's Starter plan; a free service has only ephemeral storage and will lose
local database and upload files when it restarts or redeploys. The SQLite
database is intended for a single running web instance. Back up the disk
regularly; the disk is not a substitute for backups.

If replacing an existing deployment, this configuration does not import data
from its old database or upload directory. Export and migrate any existing
records and files before switching the live service.

## Local development

The checked-in `.env.example` uses SQLite at `database/database.sqlite` and
file-backed sessions/cache. Start with:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

`.env` is local-only and must not be committed. Set `APP_KEY`, admin
credentials, and any deployment-specific settings in Render's environment
instead of putting production secrets in GitHub.

## Troubleshooting

- **Build fails:** check the Render build logs; the Docker image installs PHP,
  SQLite, Composer, and Node dependencies and builds Vite assets.
- **Health check fails:** inspect service logs and verify the persistent disk
  is attached and writable. Startup runs migrations before Apache starts.
- **Uploads return 404:** confirm `php artisan storage:link` completed and the
  files exist under `storage/app/public` on the persistent disk.
- **Data disappears:** verify the service is on a paid plan with the Blueprint
  disk attached. A free/ephemeral service cannot retain local data across
  restarts.
