# syntax=docker/dockerfile:1

FROM php:8.4-apache AS app

ARG DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libzip-dev \
        libicu-dev \
        libonig-dev \
        libsqlite3-dev \
        unzip \
        git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        gd \
        zip \
        intl \
        bcmath \
        opcache \
    && a2enmod rewrite headers \
    && printf "\nServerName localhost\nServerTokens Prod\nServerSignature Off\nTraceEnable Off\n" >> /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-scripts \
    --optimize-autoloader

COPY . .

RUN composer dump-autoload --no-dev --optimize --no-scripts

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/99-lost-found.ini /usr/local/etc/php/conf.d/99-lost-found.ini
COPY docker/entrypoint.sh /usr/local/bin/lost-found-entrypoint

RUN chmod +x /usr/local/bin/lost-found-entrypoint \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

FROM node:25-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci

COPY resources ./resources
COPY public ./public
RUN mkdir -p storage/framework/views

COPY --from=app /var/www/html/vendor ./vendor

RUN npm run build

FROM app AS final

COPY --from=assets /app/public/build /var/www/html/public/build

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/lost-found-entrypoint"]
CMD ["apache2-foreground"]
