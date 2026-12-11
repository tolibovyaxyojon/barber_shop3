FROM php:8.2-apache

# MySQL PDO kengaytmasini o'rnatish (SQLite PDO PHP da tayyor keladi)
RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html
COPY . /var/www/html/

EXPOSE 80
