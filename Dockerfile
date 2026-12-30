FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql \
    && sed -i 's!/var/www/html!/var/www/html/public!' /etc/apache2/sites-available/000-default.conf \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/server-name.conf \
    && a2enconf server-name

WORKDIR /var/www/html
COPY src/ src/
COPY public/ public/
