# Use PHP with FPM for backend
FROM php:8.3-fpm

# Install extensions needed for MySQL and others
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy project files
COPY src /var/www/html

# Set working directory
WORKDIR /var/www/html

# Fix permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
