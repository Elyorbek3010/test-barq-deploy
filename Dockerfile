# Base image
FROM php:8.4-fpm

# System dependencies
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
    git unzip libpng-dev libonig-dev libxml2-dev zip curl \
 && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

# Set working directory
WORKDIR /var/www

# Copy composer files first for caching
COPY composer.json composer.lock ./

# Install PHP dependencies
RUN php -d memory_limit=-1 /usr/bin/composer install --no-dev --optimize-autoloader

# Copy the rest of the project
COPY . .

# Set folder permissions
RUN chmod -R 777 storage bootstrap/cache

# Expose port (Render uses $PORT)
EXPOSE 8000

# Start PHP built-in server
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8000} -t public"]
