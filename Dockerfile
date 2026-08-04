# ==========================================
# Stage 1: Build frontend assets (Vite)
# ==========================================
FROM node:20-alpine AS node_builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# ==========================================
# Stage 2: Install Composer dependencies
# ==========================================
FROM composer:2 AS composer_builder
WORKDIR /app
COPY composer*.json ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN composer dump-autoload --optimize

# ==========================================
# Stage 3: PHP-FPM Production image
# ==========================================
FROM php:8.4-fpm-alpine


# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    netcat-openbsd \
    bash \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Copy custom PHP configuration
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom-php.ini

WORKDIR /var/www/html

# Copy application files
COPY --chown=www-data:www-data . .

# Copy built dependencies and assets from previous stages
COPY --from=composer_builder --chown=www-data:www-data /app/vendor ./vendor
COPY --from=node_builder --chown=www-data:www-data /app/public/build ./public/build

# Set permissions for entrypoint
RUN chmod +x docker/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["docker/entrypoint.sh"]
CMD ["php-fpm"]
