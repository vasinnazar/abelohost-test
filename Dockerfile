FROM composer:2 AS dependencies
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress

FROM node:22-alpine AS styles
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY resources/scss/ resources/scss/
RUN npm run build:css
CMD ["cp", "/app/public/assets/blog.css", "/output/blog.css"]

FROM php:8.4-apache AS runtime
RUN docker-php-ext-install pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install -d -o www-data -g www-data /var/cache/smarty
COPY docker/blog.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html

FROM runtime AS standalone
COPY --from=dependencies /app/vendor/ vendor/
COPY app/ app/
COPY bootstrap/ bootstrap/
COPY resources/ resources/
COPY routes/ routes/
COPY public/ public/
COPY --from=styles /app/public/assets/blog.css public/assets/blog.css
COPY database/ database/
