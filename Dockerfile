FROM php:8.2-apache

# Habilitar extensión PDO MySQL para conectar con MariaDB/MySQL
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite

# Copiar aplicación PHP al DocumentRoot de Apache
COPY . /var/www/html/

EXPOSE 80
