FROM php:8.4-cli-bookworm

RUN docker-php-ext-install pdo_mysql
WORKDIR /site
COPY . .
CMD ["sh", "-c", "php database/setup.php && exec php -S 0.0.0.0:8080 -t public"]
