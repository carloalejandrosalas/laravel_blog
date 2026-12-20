# Laravel Blog

A Laravel 13 blog with a responsive Bootstrap layout and custom Sass styling.

## Current status

The homepage displays sample featured articles and article cards. They are not yet connected to the post model or article pages. The newsletter form is a UI preview: it does not save subscriptions or send email.

## Requirements

- PHP 8.3 or later and Composer
- Node.js 20.19.x or 22.12+ and pnpm
- SQLite and the PHP SQLite extension (or another configured database)

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
pnpm install
pnpm run build
```

The example environment uses SQLite. Configure `.env` before migrating if you prefer another database. Do not overwrite an existing `.env` file.

Start the application and Vite in separate terminals:

```bash
php artisan serve
```

```bash
pnpm run dev
```

## Frontend

Bootstrap CSS and its JavaScript bundle are loaded from the CDN in `resources/views/components/layout.blade.php`. Custom styles live in `resources/css/app.scss`, use BEM-style component classes, and are compiled by Vite. The layout loads the compiled Sass after Bootstrap.

Run `pnpm run build` to generate production assets. A running Vite development server or a production build is required to render the layout's assets.

## Tests

```bash
php artisan test --compact
```
