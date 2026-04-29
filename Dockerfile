FROM php:8.2-apache

# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set permissions for uploads
RUN mkdir -p /var/www/html/uploads && \
    chmod -R 777 /var/www/html/uploads

COPY . /var/www/html/

EXPOSE 80
