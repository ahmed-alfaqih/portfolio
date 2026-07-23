# Deployment Guide - Production Optimization & Hosting

Guide for deploying Ahmed's portfolio application to production servers (Nginx / Apache / Forge / VPS / Docker).

## 1. Production `.env` Optimizations

Ensure the following flags are set in production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ahmedalfaqih.dev

DB_CONNECTION=mysql
SESSION_DRIVER=database
CACHE_STORE=file
QUEUE_CONNECTION=database
```

---

## 2. Optimization Commands

Run the following caching commands during your deployment deployment pipeline:

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan storage:link
```

---

## 3. Nginx Virtual Host Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name ahmedalfaqih.dev www.ahmedalfaqih.dev;
    root /var/www/ahmed-portfolio/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 4. Supervisor Queue Worker Config

To run background notifications and audit logging asynchronously:

```ini
[program:portfolio-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ahmed-portfolio/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/ahmed-portfolio/storage/logs/worker.log
```
