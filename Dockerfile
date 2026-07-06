
# Base image PHP aur Apache web server ke sath
FROM php:8.0-apache

# Database connect karne ke liye MySQLi extension install karo
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Hamari website ki saari files ko Docker container mein copy karo
COPY . /var/www/html/

# Port 80 ko open karo
EXPOSE 80