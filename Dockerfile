FROM php:8.4-cli-bookworm

WORKDIR /site
COPY . .
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
