FROM php:8.3-fpm

# 1. Instalamos solo lo estrictamente necesario a nivel de sistema operativo
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    libicu-dev \
    libzip-dev \
    libonig-dev \
    poppler-utils \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libgmp-dev \
    && rm -rf /var/lib/apt/lists/*

# 2. Configuración e instalación de extensiones de PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install \
    intl \
    pdo \
    pdo_mysql \
    zip \
    opcache \
    gd \
    bcmath \
    gmp

# 3. Instalación directa de Redis (sin dependencias virtuales temporales)
RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer


RUN mkdir -p /tmp/composer/cache \
    && chown -R www-data:www-data /tmp/composer

WORKDIR /var/www

EXPOSE 9000