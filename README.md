# URL Shortener — Sembark Tech Assignment

A multi-tenant URL shortening service built with Laravel, featuring role-based access control, company management, invitation system, and short URL generation.

---

## Tech Stack

| Layer          | Technology             |
|----------------|------------------------|
| Framework      | Laravel 12 (PHP 8.3)   |
| Database       | MySQL 8.0+ (dev) / SQLite (tests) |
| Authentication | Laravel Breeze          |
| Frontend       | Blade templates (plain HTML + inline CSS) |
| Testing        | PHPUnit 12              |

---

## Features Implemented

- **Roles**: SuperAdmin, Admin, Member, Sales, Manager
- **SuperAdmin seeder** using raw SQL (`database/seeders/SuperAdminSeeder.php`)
- **Login / Logout** via Laravel Breeze
- **Invitation system** — SuperAdmin invites Admins into new companies; Admins invite Members/Sales/Managers into their own company
- **Short URL creation** — Only Member, Sales, Manager roles can generate short URLs
- **Short URL redirect** — `GET /r/{code}` requires authentication (not publicly resolvable)
- **Role-scoped dashboards** — Each role sees only the data they're authorized to see
- **CSV download** — Role-scoped export of short URLs
- **Date filters** — Today / Last Week / Last Month on dashboard
- **Hit counter** — Tracks redirect count for each short URL
- **68 automated tests** covering authorization, URL creation, scoping, invitation flows, and more

---

## Setup Instructions

### Prerequisites

- PHP >= 8.3
- Composer
- MySQL 8.0+
- Node.js + npm

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/<your-username>/url-shortener.git
cd url-shortener

# PHP dependencies
composer install

# JS dependencies (for Vite build)
npm install
npm run build
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create the Database

```sql
CREATE DATABASE url_shortener;
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This will:
- Run all migrations
- Create a **SuperAdmin** account via raw SQL (`SuperAdminSeeder`)
- Create demo companies, users, and sample short URLs (`DemoSeeder`)

### 5. Start the Server

```bash
php artisan serve
```

Visit: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Demo Login Accounts

| Role         | Email                    | Password        | Company       |
|--------------|--------------------------|-----------------|---------------|
| SuperAdmin   | superadmin@example.com   | superadmin123   | —             |
| Admin        | admin@sembark.com        | password123     | Sembark Tech  |
| Member       | member@sembark.com       | password123     | Sembark Tech  |
| Sales        | sales@sembark.com        | password123     | Sembark Tech  |
| Manager      | manager@sembark.com      | password123     | Sembark Tech  |
| Admin        | admin@acmecorp.com       | password123     | Acme Corp     |
| Member       | member@acmecorp.com      | password123     | Acme Corp     |

---

## Running Tests

Tests use an **in-memory SQLite** database (configured in `phpunit.xml`), so no external DB setup is needed.

```bash
php artisan test
```

**68 tests, 156 assertions** — all passing.

### Key Test Coverage

| Test File                  | What it covers                                                        |
|---------------------------|-----------------------------------------------------------------------|
| `ShortUrlTest.php`        | Member can create short URLs; Admin/SuperAdmin cannot; role-scoped visibility; URLs not publicly resolvable |
| `DashboardTest.php`       | Role-based dashboard access; URL creation by Sales/Manager; hit counter; CSV download scoping; date filters |
| `InvitationTest.php`      | SuperAdmin/Admin invitation flows; accept & register; token reuse prevention; company creation |
| `Auth/*`                  | Login, logout, registration, password reset, email verification (Breeze defaults) |
| `ProfileTest.php`         | Profile update, account deletion                                      |

---

## Project Structure

```
app/
├── Enums/Role.php                    # SuperAdmin, Admin, Member, Sales, Manager
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php   # Role-based dashboard routing
│   │   ├── ShortUrlController.php    # Create, store, CSV download
│   │   ├── InvitationController.php  # Invite, accept, register, create company
│   │   └── RedirectController.php    # GET /r/{code} — auth-protected redirect
│   ├── Middleware/RoleMiddleware.php  # Role-based route protection
│   └── Requests/                     # Form request validation
├── Models/
│   ├── Company.php                   # Has many users
│   ├── User.php                      # Belongs to company, has role
│   ├── ShortUrl.php                  # Belongs to user, tracks hits
│   └── Invitation.php               # Token-based invitation
├── Policies/ShortUrlPolicy.php       # Authorization (create, view, viewAny)
└── Providers/AppServiceProvider.php  # Gate policy, pagination config

database/
├── seeders/
│   ├── SuperAdminSeeder.php          # Raw SQL seeder (assignment requirement)
│   ├── DemoSeeder.php                # Demo accounts & sample data
│   └── DatabaseSeeder.php
└── migrations/                       # Users, companies, short_urls, invitations

tests/Feature/
├── ShortUrlTest.php                  # 6 tests
├── DashboardTest.php                 # 18 tests
├── InvitationTest.php                # 18 tests
└── Auth/                             # Breeze auth tests
```

---

## AI Tools Used

- **GitHub Copilot** (VS Code) — Used for:
  - Code generation assistance for controllers, models, and views
  - Writing and expanding test cases
  - Debugging test failures and fixing authorization logic
  - UI/view scaffolding based on mockup reference
  - Generating database seeders and factory definitions

---

## License

This project was built as a take-home assignment for Sembark Tech.

2. Update `.env` with your MySQL credentials: