# Case 5: Inventory Tracking System

A full-stack inventory management system built with **Laravel 13** and **MySQL**, developed as a learning project covering the complete data design process from conceptual modeling to physical implementation.

---

## Developers

- Nale, Luther Ian S.
- Dulaca, Amando III R.

Built as part of a full-stack Web Development project.

---

## Features

- **Authentication** — Secure login with bcrypt password hashing
- **Role-Based Access Control** — Admin, Manager, and Staff roles with route-level protection
- **Product Management** — Full CRUD with SKU tracking
- **Category Management** — Organize products by category
- **Supplier Management** — Track product suppliers
- **Warehouse Management** — Manage storage locations
- **Stock Transactions** — Record IN, OUT, and ADJUSTMENT movements
- **Reports** — Inventory summary, low stock alerts, stock movement analysis
- **Search & Filter** — Search and filter across all modules
- **Audit Trail** — Complete log of every create, update, and delete action
- **Barcode Generation** — Auto-generate CODE128 barcodes from SKU codes

---

## Tech Stack

| Layer         | Technology |
|---|---|
| Backend       | Laravel 13 (PHP 8.3)                       |
| Frontend      | Blade Templates + Tailwind CSS + Alpine.js |
| Database      | MySQL 8.0                                  |
| Auth          | Laravel Breeze                             |
| Barcode       | JsBarcode 3.11                             |
| Dev Tools     | Vite, Composer, NPM                        |

---

## Data Design Process

This project follows a structured 3-phase data design process:

### Phase 1 — Conceptual Model
Identified 8 core business entities and their relationships using crow's foot ERD notation.

### Phase 2 — Logical Model
Defined all attributes, data types, primary/foreign keys, and applied normalization rules (1NF, 2NF, 3NF).

### Phase 3 — Physical Model
Translated the logical model into MySQL-specific schema with indexes, constraints, and referential integrity rules.

---

## Database Schema

8 core tables:

- `roles` — User role definitions
- `users` — System users with role assignment
- `categories` — Product categories
- `suppliers` — Product suppliers
- `warehouses` — Storage locations
- `products` — Inventory items with SKU
- `stock_transactions` — All stock movements (IN/OUT/ADJUSTMENT)
- `activity_logs` — Complete audit trail with JSON diff

---

## Installation

### Requirements
- PHP 8.2+
- Composer
- Node.js
- MySQL 8.0+

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/Luther42/inventory-system.git
cd inventory-system
```

**2. Install dependencies**
```bash
composer install
npm install
```

**3. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```env
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

**4. Create the database**
```sql
CREATE DATABASE inventory_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

**5. Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

**6. Start the development servers**
```bash
php artisan serve
npm run dev
```

**7. Visit the application**

Go to `http://localhost:8000`

---

## Default Credentials

| Role | Email | Password |

| Admin | admin@inventory.com | Admin@1234 |

---

## Role Permissions

| Features           | Admin | Manager | Staff |
|---|---|---|---|
| Dashboard          | ✅ | ✅ | ✅ |
| Products           | ✅ | ✅ | ❌ |
| Categories         | ✅ | ✅ | ❌ |
| Suppliers          | ✅ | ✅ | ❌ |
| Warehouses         | ✅ | ✅ | ❌ |
| Stock Transactions | ✅ | ✅ | ✅ |
| Reports            | ✅ | ✅ | ❌ |
| Users              | ✅ | ❌ | ❌ |
| Audit Logs         | ✅ | ❌ | ❌ |

---

## Project Structure
inventory-system/

├── app/

│   ├── Http/

│   │   ├── Controllers/                 # All CRUD + Report controllers

│   │   └── Middleware/                  # RoleMiddleware

│   └── Models/                          # 8 Eloquent models with relationships

├── database/

│   ├── migrations/                      # All table migrations

│   └── seeders/                         # Role and admin user seeders

├── resources/

│   └── views/                           # Blade templates for all modules

├── routes/

│   └── web.php                          # All routes with middleware groups

└── project-docs/                        # Project documentation

---

## Documentation

Navigate and see the `project-docs/` folder for:
- WebDev_Project_Documentation.pdf  or use the Google Docs link : 
  https://docs.google.com/document/d/1Z1PoEx9bmq8g4E_mfODZg6w3MhBhy7-StzI0gWPcEog/edit?usp=sharing

- WebDev_Project_CodeScreenshots.pdf  or use the Google Docs link : 
  https://docs.google.com/document/d/1TaVQxZm3MsF_5jjzUKmmZSpXItkN73YWB6FjM3Vxruw/edit?usp=sharing

- System demonstration video YouTube link: https://youtu.be/Tn6fY4isosU?si=tuWiNV2jSX1VDf6Y

---

## License

This project is for educational purposes.
