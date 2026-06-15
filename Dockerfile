FROM php:8.2-fpm-alpine

# Instalar dependencias del sistema
RUN apk add --no-cache \
    nginx \
    supervisor \
    mysql-client \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    nano

# Instalar extensiones PHP
RUN docker-php-ext-install pdo_mysql mysqli zip

# Configurar PHP
COPY php.ini /usr/local/etc/php/php.ini

# Crear directorios necesarios
RUN mkdir -p /var/www/html /run/nginx /var/log/supervisor /var/lib/nginx/tmp

# Configurar permisos
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# Copiar configuración de nginx
COPY nginx/default.conf /etc/nginx/http.d/default.conf

# Configurar supervisor
RUN echo '[supervisord]' > /etc/supervisord.conf && \
    echo 'nodaemon=true' >> /etc/supervisord.conf && \
    echo 'user=root' >> /etc/supervisord.conf && \
    echo '' >> /etc/supervisord.conf && \
    echo '[program:php-fpm]' >> /etc/supervisord.conf && \
    echo 'command=php-fpm' >> /etc/supervisord.conf && \
    echo 'autostart=true' >> /etc/supervisord.conf && \
    echo 'autorestart=true' >> /etc/supervisord.conf && \
    echo '' >> /etc/supervisord.conf && \
    echo '[program:nginx]' >> /etc/supervisord.conf && \
    echo 'command=nginx -g "daemon off;"' >> /etc/supervisord.conf && \
    echo 'autostart=true' >> /etc/supervisord.conf && \
    echo 'autorestart=true' >> /etc/supervisord.conf

WORKDIR /var/www/html

EXPOSE 80

CMD ["supervisord", "-c", "/etc/supervisord.conf"]