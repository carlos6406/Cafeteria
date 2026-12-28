
# Etapa 1: Compilar CSS con Node
FROM node:20-alpine AS assets

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build:css

# Etapa 2: PHP con Apache
FROM php:8.3-apache

# Instalar dependencias SQLite y extensión PHP
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Configurar directorio público
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

RUN sed -ri '/<Directory \/var\/www\/html\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' \
    /etc/apache2/apache2.conf

COPY . /var/www/html/

COPY --from=assets /app/public/assets/css/app.css \
    /var/www/html/public/assets/css/app.css

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
