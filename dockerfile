# Usando a imagem oficial do PHP com Apache
FROM php:8.2-apache

# Instala dependências do sistema e extensões PHP necessárias (zip, intl, pdo_mysql)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    libicu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install intl pdo_mysql zip

# Habilita o mod_rewrite do Apache (importante para rotas de frameworks)
RUN a2enmod rewrite

# Instala o Composer globalmente
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho
WORKDIR /var/www/html

# Ajusta as permissões para o usuário do Apache
RUN chown -R www-data:www-data /var/www/html