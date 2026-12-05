# syntax=docker/dockerfile:1

FROM php:8.4-apache@sha256:95c1a1dfaaffef4bcfee563838c50620457a3c00196c4bf5ddb66934d707fea2 AS app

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
        curl \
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
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && printf "\nServerName localhost\nServerTokens Prod\nServerSignature Off\nTraceEnable Off\n" >> /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2@sha256:5b2137f112f939a92788ceb5e55f54859d9dbf467a44037cf7760bdda949f365 /usr/bin/composer /usr/bin/composer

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
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs storage/app/private bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache public /var/log/apache2 /var/run/apache2 /var/lock/apache2

FROM node:22-alpine@sha256:4e5e4d771c83a7427bf92fa7706b43a3bb0e0374ff2583319a4af2e46e05e694 AS assets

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

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD sh -c 'curl -fsS -H "Host: ${HEALTHCHECK_HOST:-localhost}" http://127.0.0.1:8080/up || exit 1'

USER www-data

ENTRYPOINT ["/usr/local/bin/lost-found-entrypoint"]
CMD ["apache2-foreground"]
