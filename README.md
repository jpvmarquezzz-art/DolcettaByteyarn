# Dolcetta — Artisanal Gelateria & Point-of-Sale System

Dolcetta is a CodeIgniter 4 web application and counter Point-of-Sale (POS) system built for an artisanal gelato shop, integrating routing and MVC, database operations, validated CRUD forms with server-side image processing, and session-based staff authentication.

- **Brand:** Dolcetta
- **Currency:** Philippine Peso (`₱`)
- **Application Timezone:** `Asia/Manila`
- **Database:** MySQL / MariaDB (`InnoDB`, `utf8mb4`)

---

## Requirements

- **PHP:** `^8.2` (verified on PHP `8.2.12`)
- **Required PHP Extensions:**
  - `gd` (with JPEG, PNG, and WebP support for image validation, center-cropping, and re-encoding)
  - `intl`
  - `mbstring`
  - `mysqli`
  - `fileinfo` (MIME inspection of uploaded images)
  - `json`
- **Composer:** `2.x`
- **Database Server:** MySQL 8+ or MariaDB 10.4+ (InnoDB engine)

---

## Installation & Setup

1. **Install PHP dependencies** (from the project root):
   ```bash
   composer install
   ```

2. **Create the MySQL / MariaDB databases:**
   ```sql
   CREATE DATABASE IF NOT EXISTS dolcetta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE IF NOT EXISTS dolcetta_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   *(Optional)* You can inspect or import the standalone baseline DDL directly from `schema.sql`. When using CodeIgniter migrations (recommended), let `php spark migrate` create the tables on a clean database.

3. **Configure environment variables:**
   Copy `.env.example` to `.env` and update your local database credentials if different from the XAMPP defaults:
   ```bash
   cp .env.example .env
   ```
   Key settings in `.env`:
   - `app.baseURL = 'http://localhost:8080/'`
   - `app.appTimezone = 'Asia/Manila'`
   - `database.default.database = dolcetta`
   - `database.default.username = root`
   - `database.default.password =`

4. **Ensure writable & upload directories exist and are writable:**
   - `writable/cache/`
   - `writable/logs/`
   - `writable/session/`
   - `writable/uploads/`
   - `public/uploads/products/`
   - `public/uploads/avatars/`

   Note: `public/uploads/.htaccess` disables PHP script execution and directory listing in upload locations.

5. **Run database migrations and seed demonstration data:**
   ```bash
   php spark migrate
   php spark db:seed DolcettaSeeder
   ```

6. **Run the application locally:**
   ```bash
   php spark serve --host 127.0.0.1 --port 8080
   ```
   Open `http://127.0.0.1:8080/` (or `http://localhost:8080/`) in your browser.

---

## Local Demonstration Staff Credentials

> **Note:** These are **local demonstration credentials** created by `app/Database/Seeds/DolcettaSeeder.php` using `password_hash()`. Change or remove them before deploying outside a local academic/demo environment.

| Role / Display Name | Username | Password |
|---|---|---|
| Elena Navarro | `admin` | `Dolcetta2026!` |
| Marco Villanueva | `marco` | `Scoop2026!` |

---

## Application Routes

### Public Routes
- `GET /` — Public homepage (Hero, live database Flavor Showcase, Brand Story, Footer)
- `GET /login` — Staff login form (redirects authenticated staff to `/dashboard`)
- `POST /login` — Authenticates staff credentials and regenerates the session

### Protected Staff Routes (protected by `AuthFilter`)
- `POST /logout` — Destroys staff session and redirects to `/login`
- `GET /dashboard` — Today's `Asia/Manila` revenue, transaction count, units sold, low/zero-stock counts, and recent sales
- `GET /pos` — Record Sale (Point-of-Sale) interface
- `POST /pos/record` — Transactional sale recording and inventory deduction
- `GET /sales` — Read-only Sales History ledger with search, date-range filter, and pagination
- `GET /products`, `GET /products/create`, `POST /products/store`, `GET /products/edit/{id}`, `POST /products/update/{id}`, `POST /products/delete/{id}` — Product CRUD with 800×800 image processing
- `GET /customers`, `GET /customers/create`, `POST /customers/store`, `GET /customers/edit/{id}`, `POST /customers/update/{id}`, `POST /customers/delete/{id}` — Customer CRUD
- `GET /staff`, `GET /staff/create`, `POST /staff/store`, `GET /staff/edit/{id}`, `POST /staff/update/{id}`, `POST /staff/delete/{id}` — Staff account CRUD with password hashing and 256×256 avatar processing

---

## Key Architectural Notes

- **One-Product-Per-Sale Design:** In accordance with the `sales` table schema (`product_id`, `customer_id`, `sold_by`, `quantity`, `total_price`, `created_at`), each POS transaction sells one selected gelato product at a positive whole-number quantity. Unit price and `sold_by` are always resolved server-side from the database and authenticated session, and totals are computed in integer centavos inside a single InnoDB transaction (`FOR UPDATE` row lock + conditional stock update + insert).
- **Deletion Restrictions Preserving Sales History:** All foreign keys on `sales` use `ON DELETE RESTRICT`. Products, customers, and staff accounts referenced by recorded sales cannot be deleted, and controllers return a clear explanation instead of cascading deletes. Staff accounts also block self-deletion and deletion of the final remaining account.
- **Image Processing & Fallbacks:** `App\Services\ImageService` validates uploads (max 2 MB, MIME + `getimagesize` + GD decode for JPEG/PNG/WebP), ignores user filenames, center-crops to square (`800×800` products, `256×256` avatars), and re-encodes as `.jpg` under `public/uploads/`. Shared fallback assets (`public/assets/images/fallback-product.png` and `fallback-avatar.png`) are never deleted.

---

## Running Verification Checks

1. **Automated PHPUnit Feature & Integration Suite** (runs against `dolcetta_test`):
   ```bash
   vendor\bin\phpunit --testsuite Dolcetta --testdox
   ```

2. **Multi-Process Concurrency Test** (verifies InnoDB `FOR UPDATE` prevents overselling):
   ```bash
   php tests\dolcetta\ConcurrencyCheck.php
   ```

3. **Standalone Schema Check:**
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS dolcetta_schema_check;"
   mysql -u root dolcetta_schema_check < schema.sql
   ```

---

## Asset Credits

- Local fonts (`Playfair Display` and `Plus Jakarta Sans`) are bundled locally in `public/assets/fonts/` with `public/css/fonts.css`.
- Product, hero, and story gelato photography (`public/assets/images/`) and fallback graphics were generated and prepared specifically for this Dolcetta project; no external hotlinked images are used.
