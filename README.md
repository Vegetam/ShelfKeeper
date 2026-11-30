# ShelfKeeper

ShelfKeeper is a small product catalog manager. Each user keeps their own list of products (name, brand, category, price, weight, description) and can search, sort and page through it, change the category of many products at once, or delete them in bulk.

It is a single-page app built with **Laravel 13**, **Inertia.js 2** and **Vue 3**, styled with Tailwind CSS.

## Features

- Sign up, log in, password reset and profile management (Laravel Breeze)
- Create, view, edit and delete products
- Search by product or category name; sort by name, price or weight; pagination
- Bulk category change and bulk delete for selected products
- Each user can only see and change their own products
- Prices are stored in cents and shown with two decimals (`$1,250.50`)

## Requirements

- PHP 8.3+ with the `pdo_sqlite` extension enabled (SQLite is the default database)
- Composer
- Node.js 20.19+ or 22.12+, and npm

## Getting started

```bash
composer setup          # installs dependencies, creates .env and the app key, migrates, builds assets
php artisan db:seed     # optional: 5 demo users, 10 categories, 150 products
composer dev            # runs the Laravel server and Vite together
```

Then open http://localhost:8000. Seeded demo users all have the password `password`; their emails are random, so either register a new account or look one up with:

```bash
php artisan tinker --execute "echo App\Models\User::first()->email;"
```

To use MySQL instead of SQLite, set the `DB_*` variables in `.env` and run `php artisan migrate`.

## Tests

```bash
php artisan test
```

The feature tests cover authentication, the profile page, and products: ownership rules (a user cannot view, edit or delete another user's products, including through bulk actions), price storage and formatting, and validation.

## Project layout

| Path | What's there |
|------|--------------|
| `app/Http/Controllers/ProductController.php` | Product list, CRUD and bulk actions |
| `app/Policies/ProductPolicy.php` | Ownership rules for products |
| `app/Http/Requests/` | Validation for create/update and bulk update |
| `resources/js/Pages/Product/` | Vue pages: list, create, edit, show, bulk edit |
| `resources/js/Components/` | Shared components (sortable headers, pagination, toast, checkboxes) |
| `tests/Feature/` | Feature tests |
