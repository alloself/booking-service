FROM php:8.5.13-fpm-alpine AS php-base
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS libpq-dev \
    && docker-php-ext-install -j2 pdo_pgsql pdo_mysql pcntl \
    && apk del .build-deps
WORKDIR /app

FROM composer:2.11.2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --no-progress --ignore-platform-reqs
COPY app app
COPY database database
RUN composer dump-autoload --no-dev --no-scripts --optimize --ignore-platform-reqs

FROM composer:2.11.2 AS vendor-dev
WORKDIR /app
ENV COMPOSER_HTTP_STALL_TIMEOUT=120
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-interaction --no-progress --ignore-platform-reqs

FROM node:26-alpine AS frontend-base
WORKDIR /app
ENV CI=true
RUN npm install --global pnpm@12.21.0
COPY package.json pnpm-lock.yaml ./
RUN pnpm install --frozen-lockfile

FROM frontend-base AS frontend
COPY vite.config.ts tsconfig.json ./
COPY resources resources
RUN pnpm run build

FROM frontend-base AS frontend-test
COPY . .
CMD ["sh", "-c", "pnpm run format:check && pnpm run lint && pnpm run type-check && pnpm run test:unit"]

FROM mcr.microsoft.com/playwright:v1.64.1-noble AS e2e
WORKDIR /app
ENV CI=true
RUN npm install --global pnpm@12.21.0
COPY package.json pnpm-lock.yaml ./
RUN pnpm install --frozen-lockfile
COPY playwright.config.ts tsconfig.json ./
COPY e2e e2e
CMD ["pnpm", "run", "test:e2e"]

FROM php-base AS app
COPY . .
COPY --from=vendor /app/vendor vendor
COPY --from=frontend /app/public/build public/build
COPY docker/entrypoint.sh /usr/local/bin/booking-entrypoint
RUN chmod +x /usr/local/bin/booking-entrypoint \
    && php artisan package:discover \
    && mkdir -p /var/lib/booking \
    && chown -R www-data:www-data storage bootstrap/cache /var/lib/booking
USER www-data
ENTRYPOINT ["booking-entrypoint"]
CMD ["php-fpm"]

FROM caddy:2.11.9-alpine AS web
COPY docker/caddy/Caddyfile /etc/caddy/Caddyfile
COPY public /app/public
COPY --from=frontend /app/public/build /app/public/build

FROM php:8.5.13-cli-alpine AS crm
WORKDIR /crm
COPY crm .
USER www-data
CMD ["php", "-S", "0.0.0.0:8001", "index.php"]

FROM app AS release-files
USER root
RUN mkdir /release \
    && cp -r app artisan bootstrap config database lang public resources routes storage vendor composer.json /release/ \
    && cp -r crm /release/public/crm

FROM scratch AS release
COPY --from=release-files /release /

FROM php-base AS test
COPY . .
COPY --from=vendor-dev /app/vendor vendor
RUN php artisan package:discover
CMD ["sh", "-c", "vendor/bin/pint --test && vendor/bin/deptrac analyse --no-progress && vendor/bin/pest"]
