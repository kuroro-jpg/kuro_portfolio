FROM heroku/heroku:22-build.linux as builder

WORKDIR /app

# Copy composer files
COPY composer.json composer.lock ./

# Install PHP and extensions
RUN apt-get update && apt-get install -y \
    curl \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Copy app code
COPY . .

# Generate key if needed
RUN php artisan key:generate || true

# ===== Runtime Stage =====
FROM heroku/heroku:22-runtime.linux

WORKDIR /app

# Install Apache and PHP
RUN apt-get update && apt-get install -y \
    apache2 \
    libapache2-mod-php8.2 \
    php8.2 \
    php8.2-mysql \
    php8.2-mbstring \
    php8.2-xml \
    php8.2-zip \
    && rm -rf /var/lib/apt/lists/*

# Copy built app from builder
COPY --from=builder /app .

# Copy composer dependencies
COPY --from=builder /app/vendor ./vendor

# Set permissions
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

# Configure Apache
RUN a2enmod rewrite
COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Expose port
EXPOSE 8080

# Run migrations and seeders, then start Apache
CMD php artisan migrate --force && \
    php artisan db:seed --force && \
    apache2-foreground
