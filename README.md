# Laravel CMS

## Overview

This project is a modular Content Management System (CMS) built with Laravel. It allows users to manage website pages, customize sections, track visitors, view analytics, manage logos, and maintain version history—all through a user-friendly dashboard.

**Key Features:**
- User authentication and registration
- Page and section management
- Customizable color palettes and images
- Logo upload and preview
- Visitor analytics with charts and CSV export
- Version history with change logs
- Responsive UI with Bootstrap and DataTables

---

## Setup Instructions

### 1. Clone the Repository
```bash
git clone <your-repo-url>
cd <project-directory>
```

### 2. Install Dependencies
- **PHP dependencies:**
  ```bash
  composer install
  ```
- **Node.js dependencies:**
  ```bash
  npm install
  npm run build
  ```

### 3. Configure Environment
- Copy the example environment file and update settings:
  ```bash
  cp .env.example .env
  # Edit .env to set DB credentials, APP_KEY, etc.
  ```
- Generate the application key:
  ```bash
  php artisan key:generate
  ```

### 4. Database Setup
- Create a database (MySQL/MariaDB recommended).
- Run migrations and seeders:
  ```bash
  php artisan migrate --seed
  ```

### 5. File Permissions
- Ensure `storage` and `bootstrap/cache` are writable:
  ```bash
  sudo chown -R www-data:www-data storage bootstrap/cache
  sudo chmod -R 775 storage bootstrap/cache
  ```

### 6. Start the Application
- For local development:
  ```bash
  php artisan serve
  ```
- Visit `http://localhost:8000` in your browser.
- For visitor to view users/client site use `http://127.0.0.1:8000/user-organization-url`
- Th user url is created when the user registration is successful. 

---

## Documentation
- See `ARCHITECTURE.md` for system architecture.
- See `DATABASE_SCHEMA.md` for database design.
- See `DEPLOYMENT.md` for deployment steps.
- See `USER_GUIDE.md` for end user instructions.

---

*For more details, visit the official Laravel documentation: https://laravel.com/docs*
