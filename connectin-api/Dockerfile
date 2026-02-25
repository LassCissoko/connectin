FROM php:8.2-apache

#image de base

RUN apt-get update && apt-get install -y \
    git curl zip unzip libzip-dev \
    && docker-php-ext-install zip pdo pdo_mysql

    #installation des dépendances 

RUN a2enmod rewrite

#necessaire pour les routes laravel#

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

#copie composer depuis limage officielle dans le conteneur

WORKDIR /var/www/html

#défini l'espace de travail

COPY . .

#copie le code du projet local vers le conteneur

RUN cp .env.example .env

#crée le .env

RUN composer install --no-interaction --optimize-autoloader --ignore-platform-reqs

#installe les dependances

RUN php artisan key:generate

#genere une cle laravel chiffrée

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

#donne les droit decriture a apache

ENV APACHE_DOCUMENT_ROOT /var/www/html/public

#dossier public laravel

RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

#public

EXPOSE 80

#conteneur sur le port 80

CMD ["apache2-foreground"]

#lance apache au premier plan au demarrage de docker