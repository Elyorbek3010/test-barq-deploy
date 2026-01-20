FROM php:8.4-fpm

# System deps + PostgreSQL
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    curl \
    libpq-dev \
 && docker-php-ext-install pdo_mysql pdo_pgsql pgsql mbstring exif pcntl bcmath gd

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Composer files for caching
COPY composer.json composer.lock ./

# App files
COPY . .

# Install dependencies
RUN php -d memory_limit=-1 /usr/bin/composer install --no-dev --optimize-autoloader

# Generate key (optional)
RUN php artisan key:generate || true

EXPOSE 8000

CMD ["php","artisan","serve","--host=0.0.0.0","--port=8000"]
