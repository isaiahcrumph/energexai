FROM php:8.2-cli

# System packages needed by Composer for installs
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
COPY . .

# Install PHP deps (non-interactive)
RUN composer install --prefer-dist --no-interaction

# Start Lumen
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
