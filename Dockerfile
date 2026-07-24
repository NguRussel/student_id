FROM php:8.2-apache

# mysqli is required by every DB-facing PHP file in this app
# curl is needed for the HEALTHCHECK below
RUN apt-get update \
    && apt-get install -y --no-install-recommends curl \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite headers status

# Expose /server-status only to other containers on the app network (for
# apache-exporter / Prometheus), never to the public internet.
RUN { \
    echo '<Location "/server-status">'; \
    echo '    SetHandler server-status'; \
    echo '    Require ip 172.16.0.0/12'; \
    echo '    Require ip 127.0.0.1'; \
    echo '</Location>'; \
    } > /etc/apache2/conf-available/status.conf \
    && a2enconf status

# Apache should serve the app's PHP/HTML files directly from the repo root
COPY . /var/www/html/

# The upload photo feature (connect_info.php) needs a writable dir if
# photos are ever stored on disk instead of purely as base64/BLOB
RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s \
    CMD curl -f http://localhost/index.html || exit 1
