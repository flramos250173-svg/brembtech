# Deployment Guide

The application builds as a Docker image and deploys from GitHub to Render's
free web-service tier. Firestore is the durable store for marketplace records,
Firebase Storage keeps uploads, and SQLite is rebuilt as a local query cache on
each service start. Firebase Authentication handles sign-in.

## Deploy from GitHub to Render

1. Push the project to the `main` branch on GitHub. Keep `.env` out of Git; it
   is ignored. Production settings and secrets belong in Render environment
   variables.
2. In Render, choose **New + → Blueprint**, connect the GitHub repository, and
   apply its `render.yaml`.
3. Use the `brembtech` web service created by the Blueprint. Commits to the
   connected branch trigger a new deploy.
4. Add a Render Secret File named `firebase-service.json`. The app reads it from
   `/etc/secrets/firebase-service.json`; `.dockerignore` keeps it out of the
   Docker image. Set `ADMIN_EMAIL`, `ADMIN_PASSWORD`, and optionally
   `ADMIN_NAME` in the service environment. At startup the service-account key
   seeds or updates the matching Firebase Auth admin account and the Laravel
   admin row.
5. In Firebase Console for project `app-73-3070b`, create the Firestore
   database and Firebase Storage bucket if they do not exist. Add the Render
   service hostname under **Authentication → Settings → Authorized domains**.
   The app enables email/password sign-in and seeds the admin account at
   startup. Configure Google once in Firebase Console with its OAuth client ID
   and secret; the app enables that provider configuration at startup.
6. Publish the included Firestore rules with the Firebase CLI:

   ```bash
   firebase deploy --only firestore:rules --project app-73-3070b
   ```

7. After deploy, open the service URL and sign in. The health check is `GET /up`.

The Blueprint generates `APP_KEY`; Render supplies the public service URL. The
container builds frontend assets and production Composer dependencies, runs
pending migrations, restores SQLite records from Firestore, provisions the
admin identity, and caches the application configuration on startup.

The Firebase web configuration in `render.yaml` is public client configuration.
The Laravel server verifies Firebase ID token signatures against Google's
published certificates before creating its own session. Firestore's private
server collections are written with the Render Secret File credentials; client
rules expose only each user's limited profile. Admin roles are stored in the
server-managed users collection and cannot be changed by a client profile write.

The Firestore sync command seeds collections from the current SQLite database
on its first run. On later starts it restores the disposable SQLite query cache
from Firestore. The Render free filesystem is ephemeral and the app stores new
uploads in Firebase Storage; temporary local sessions are expected to reset
after an instance restart. Free web services can sleep after inactivity and
have a cold start when the next request arrives.

Existing Laravel users can sign in once with their current email/password. If
their Firebase account does not exist yet, the app creates it after Laravel
validates the existing credentials, then links the Firebase UID to the existing
Laravel role and data.

Grant the service account access to Firestore data, Firebase Storage objects,
and Firebase Authentication administration. The key file must be named exactly
`firebase-service.json` in Render Secret Files. Never commit the file or copy it
into the image. If the current deployment has an attached disk, first deploy
this code while that disk is still attached: startup copies its existing uploads
into Firebase Storage. After that deploy succeeds, switch the Blueprint service
to the free plan and remove the disk. Do not detach the disk before the copy is
complete.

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
- **Health check fails:** inspect service logs. Confirm the Secret File name,
  Firebase service-account project, Firestore database, and service-account IAM
  permissions for Firestore, Storage, and Firebase Authentication.
- **Uploads return 404:** confirm the Firebase Storage bucket exists and the
  service account can read and write objects.
- **Data disappears:** inspect Firestore collections and verify `FIRESTORE_SYNC_ENABLED=true`.
  Do not rely on SQLite or the Render filesystem for durable data on the free tier.
