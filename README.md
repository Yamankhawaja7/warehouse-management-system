# Warehouse Management System

A REST API built with **Laravel 12** for managing warehouses, storage locations, products and sales, with separate JWT authentication for customers and staff.

## Features

| Role | What it can do |
|---|---|
| **Customer** | Register and log in, edit profile and password, browse warehouses, categories and products, add to cart, check out, view own invoices, export an invoice to Excel |
| **Warehouse Manager** | Manage warehouses, categories, products (with stock per warehouse), zones and shelves; place products on shelves and find where a product is stored |
| **Sales Manager** | View customers and their invoices, create and delete invoices, update invoice status, apply discounts (see the note below) |
| **Super Admin** | Create, update and remove staff accounts |

> **Note:** the Sales Manager role is currently spelled two different ways in the code (`SalesManeger` / `SalesManager`), so these accounts cannot be created through the API until that is fixed.

## Data model

Stock is tracked at two levels:

- **Per warehouse:** `product_warehouse.stock`
- **Per shelf:** `Warehouse → Zone → Shelf`, with the quantity stored in `product_shelf`

Checkout turns the cart into a sale invoice with its items inside a database transaction.

## Tech stack

- PHP 8.2+, Laravel 12
- JWT authentication (`php-open-source-saver/jwt-auth`), two guards: `api` and `admin`
- PhpSpreadsheet for Excel export
- SQLite by default

## Getting started

```bash
git clone https://github.com/Yamankhawaja7/warehouse-management-system.git
cd warehouse-management-system

composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

The API is served at `http://127.0.0.1:8000/api`.

The seeder creates a Super Admin account for local development. Its credentials are in [`database/seeders/SuperAdminSeeder.php`](database/seeders/SuperAdminSeeder.php); change them before any real use.

## Main endpoints

Protected routes expect the header `Authorization: Bearer <token>`.

### Customer

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/auth/register`, `/api/auth/login`, `/api/auth/logout` | Account and session |
| GET | `/api/auth/profile` | Current user |
| PUT | `/api/profile`, `/api/profile/password` | Update profile or password |
| GET | `/api/warehouse`, `/api/category`, `/api/product` | Browse (add `/{id}` for one item) |
| POST | `/api/cart/add` | Add a product to the cart |
| GET | `/api/cart` | View the cart |
| POST | `/api/checkout` | Create an invoice from the cart |
| GET | `/api/invoices` | Own invoices |
| GET | `/api/sales/invoice/{id}/export` | Download an invoice as Excel |

### Staff

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/admin/login`, `/api/admin/logout` | Staff session |
| GET | `/api/admin/me` | Current staff member |
| GET, POST, PUT, DELETE | `/api/admin/admins` | Staff accounts (Super Admin) |
| POST, PUT, DELETE | `/api/admin/warehouse`, `/api/admin/category`, `/api/admin/product` | Catalogue (Warehouse Manager) |
| GET, POST, PUT, DELETE | `/api/admin/zones`, `/api/admin/shelves` | Storage locations (Warehouse Manager) |
| POST | `/api/admin/inventory/place` | Place a product on a shelf |
| GET | `/api/admin/inventory/shelf/{shelfId}/products` | Products on a shelf |
| GET | `/api/admin/inventory/product/{productId}/locations` | Where a product is stored |
| GET | `/api/sales/customers` | Customers with invoices (Sales Manager) |
| POST, GET, DELETE | `/api/sales/invoice` (add `/{id}` for GET and DELETE) | Create, show or delete an invoice (Sales Manager) |
| PUT | `/api/sales/invoice/{id}/status`, `/api/sales/invoice/{id}/discount` | Update status or apply a discount |
