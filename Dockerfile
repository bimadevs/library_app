# syntax=docker/dockerfile:1

FROM dunglas/frankenphp:1-php8.4-alpine AS php-runtime
WORKDIR /app
RUN install-php-extensions pdo_mysql gd zip intl bcmath opcache

FROM php-runtime AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY app app
COPY database database
RUN COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload \
    --no-dev --no-scripts --optimize --no-interaction

FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY resources resources
COPY --from=dependencies /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views vendor/laravel/framework/src/Illuminate/Pagination/resources/views
COPY tailwind.config.js postcss.config.js vite.config.js ./
RUN npm run build

FROM php-runtime AS production
LABEL org.opencontainers.image.source="https://github.com/bimadevs/library_app"
COPY --from=dependencies /app/vendor vendor
COPY app app
COPY bootstrap bootstrap
COPY config config
COPY database database
COPY public public
COPY resources/views resources/views
COPY routes routes
COPY artisan composer.json ./
COPY --from=frontend /app/public/build public/build
COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY docker/php/php.ini /usr/local/etc/php/conf.d/production.ini
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/library-entrypoint
RUN addgroup -S library && adduser -S -G library library \
    && mkdir -p storage/app/public storage/app/private storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && ln -s /app/storage/app/public public/storage \
    && chown -R library:library storage bootstrap/cache /data /config

USER library
EXPOSE 8080
ENTRYPOINT ["library-entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
