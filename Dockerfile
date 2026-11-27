FROM php:8.4-fpm
RUN docker-php-ext-install pdo_mysql
WORKDIR /var/www/html
COPY src/ /var/www/html/
EXPOSE 9000
