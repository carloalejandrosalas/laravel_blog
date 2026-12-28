# Laravel Blog

A Laravel 13 blog with a responsive Bootstrap layout and custom Sass styling.

## Current status

The homepage displays sample featured articles and article cards. They are not yet connected to the post model or article pages. The newsletter form is a UI preview: it does not save subscriptions or send email. Post likes, the like count, and read-later buttons are also previews; selections are not saved and reset on refresh.

## Requirements

- PHP 8.3 or later and Composer
- Node.js 20.19.x or 22.12+ and pnpm 12
- SQLite and the PHP SQLite extension (or another configured database)

## Dependencies

### Backend

- Laravel 13.49
- Laravel Tinker 3.2
- Laravel Boost 2.11
- Pest 5.5 with the Laravel plugin 5.0
- Laravel Pint 1.33
- Laravel Pail 1.3
- Laravel PAO 1.1
- Faker 1.24
- Mockery 1.6
- Collision 8.10

### Frontend

- Bootstrap 5.3.9 from the jsDelivr CDN
- Feather Icons from `unpkg.com/feather-icons` (unpinned CDN script)
- Vite 8.4
- Laravel Vite Plugin 3.2
- Sass Embedded 1.109
- Concurrently 10.1
- Laravel Multiplex 0.4 (optional)

Versions reflect the direct dependencies currently declared or installed in the project.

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

Bootstrap 5.3.9 CSS and JavaScript bundles are loaded from the CDN in `resources/views/components/layout.blade.php`. Feather Icons are also loaded from the CDN and initialized with `feather.replace()`. Custom styles live in `resources/css/app.scss`, use BEM-style component classes, and are compiled by Vite. The layout loads the compiled Sass after Bootstrap.

Run `pnpm run build` to generate production assets. A running Vite development server or a production build is required to render the layout's assets.

## Tests

```bash
php artisan test --compact
```
