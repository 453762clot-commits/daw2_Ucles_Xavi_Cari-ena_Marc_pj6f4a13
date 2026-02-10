FROM php:8.2-apache

# Instal·lar extensions necessàries
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    libssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd mysqli

# Habilitar mòduls d'Apache
RUN a2enmod rewrite ssl

# Configurar Apache per servir carpeta app
ENV APACHE_DOCUMENT_ROOT /var/www/html/app
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copiar el codi de l'aplicació
COPY . /var/www/html/

# Composer (per DomPDF i PHPMailer si calgués)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --working-dir=/var/www/html/app --no-interaction

WORKDIR /var/www/html/app

# HTTPS self-signed cert for development
RUN openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/ssl/private/apache-selfsigned.key \
    -out /etc/ssl/certs/apache-selfsigned.crt \
    -subj "/C=ES/ST=Barcelona/L=Barcelona/O=EscolaElClot/OU=DAW/CN=localhost"

# Update default-ssl.conf
RUN sed -i 's!/etc/ssl/certs/ssl-cert-snakeoil.pem!/etc/ssl/certs/apache-selfsigned.crt!g' /etc/apache2/sites-available/default-ssl.conf \
 && sed -i 's!/etc/ssl/private/ssl-cert-snakeoil.key!/etc/ssl/private/apache-selfsigned.key!g' /etc/apache2/sites-available/default-ssl.conf \
 && a2ensite default-ssl

EXPOSE 80 443
