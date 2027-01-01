
FROM php:8.5-fpm

# Match www-data to the host user
ARG UID=1000
ARG GID=1000

# Install PostgreSQL dependencies and PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev passwd \
    && docker-php-ext-install pdo_pgsql pgsql \
    && rm -rf /var/lib/apt/lists/* \
    && groupmod -o -g "$GID" www-data \
    && usermod -o -u "$UID" -g "$GID" www-data

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY php.ini /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html
