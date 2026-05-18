# Railway Deployment Guide

## Automatic Deployment (Recommended)

Railway will automatically:
1. Run `php artisan migrate --force` 
2. Run `php artisan db:seed --force`

These commands execute during the deployment release phase before the app starts.

### Configuration

The deployment is configured via:
- **Procfile** - Defines release and web commands
- **Dockerfile** - Container configuration with migrations in startup
- **.docker/apache.conf** - Apache configuration

## Manual Commands

If you need to run migrations/seeds manually on Railway:

```bash
# SSH into your Railway container
railway run bash

# Run migrations
php artisan migrate --force

# Run seeders  
php artisan db:seed --force

# Or use the provided script
bash seed.sh
```

## Environment Variables

Ensure these are set in Railway:
- `APP_KEY` ✓ (already in .env)
- `DB_CONNECTION=mysql`
- `DB_HOST` (Railway MySQL host)
- `DB_PORT` (Railway MySQL port)
- `DB_DATABASE` (Railway database name)
- `DB_USERNAME` (Railway database user)
- `DB_PASSWORD` (Railway database password)
- `APP_ENV=production`

## Fresh Deployment (Reset Database)

To run migrations fresh with seeders:
```bash
php artisan migrate:fresh --seed --force
```

**⚠️ Warning**: This deletes all data and rebuilds the schema.

## Specific Seeder

To run only specific seeders:
```bash
php artisan db:seed --class=PortfolioSeeder --force
php artisan db:seed --class=UserSeeder --force
```

## Check Seeder Files

Your seeders are located in `database/seeders/`:
- `DatabaseSeeder.php` - Main seeder
- `PortfolioSeeder.php` - Portfolio data
- `UserSeeder.php` - User data
