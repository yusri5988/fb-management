# FrenzyBite Admin

Admin panel for inventory product, delivery order, and simple accounting using Laravel + Tailwind CSS + MySQL.

## Stack

- Laravel 12
- Blade + Tailwind CSS (Breeze auth scaffolding)
- MySQL
- Spatie Laravel Permission (role/permission)

## Modules (Schema Ready)

- Inventory: categories, units, products, stock movements
- Sales and Delivery: customers, sales orders, delivery orders
- Accounting: sales register, expenses, cashflow statement
- Access Control: roles and permissions

## Initial Roles

- admin
- warehouse
- finance

## Default Admin Account

- Email: `admin@frenzybite.local`
- Password: `password`

## Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Copy env and generate app key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=frenzybite_management
DB_USERNAME=root
DB_PASSWORD=
```

4. Create database, migrate, seed:

```bash
php artisan migrate --seed
```

5. Build frontend assets:

```bash
npm run build
```

6. Run app:

```bash
php artisan serve
```

## Notes

- Dashboard already shows key metrics and low stock alert.
- This setup focuses on foundation/schema/auth; CRUD flow can be added next per module.
