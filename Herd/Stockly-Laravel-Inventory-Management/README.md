# Stockly Inventory Management — Laravel + Blade + MySQL

A complete inventory management system based on the supplied Figma design and backend reference. It includes session authentication, a responsive Blade dashboard, product and supplier CRUD, stock-in/out transactions, tracking/history, settings, validation, CSRF protection, and the original Sanctum API routes.

## Requirements

- PHP 8.2 or newer
- Composer 2
- MySQL 8+ (XAMPP MySQL is fine)

## Setup

1. Extract the ZIP and open a terminal in the project folder.
2. Install dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and app key:

   **Windows:**
   ```bat
   copy .env.example .env
   php artisan key:generate
   ```

   **macOS/Linux:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create a MySQL database named `inventory_management`. Update `DB_USERNAME` and `DB_PASSWORD` in `.env` if needed.
5. Create tables and demo records:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Start Laravel:

   ```bash
   php artisan serve
   ```

7. Open `http://127.0.0.1:8000`.

## Demo login

- Email: `admin@stockly.test`
- Password: `password`

## Main routes

- `/` dashboard
- `/products` product CRUD
- `/stock` stock in/out
- `/suppliers` supplier CRUD
- `/tracking` transaction history
- `/settings` profile/security
- `/api/*` reference JSON API secured with Sanctum

## Architecture

- `app/Models`: Eloquent models mapped to the supplied `tbl_*` schema
- `app/Http/Controllers`: web and API business logic
- `resources/views`: Blade UI based on the Figma template
- `public/css/app.css`: responsive visual system
- `database/migrations`: MySQL schema
- `database/seeders/DatabaseSeeder.php`: demo data

The application recalculates product/stock status automatically: 0 is out of stock, 1–10 is low stock, and over 10 is in stock.
