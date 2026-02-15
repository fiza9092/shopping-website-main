FROM php:8.2-apache

WORKDIR /var/www/html

# Enable PHP extensions needed by the project.
RUN docker-php-ext-install pdo pdo_mysql

# Ensure Apache runs with a single MPM (prefork) to avoid startup conflicts.
RUN a2dismod mpm_event mpm_worker || true \
    && a2enmod mpm_prefork

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

COPY . /var/www/html

# Apache serves /var/www/html by default on port 80.
EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
