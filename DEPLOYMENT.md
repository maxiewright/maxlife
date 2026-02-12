# MaxLife Application - Deployment Guide

## Overview

This guide provides step-by-step instructions for deploying the MaxLife application to production.

## Prerequisites

- PHP 8.4.17 or higher
- Composer 2.x
- Node.js 18+ and npm
- PostgreSQL 14+ (recommended) or MySQL 8+
- Redis (for queues and caching)
- Web server (Nginx or Apache)
- SSL certificate

## Environment Setup

### 1. Clone Repository

```bash
git clone <repository-url>
cd maxlife
```

### 2. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
npm ci
npm run build
```

### 3. Environment Configuration

Copy `.env.example` to `.env` and configure:

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Required Environment Variables

```env
APP_NAME="MaxLife"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database Configuration (PostgreSQL recommended)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=maxlife
DB_USERNAME=maxlife_user
DB_PASSWORD=secure_password

# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Queue Configuration
QUEUE_CONNECTION=redis

# Cache Configuration
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@maxlife.com
MAIL_FROM_NAME="${APP_NAME}"

# OpenAI Configuration
OPENAI_API_KEY=your_openai_api_key

# File Storage
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=maxlife-storage
AWS_USE_PATH_STYLE_ENDPOINT=false
```

### 5. Database Setup

```bash
# Create database
php artisan db:create

# Run migrations
php artisan migrate --force

# Seed initial data (optional)
php artisan db:seed --class=AchievementSeeder
php artisan db:seed --class=MotivationQuoteSeeder
```

### 6. Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### 7. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Web Server Configuration

### Nginx Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com;

    root /var/www/maxlife/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
}
```

### Apache Configuration

Ensure `.htaccess` is in the `public` directory and mod_rewrite is enabled.

## Queue Workers

Set up supervisor to run queue workers:

```ini
[program:maxlife-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/maxlife/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/maxlife/storage/logs/worker.log
stopwaitsecs=3600
```

## Scheduled Tasks

Add to crontab:

```bash
* * * * * cd /var/www/maxlife && php artisan schedule:run >> /dev/null 2>&1
```

## Monitoring & Logging

### Log Files

- Application logs: `storage/logs/laravel.log`
- Queue logs: `storage/logs/worker.log`

### Health Checks

Monitor the following endpoints:
- `/health` (if implemented)
- Database connectivity
- Redis connectivity
- Queue worker status

## Backup Strategy

### Database Backups

```bash
# Daily backup script
#!/bin/bash
pg_dump -U maxlife_user maxlife > /backups/maxlife_$(date +%Y%m%d).sql
```

### File Backups

If using S3, enable versioning. For local storage, sync to backup location:

```bash
rsync -av /var/www/maxlife/storage/app /backups/storage/
```

## Security Checklist

- [ ] APP_DEBUG=false
- [ ] Strong database passwords
- [ ] SSL certificate installed
- [ ] Security headers configured
- [ ] Rate limiting enabled
- [ ] File upload restrictions
- [ ] Environment variables secured
- [ ] Regular security updates

## Troubleshooting

### Common Issues

1. **500 Error**: Check logs in `storage/logs/laravel.log`
2. **Queue not processing**: Verify supervisor is running
3. **Cache issues**: Run `php artisan cache:clear`
4. **Permission errors**: Check storage and cache directory permissions

## Rollback Procedure

1. Restore database backup
2. Restore code from previous release
3. Clear caches: `php artisan cache:clear && php artisan config:clear`
4. Restart queue workers

## Post-Deployment

1. Verify all routes are accessible
2. Test critical user flows
3. Monitor error logs
4. Check queue processing
5. Verify scheduled tasks are running

