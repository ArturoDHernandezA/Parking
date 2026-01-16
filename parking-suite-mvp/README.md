# Parking & Valet Suite (MVP)

This zip contains a **Laravel (API)** + **React (Vite SPA)** MVP for a Parking & Valet management system:

- Multi-company (simple: each user belongs to one company)
- Branches
- Parking sessions (enter/exit + amount calculation)
- Incidents (open/resolve)
- Valet tickets (create/deliver)
- Daily report endpoint

## Folders
- `backend/` Laravel API (Sanctum token auth)
- `frontend/` React + Vite SPA

## Quick start (local)

### Backend
```bash
cd backend
cp .env.example .env
# set DB_* in .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend
```bash
cd frontend
npm install
npm run dev
```

Demo login:
- `admin@demo.com`
- `password123`

> Note: This zip does **not** include `vendor/` or `node_modules/` (standard for GitHub). Install dependencies with `composer install` and `npm install`.
