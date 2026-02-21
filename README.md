# Disc Golf Tracker

A Laravel + Vue 3 (Composition API) disc golf tracker with Vuetify UI, SQLite storage, and optional Azure Entra ID login.

## Tech Stack

- Laravel 12
- Vue 3 + Inertia
- Vuetify 3
- SQLite
- PWA (read-only offline cache)
- Azure App Service (container)

## Local Development

### Requirements

- PHP 8.3+ (8.4 recommended for production/container)
- Composer
- Node.js + npm

### Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run dev
```

Visit `http://localhost:8000` (or the URL from `php artisan serve`).

### Seeded Users

- Admin: `admin@discgolf.local` / `password`
- Player: `player@discgolf.local` / `password`

## Azure Entra ID (Microsoft) Login

Local auth uses email/password. For Entra ID (Microsoft) SSO, configure:

```env
ENTRA_CLIENT_ID=your-app-id
ENTRA_CLIENT_SECRET=your-secret
ENTRA_TENANT=common
ENTRA_REDIRECT_URI=http://localhost/login/entra/callback
```

When `ENTRA_CLIENT_ID` is set, the login page shows a “Sign in with Microsoft” button.

## PWA / Offline Read-Only

The app registers a service worker that caches pages and assets. After visiting course pages while online, those pages can be read while offline.

## Docker (Azure App Service)

Build and run locally:

```bash
docker build -t discgolf-tracker .
docker run -p 8080:80 -e APP_KEY=base64:... discgolf-tracker
```

Optional migrations at container start:

```bash
docker run -p 8080:80 -e APP_KEY=base64:... -e RUN_MIGRATIONS=true discgolf-tracker
```

Set `APP_KEY`, `APP_URL`, and any database/env variables in Azure App Service settings.

## Notes

- SQLite is used by default. The database file is created at `database/database.sqlite`.
- Course management is restricted to admin users.
- Rounds are private to the user who created them.
