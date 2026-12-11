FROM php:8.2-apache

# MySQL PDO kengaytmasini o'rnatish
RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html
