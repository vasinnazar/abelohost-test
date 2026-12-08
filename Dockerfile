FROM composer:2 AS dependencies
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress

FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install -d -o www-data -g www-data /var/cache/smarty
COPY docker/blog.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
COPY --from=dependencies /app/vendor/ vendor/
COPY app/ app/
COPY bootstrap/ bootstrap/
COPY resources/ resources/
COPY routes/ routes/
COPY public/ public/
COPY bin/ bin/
