#!/bin/bash

# Quick migration and seeding for Railway
php artisan migrate --force && php artisan db:seed --force
