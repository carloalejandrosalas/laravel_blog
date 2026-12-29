# Laravel Blog

A Laravel 13 blog with a responsive Bootstrap layout and custom Sass styling.

## Current status

The homepage displays published posts from the database, including the latest story, an editor's pick, and highlighted stories. Story pages are available by slug. The authenticated All Stories page lists published posts.

Signed-in readers can like or save stories; these selections persist and appear in separate lists on the Bookmarks page. Each list has independent pagination. Guests are prompted to sign in or register when they try to like or save a story.

The newsletter form is a UI preview: it does not save subscriptions or send email.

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
- Rector 2.9
- Faker 1.24
- Mockery 1.6
- Collision 8.10

### Frontend

- Bootstrap 5.3.9 CSS from the jsDelivr CDN, with JavaScript bundled by Vite
- Feather Icons from `unpkg.com/feather-icons` (unpinned CDN script)
- Alpine.js 3.17 and SweetAlert2 11.26
- TypeScript 7.1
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

The example environment uses SQLite. Configure `.env` before migrating if you prefer another database. Do not overwrite an existing `.env` file. The homepage currently expects at least one published post in the database.

Start the application and Vite in separate terminals:

```bash
php artisan serve
```

```bash
pnpm run dev
```

## Frontend

The layout loads Bootstrap CSS and Feather Icons from CDNs and initializes icons with `feather.replace()`. The Vite entry point `resources/js/app.ts` imports Bootstrap JavaScript and registers the Alpine post components. Custom BEM-style Sass is compiled from `resources/css/app.scss`, with component and page styles in `resources/css/components/` and `resources/css/pages/`.

The reusable paginator in `resources/views/components/common/paginator.blade.php` retains existing query parameters when changing pages. Bookmarks use `page-saved` and `page-liked` independently.

Run `pnpm run build` to generate production assets. A running Vite development server or a production build is required to render the layout's assets.

## Tests

```bash
php artisan test --compact
```
