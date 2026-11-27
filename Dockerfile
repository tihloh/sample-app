FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql
COPY docker/app.conf /etc/apache2/conf-available/sample-app.conf
RUN a2enconf sample-app
COPY src/ /var/www/html/
EXPOSE 80
