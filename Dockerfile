FROM php:8.2-apache

# Instalar PDO para MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Copiar proyecto al contenedor
COPY . /var/www/html/

# Permitir .htaccess
RUN echo '<Directory "/var/www/html">' >> /etc/apache2/apache2.conf \
    && echo 'AllowOverride All' >> /etc/apache2/apache2.conf \
    && echo '</Directory>' >> /etc/apache2/apache2.conf

# Cambiar puerto de Apache a 10000
RUN sed -i 's/80/10000/' /etc/apache2/ports.conf \
    && sed -i 's/80/10000/' /etc/apache2/sites-enabled/000-default.conf

# Exponer el puerto
EXPOSE 10000

# Iniciar Apache
CMD ["apache2-foreground"]
