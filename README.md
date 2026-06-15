# POS System

A simple Point of Sale (Categories & Products) management app.

- **Backend**: Laravel 12 (REST API)
- **Frontend**: Vue 3 + Vite + Tailwind CSS

## Features

- Categories CRUD (create, edit, delete, search, product count)
- Products CRUD (create, edit, delete, search, filter by category, SKU, pagination, sorting)
- Dashboard with totals, inventory value, and low-stock alerts
- Form validation with friendly error messages (frontend + backend)
- Toast notifications and delete confirmation dialogs
- CORS configured for separate frontend/backend deployments

---

## 1. Backend Setup (Laravel)

```bash
cd backend
cp .env.example .env
composer install --no-dev --optimize-autoloader   # use without --no-dev for local dev
php artisan key:generate
```

### Database

By default the app uses **SQLite** (`database/database.sqlite`). To create it:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

To use MySQL/Postgres instead, update `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos
DB_USERNAME=root
DB_PASSWORD=secret
```

then run `php artisan migrate --seed`.

### CORS

Set the allowed frontend origin(s) in `.env`:

```
CORS_ALLOWED_ORIGINS=https://your-frontend-domain.com
```

Multiple origins can be comma-separated.

### Run (development)

```bash
php artisan serve
```

API will be available at `http://127.0.0.1:8000/api`.

### Run (production)

- Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- Run `php artisan config:cache route:cache view:cache`.
- Point your web server (Nginx/Apache) document root to `backend/public`.
- Ensure `storage/` and `bootstrap/cache/` are writable by the web server user.

---

## 2. Frontend Setup (Vue)

```bash
cd frontend
cp .env.example .env
npm install
```

Edit `.env` to point at your API:

```
VITE_API_BASE_URL=https://your-api-domain.com/api
```

### Run (development)

```bash
npm run dev
```

### Build for production

```bash
npm run build
```

This outputs static files to `frontend/dist/`. Deploy this folder to any static host (Netlify, Vercel, S3 + CloudFront, Nginx, etc.). Make sure your web server falls back unknown routes to `index.html` (SPA routing).

Example Nginx config for SPA fallback:

```nginx
location / {
    try_files $uri $uri/ /index.html;
}
```

---

## 3. API Endpoints

| Method | Endpoint              | Description                  |
|--------|-----------------------|-------------------------------|
| GET    | /api/categories        | List categories (supports `?search=`) |
| POST   | /api/categories        | Create category |
| GET    | /api/categories/{id}    | Show category |
| PUT    | /api/categories/{id}    | Update category |
| DELETE | /api/categories/{id}    | Delete category (blocked if it has products) |
| GET    | /api/products           | List products (supports `?search=`, `?category_id=`, `?sort=`, `?direction=`, `?page=`, `?per_page=`, `?all=true`) |
| POST   | /api/products           | Create product |
| GET    | /api/products/{id}      | Show product |
| PUT    | /api/products/{id}      | Update product |
| DELETE | /api/products/{id}      | Delete product |
| GET    | /api/dashboard          | Totals + low-stock products |

---

## 4. Notes for Deployment

- Run `php artisan migrate --force` on deploy to apply new migrations (adds `sku` column and unique indexes).
- Generate a fresh `APP_KEY` per environment (`php artisan key:generate`).
- Never commit real `.env` files; use `.env.example` as the template.
- The seeder creates sample categories/products for testing — skip `--seed` in production unless you want demo data.
