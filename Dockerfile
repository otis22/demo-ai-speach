FROM php:8.2-fpm-alpine

RUN apk add --no-cache oniguruma-dev \
    && docker-php-ext-install mysqli mbstring

WORKDIR /var/www/html
