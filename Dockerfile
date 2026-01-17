FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git unzip libpng-dev libonig-dev libxml2-dev zip curl \
 && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY composer.json composer.lock ./
RUN php -d memory_limit=-1 /usr/bin/composer install --no-dev --optimize-autoloader

COPY . .

# Set permissions
RUN chmod -R 777 storage bootstrap/cache

EXPOSE 8000

# Start server (use PORT env variable)
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8000} -t public"]
