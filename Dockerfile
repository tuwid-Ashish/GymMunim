# Works on ARM64 (Oracle Ampere) and x86.
FROM dunglas/frankenphp:1-php8.4 AS base
RUN install-php-extensions bcmath exif gd intl opcache pcntl pdo_mysql pdo_sqlite zip

FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader \
    && php artisan livewire:publish --assets

FROM node:22-slim AS assets
WORKDIR /app
COPY --from=vendor /app .
RUN npm ci --no-audit --no-fund && npm run build

FROM base
WORKDIR /app
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'memory_limit=512M\nupload_max_filesize=10M\npost_max_size=12M\n' > "$PHP_INI_DIR/conf.d/app.ini"
COPY --from=vendor /app .
COPY --from=assets /app/public/build public/build
RUN php artisan storage:link && chmod +x deploy/entrypoint.sh
ENV SERVER_NAME=:8080
EXPOSE 8080
ENTRYPOINT ["/app/deploy/entrypoint.sh"]
CMD ["web"]
