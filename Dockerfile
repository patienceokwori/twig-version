FROM php:8.2-apache

# Install system dependencies and enable PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mbstring

# Copy app files into container
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
