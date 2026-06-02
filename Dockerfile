FROM composer:2.7 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

FROM php:8.2-fpm

WORKDIR /var/www/html
RUN docker-php-ext-install pdo pdo_mysql

COPY . ./
COPY --from=vendor /app/vendor ./vendor

RUN chown -R www-data:www-data storage
