FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql
COPY . /var/www/html/
RUN rm -f /var/www/html/Dockerfile /var/www/html/compose.yaml /var/www/html/*.pdf

EXPOSE 80