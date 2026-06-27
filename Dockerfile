# 1. N-bniw 3la l'image officielle dyal PHP m3a Apache
FROM php:8.2-apache

# 2. N-installiw les outils w les extensions li kaytlebhom GLPI
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libldap2-dev libxml2-dev libcurl4-openssl-dev \
    libbz2-dev libicu-dev libzip-dev \
    unzip curl wget \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ \
    && docker-php-ext-install gd mysqli pdo pdo_mysql opcache bz2 intl zip xml curl ldap exif \
    && pecl install apcu \
    && docker-php-ext-enable apcu \
    && a2enmod rewrite


# 3. N-téléchargiw GLPI (La dernière version stable 10.0.x)
WORKDIR /var/www/html
RUN curl -L https://github.com/glpi-project/glpi/releases/download/10.0.14/glpi-10.0.14.tgz -o glpi.tgz \
    && tar -xzf glpi.tgz --strip-components=1 \
    && rm glpi.tgz

# 4. N-gaddou les permissions bach Apache yqder yqra w ykteb f l'dossier
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/

EXPOSE 80