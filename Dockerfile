
# 1. Use the official PHP 8.2 image with Apache
FROM php:8.2-apache 

# 2. Set the working directory inside the container
WORKDIR /var/www/html

# 3. Install PHP extensions required for MySQL connectivity
RUN docker-php-ext-install mysqli pdo_mysql

# 4. Enable Apache URL rewriting module
RUN a2enmod rewrite

# 5. Copy the CodeIgniter application into the container
COPY . /var/www/html/

# 6. Set ownership of writable CodeIgniter directories
RUN chown -R www-data:www-data \
    /var/www/html/application/cache \
    /var/www/html/application/logs

# 7. Document the port used by Apache
EXPOSE 80

# 8. Start Apache in the foreground
CMD ["apache2-foreground"]
