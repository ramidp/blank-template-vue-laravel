# Landing Template

Empty grayscale one-page landing with an admin panel: Laravel 12 + Inertia v3 + Vue 3 + SSR + Filament 5.

Setup, structure, features and commands: see [CLAUDE.md](CLAUDE.md).

Quick start (Windows, inside this folder):

```
composer install
copy .env.example .env
php artisan key:generate
php artisan curator:token
type nul > database\database.sqlite
php artisan migrate --seed
npm install
```

Then, in two terminals: `php artisan serve` and `npm run dev`.

- Site: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin (user from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env`)
