FROM php:8.6.1-cli-alpine

RUN apk add --no-cache git unzip oniguruma libzip \
    && apk add --no-cache --virtual .build-deps oniguruma-dev libzip-dev zlib-dev \
    && docker-php-ext-install -j"$(nproc)" mbstring exif zip \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www
