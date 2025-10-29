FROM php:8.3-fpm

# System dependencies & PostgreSQL dev library
RUN apt-get update && apt-get install -y \
    libpq-dev git unzip \
    && docker-php-ext-install pdo_pgsql \
    && docker-php-ext-enable pdo_pgsql

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Composer dependencies
RUN composer install --no-interaction --optimize-autoloader

CMD ["php-fpm"]
