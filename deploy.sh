#!/bin/bash

# Railway Laravel Deployment Script
# This script runs migrations and seeders on Railway deployment

set -e

echo "Starting Laravel deployment on Railway..."

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Run seeders
echo "Running seeders..."
php artisan db:seed --force

# Cache configuration (optional but recommended)
echo "Caching configuration..."
php artisan config:cache

# Cache routes (optional but recommended)
echo "Caching routes..."
php artisan route:cache

echo "Deployment completed successfully!"
