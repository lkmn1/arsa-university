# Use an official PHP runtime as a parent image
FROM php:7.4-apache

# Set the working directory to /var/www/html
WORKDIR /var/www/html

# Copy the application code into the container
COPY . /var/www/html/

# Install any dependencies you might need
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j $(nproc) gd \
    && docker-php-ext-install pdo_mysql

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install composer dependencies
RUN composer install

# Copy apache configuration file
COPY apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Enable site and disable default
RUN a2ensite 000-default.conf && a2dissite 000-default.conf

# Ensure the copied files are owned by root
USER root

# Expose port 80
EXPOSE 80