FROM php:8.2-apache AS builder

WORKDIR /app

# Install system dependencies
RUN apt-get update && apt-get install -y \
    curl \
    git \
    unzip \
    libmysqlclient-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring xml zip

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy composer files
COPY composer.json composer.lock ./

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Copy app code
COPY . .

# ===== Runtime Stage =====
FROM php:8.2-apache

WORKDIR /app

# Install PHP extensions
RUN apt-get update && apt-get install -y \
    libmysqlclient-dev \
    && rm -rf /var/lib/apt/lists*

RUN docker-php-ext-install pdo_mysql mbstring xml zip

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy built app from builder
COPY --from=builder /app .

# Copy startup script
COPY start.sh /start.sh
RUN chmod +x /start.sh

# Set permissions
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

# Configure Apache
COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN a2dissite 000-default.conf.default 2>/dev/null || true && \
    a2ensite 000-default.conf

# Expose port
EXPOSE 8080

# Set PORT environment variable
ENV PORT=8080

# Run startup script
CMD ["/start.sh"]
