FROM php:8.4-fpm

# System dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    curl \
 && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy only composer files first (cache layer uchun)
COPY composer.json composer.lock ./

# Copy project files
COPY . .

# Install PHP dependencies
RUN php -d memory_limit=-1 /usr/bin/composer install --no-dev --optimize-autoloader

# Generate app key if not exists
RUN php artisan key:generate || true

# Clear & cache configs, routes, views
RUN php artisan config:clear || true \
 && php artisan config:cache || true \
 && php artisan route:clear || true \
 && php artisan route:cache || true \
 && php artisan view:clear || true \
 && php artisan view:cache || true

# Set folder permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Start server
CMD ["php","artisan","serve","--host=0.0.0.0","--port=8000"]
