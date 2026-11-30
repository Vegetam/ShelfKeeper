# ShelfKeeper

ShelfKeeper is a small product catalog manager. Each user keeps their own list of products (name, brand, category, price, weight, description) and can search, sort and page through it, change the category of many products at once, or delete them in bulk.

It is a single-page app built with **Laravel 13**, **Inertia.js 2** and **Vue 3**, styled with Tailwind CSS.

## Screenshots

**Products:** search, sortable columns, pagination, bulk actions

![Product list](docs/screenshots/products.jpg)

**Categories:** add, rename in place; a category that still has products can't be deleted

![Categories](docs/screenshots/categories.jpg)

| Edit a product | Confirm before deleting |
|---|---|
| ![Edit product form](docs/screenshots/edit-product.jpg) | ![Delete confirmation dialog](docs/screenshots/delete-confirm.jpg) |

## Features

- Sign up, log in, password reset and profile management (Laravel Breeze)
- Create, view, edit and delete products
- Manage your own categories: add, rename, delete (only when empty)
- Search by product or category name; sort by name, price or weight; pagination
- Bulk category change and bulk delete for selected products
- Each user can only see and change their own products and categories
- Prices are stored in cents and shown with two decimals (`$1,250.50`)
- Accessible forms (labels and errors linked for screen readers) and confirmation dialogs

## Requirements

- PHP 8.3+ with the `pdo_sqlite` extension enabled (SQLite is the default database)
- Composer
- Node.js 20.19+ or 22.12+, and npm

## Getting started

```bash
composer setup          # installs dependencies, creates .env and the app key, migrates, builds assets
php artisan db:seed     # demo data (recommended)
composer dev            # runs the Laravel server and Vite together
```

Then open http://localhost:8000 and log in with the demo account:

- **Email:** `demo@shelfkeeper.test`
- **Password:** `password`

The demo account has 24 products in 6 categories. The seeder also creates two other users with random data, so you can see that each user only sees their own catalog. Without seeding, register an account and create a category first.

To use MySQL instead of SQLite, set the `DB_*` variables in `.env` and run `php artisan migrate`.

## Tests

```bash
php artisan test   # 58 backend feature tests
npm test           # 15 frontend component tests (Vitest)
```

The backend tests cover authentication, the profile page (including deleting an account that has data), products and categories: ownership rules (a user cannot view, edit or delete another user's products or categories, including through bulk actions), price storage and formatting, and validation. The frontend tests cover the form field, confirmation dialog, toast, select-all checkbox and sortable column header components.

## Project layout

| Path | What's there |
|------|--------------|
| `app/Http/Controllers/ProductController.php` | Product list, CRUD and bulk actions |
| `app/Http/Controllers/CategoryController.php` | Category list, create, rename, delete |
| `app/Policies/` | Ownership rules for products and categories |
| `app/Http/Requests/` | Validation (category names unique per user, categories must be your own) |
| `resources/js/Pages/Product/`, `resources/js/Pages/Category/` | Vue pages |
| `resources/js/Components/` | Shared components (FormField, ConfirmDialog, Toast, sortable headers, pagination) |
| `resources/js/Components/__tests__/` | Vitest component tests |
| `tests/Feature/` | Laravel feature tests |
| `database/seeders/DatabaseSeeder.php` | Demo account and catalog |
