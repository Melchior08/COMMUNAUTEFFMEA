FROM php:8.2-apache

# Activer mod_rewrite
RUN a2enmod rewrite

# Installer extensions PHP utiles
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copier tous les fichiers du site
COPY . /var/www/html/

# Permissions
RUN chown -R www-data:www-data /var/www/html

# Config Apache : autoriser .htaccess
RUN echo '<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/site.conf \
    && a2enconf site

EXPOSE 80
