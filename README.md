# ASAP: Laravel + NativePHP Mobile App

ASAP is a Laravel web application integrated with [NativePHP](https://nativephp.com/) to build cross-platform Android and iOS apps using your PHP backend. This project enables you to develop, test, and deploy both web and mobile applications from a single codebase.

---

## Features
- Full-featured Laravel backend (routing, Eloquent ORM, migrations, queues, etc.)
- NativePHP integration for building Android and iOS apps
- Unified codebase for web and mobile
- Modern frontend tooling (Vite, Blade, etc.)

---

## Prerequisites

### General
- PHP >= 8.2
- Composer
- Node.js & npm (for frontend assets)
- SQLite (default, or configure another DB)

### NativePHP Mobile Builds
- **Android:**
  - Java JDK 17
  - Android Studio (or command-line tools)
  - Gradle
- **iOS:**
  - macOS with Xcode
  - Apple Developer account (for App Store deployment)

---

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/kobalt-digital/ASAP.git
cd ASAP
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node.js Dependencies
```bash
npm install
```

### 4. Configure Environment
Copy the example environment file and set your variables:
```bash
cp .env.example .env
```
Edit `.env` for your database, mail, and NativePHP settings.

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Create SQLite Database File (if using SQLite)
```bash
touch $PWD/database/database.sqlite
```

### 7. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### 8. Build Frontend Assets
```bash
npm run build
```

---

## Running the Application

### Web (Laravel)
```bash
php artisan serve
```
Visit [http://localhost:8000](http://localhost:8000)

### NativePHP (Desktop & Mobile)
```bash
php artisan native:run
```
This command will launch the NativePHP app for supported platforms.

---

## Development Workflow
- **Migrations:** `php artisan migrate`
- **Testing:** `./vendor/bin/pest` or `php artisan test`
- **Frontend:** `npm run dev` (hot reload)
- **NativePHP:** See [NativePHP docs](https://nativephp.com/docs) for advanced mobile features.

---

## Support & Resources
- [Laravel Documentation](https://laravel.com/docs)
- [NativePHP Documentation](https://nativephp.com/docs)

For issues, open a GitHub issue or contact the maintainers.
