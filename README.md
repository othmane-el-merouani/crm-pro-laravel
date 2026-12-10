# CRM Pro — Customer Relationship Management System

> **Note:** This is a **training / academic project** built to practice full-stack web development with Laravel, role-based access control, and relational database modeling.

A multi-role CRM web application built with **Laravel 11** and **Bootstrap 5** for managing prospects, sales pipelines, opportunities, quotes, sales orders, invoices, tasks, and a client self-service portal.

## Features

### Admin Panel (`/admin`)
- **Dashboard:** KPI overview (employees, clients, sales, revenue, prospects, opportunities, tasks, sales teams), 7-day sales chart, and recent activity feed.
- **User & Team Management:** Manage employees, sales teams (`equipes`), and team members (`membres`).
- **Clients & Prospects:** Full CRUD, address tracking, CSV export, and prospect management.
- **Sales Pipeline:** Pipelines, opportunities (with stage updates), quotes (`devis`), CRM tasks (`taches`), interactions, comments, and file attachments (`pieces_jointes`).
- **Catalog, Sales & Invoicing:** Categories, products, sales orders, invoice status tracking, printable invoices, and CSV exports.
- **System:** Support ticket links, in-app notifications, activity log (`journal`), profile management, and application settings (`parametres`).

### Employee Panel (`/employee`)
- Personal sales dashboard, client management, product catalog view, prospects, opportunities (stage management), assigned tasks, and notifications.

### Client Portal (`/client`)
- Client dashboard, purchase history, invoice list with print/PDF view, and profile management.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 11, Laratrust (Role-Based Access Control)
- **Database:** MySQL 8+ (or SQLite for local testing)
- **Frontend:** Blade Templates, Bootstrap 5.3, Font Awesome 6.4, Chart.js, SweetAlert2, Vite 6

## Local Setup

1. **Clone & install PHP dependencies**
   ```bash
   git clone <your-repo-url>
   cd crm-project
   composer install
   ```

2. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your local database credentials (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

3. **Create database, migrate & seed**
   Create an empty MySQL database (e.g., `crm_db`), then run:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Demo Login (Local Training Use Only)**
   After running the database seeders, update the demo credentials in `database/seeders/AdminSeeder.php` or create your own user before any deployment. Example placeholder format:
   - Email: `admin@example.com`
   - Password: `<your-chosen-demo-password>`

5. **Install frontend dependencies & start the server**
   ```bash
   npm install
   npm run build
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser (it redirects to `/login`).

6. **Run tests**
   Tests use an isolated in-memory SQLite database configured in `phpunit.xml`:
   ```bash
   php artisan test
   ```

## Screenshots

Place captured screenshots inside [`docs/screenshots/`](docs/screenshots/):

- [`docs/screenshots/login.png`](docs/screenshots/login.png) — Login screen
- [`docs/screenshots/admin-dashboard.png`](docs/screenshots/admin-dashboard.png) — Admin dashboard KPIs & 7-day sales chart
- [`docs/screenshots/opportunities.png`](docs/screenshots/opportunities.png) — Opportunities & sales pipeline
- [`docs/screenshots/invoice-print.png`](docs/screenshots/invoice-print.png) — Printable invoice view
- [`docs/screenshots/employee-dashboard.png`](docs/screenshots/employee-dashboard.png) — Employee workspace
- [`docs/screenshots/client-portal.png`](docs/screenshots/client-portal.png) — Client purchases & invoices portal
