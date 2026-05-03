FROM php:8.3-cli

# Инсталиране на нужните системни пакети
RUN apt-get update -y && apt-get install -y \
    libicu-dev \
    libmariadb-dev \
    unzip zip \
    git \
    && docker-php-ext-install pdo_mysql

# Инсталиране на Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Задаване на работна директория
WORKDIR /var/www/html