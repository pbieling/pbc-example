
FROM php:8.5-apache


# PHP-Erweiterungen und Cron installieren
RUN apt-get update \
    && apt-get install -y cron \
    && docker-php-ext-install pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*


# PHP-Konfiguration
COPY docker/php-timezone.ini /usr/local/etc/php/conf.d/99-timezone.ini


# Startskripte kopieren
COPY docker/entrypoint.sh /usr/local/bin/docker-custom-entrypoint
COPY docker/bootstrap.php /usr/local/bin/bootstrap.php

# Apache DocumentRoot
ENV APACHE_DOCUMENT_ROOT=/var/www/pbc-example/htdocs

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Apache konfigurieren
RUN a2enmod rewrite \
    && echo '<Directory /var/www/pbc-example/htdocs>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' >> /etc/apache2/apache2.conf

# Set up a cron job: execute tasks.php every minute
RUN echo '* * * * * root cd /var/www/pbc-example && /usr/bin/flock -n /tmp/pbc-tasks.lock /usr/local/bin/php /var/www/pbc-example/src/admin/system/tasks.php >> /var/log/tasks.log 2>&1' \
    > /etc/cron.d/pbc-tasks \
    && chmod 0644 /etc/cron.d/pbc-tasks \
    && crontab /etc/cron.d/pbc-tasks

RUN sed -i 's/\r$//' /usr/local/bin/docker-custom-entrypoint \
    && sed -i 's/\r$//' /usr/local/bin/bootstrap.php \
    && chmod +x /usr/local/bin/docker-custom-entrypoint \
    && chmod +x /usr/local/bin/bootstrap.php

WORKDIR /var/www/pbc-example

ENTRYPOINT ["docker-custom-entrypoint"]
