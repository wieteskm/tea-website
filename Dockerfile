FROM php:8.2-apache

# Instalacja rozszerzeń PHP
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Włącz mod_rewrite (często potrzebny)
RUN a2enmod rewrite
