FROM php:8.3-apache

COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html \
    && rm -f /var/www/html/Dockerfile /var/www/html/compose.yaml /var/www/html/*.pdf

EXPOSE 80