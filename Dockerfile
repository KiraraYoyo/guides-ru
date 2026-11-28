FROM node:22-bookworm-slim AS editor
WORKDIR /editor
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts

FROM composer:2.8 AS composer

FROM php:8.4-cli-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql
COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /site
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist
COPY . .
COPY --from=editor /editor/node_modules/easymde/dist/ /site/public/editor-vendor/
COPY php.ini /usr/local/etc/php/conf.d/guides.ini
CMD ["sh", "-c", "php database/setup.php && exec php -S 0.0.0.0:8080 -t public"]
