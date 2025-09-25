# Deployment Guidance for Laravel CMS

This guide will help you deploy your Laravel CMS application to a production environment.

---

## 1. Prerequisites
- **Server:** Linux (Ubuntu recommended), Nginx or Apache
- **PHP:** Version 8.1 or higher
- **Composer:** Dependency manager for PHP
- **Database:** MySQL/MariaDB
- **Node.js & npm:** For asset compilation (if using Vite, etc.)
- **Git:** For code deployment

---

## 2. Preparation
1. **Clone the repository:**
   ```bash
   git clone <your-repo-url>
   cd <project-directory>
   ```
2. **Install PHP dependencies:**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```
3. **Install Node dependencies and build assets:**
   ```bash
   npm install
   npm run build
   ```
4. **Copy and configure environment file:**
   ```bash
   cp .env.example .env
   # Edit .env to set DB credentials, APP_KEY, etc.
   ```
5. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

---

## 3. Database Setup
1. **Create the database** (MySQL/MariaDB):
   ```sql
   CREATE DATABASE <your_db_name>;
   ```
2. **Run migrations and seeders:**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

---

## 4. File Permissions
- Ensure the following directories are writable by the web server:
  ```bash
  sudo chown -R www-data:www-data storage bootstrap/cache
  sudo chmod -R 775 storage bootstrap/cache
  ```

---

## 5. Web Server Configuration
- **Nginx Example:**
  ```nginx
  server {
      listen 80;
      server_name your-domain.com;
      root /path/to/your/project/public;

      index index.php index.html;

      location / {
          try_files $uri $uri/ /index.php?$query_string;
      }

      location ~ \.php$ {
          include snippets/fastcgi-php.conf;
          fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
      }

      location ~ /\.ht {
          deny all;
      }
  }
  ```
- **Apache:** Enable mod_rewrite and set DocumentRoot to `public/`.

---

## 6. Environment Hardening
- Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- Use strong database and app keys.
- Set up HTTPS (SSL/TLS).
- Regularly back up your database and `.env` file.

---

## 7. Queue & Scheduler (Optional)
- For background jobs:
  ```bash
  php artisan queue:work --daemon --timeout=60
  ```
- For scheduled tasks, add to your crontab:
  ```bash
  * * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
  ```

---

## 8. Troubleshooting
- Check logs in `storage/logs/` for errors.
- Ensure all required PHP extensions are installed (pdo, mbstring, openssl, etc.).
- Clear caches if needed:
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```

---

## 9. Post-Deployment
- Test all major features (login, dashboard, uploads, analytics, etc.).
- Monitor server resources and logs.
- Set up monitoring and alerts for uptime and errors.

---

*For more details, see the official Laravel deployment docs: https://laravel.com/docs/deployment*
