#!/bin/bash
set -e

# Get the PORT from environment variable (Railway sets this)
PORT=${PORT:-8080}

# Configure Apache to listen on the correct port
sed -i "s/Listen 80/Listen $PORT/" /etc/apache2/ports.conf

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

# Run seeders
echo "Running database seeders..."
php artisan db:seed --force

# Cache config for performance
echo "Caching configuration..."
php artisan config:cache

echo "Starting Apache on port $PORT..."

# Start Apache in foreground
apache2-foreground
