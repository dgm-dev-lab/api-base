# Usa a imagem oficial do PHP 8.3 com PHP-FPM
FROM php:8.3-fpm

# Instala as extensões PHP necessárias, incluindo pdo_mysql
RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    git \
    libicu-dev \
    && docker-php-ext-install pdo pdo_mysql opcache intl

# Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho
WORKDIR /var/www/html

# Permissões (ajuste conforme necessário)
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
CMD ["php-fpm"]