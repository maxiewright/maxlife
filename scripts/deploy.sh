#!/bin/bash

# MaxLife Deployment Script
# Run this script to deploy the application

set -e

echo "Starting deployment..."

# Pull latest code
git pull origin main

# Install/update dependencies
composer install --optimize-autoloader --no-dev
npm ci
npm run build

# Run migrations
php artisan migrate --force

# Clear and cache configuration
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart queue workers
supervisorctl restart maxlife-worker:*

# Clear application cache
php artisan cache:clear

echo "Deployment completed successfully!"

