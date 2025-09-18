FROM php:8.2-cli

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
COPY . .

# Install PHP deps
RUN composer install --prefer-dist

# Start Lumen via PHP’s built-in server
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
