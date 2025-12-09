FROM php:8.4-cli

# Installer les dépendances système et extensions PHP
RUN apt-get update && apt-get install -y git unzip libzip-dev zip \
    && docker-php-ext-install pdo pdo_mysql zip \
    && docker-php-ext-install pdo pdo_mysql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# Composer (copié depuis l'image officielle composer)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copier les fichiers composer pour cache layer
COPY composer.json composer.lock ./

# Copier le reste du code
COPY . .

# Entrypoint
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000
ENTRYPOINT ["entrypoint.sh"]
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
