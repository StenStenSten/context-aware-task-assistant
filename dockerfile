FROM php:8.2-fpm

# ----------------------------
# Install system dependencies
# ----------------------------
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpq-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    gnupg2 \
    && docker-php-ext-install pdo pdo_pgsql mbstring zip bcmath gd opcache

# ----------------------------
# Install Redis extension
# ----------------------------
RUN pecl install redis \
    && docker-php-ext-enable redis

# ----------------------------
# Enable Opcache configuration
# ----------------------------
RUN docker-php-ext-enable opcache \
    && echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=128" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=8" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=10000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini

# ----------------------------
# Install Composer
# ----------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ----------------------------
# Install Node.js (LTS) and npm
# ----------------------------
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && node -v \
    && npm -v

# ----------------------------
# Set working directory
# ----------------------------
WORKDIR /var/www/html

# ----------------------------
# Copy project files
# ----------------------------
COPY . .

# ----------------------------
# Set permissions for Laravel
# ----------------------------
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# ----------------------------
# Expose ports & start PHP-FPM
# ----------------------------
EXPOSE 9000 5173 8000
CMD ["php-fpm"]

# Disable opcache (optional override)
RUN echo "opcache.enable=0" > /usr/local/etc/php/conf.d/disable-opcache.ini
