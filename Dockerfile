FROM php:8.3-apache

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        curl \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libzip-dev \
        libicu-dev \
        libsqlite3-dev \
        libonig-dev \
        libxml2-dev; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" gd mysqli pdo_mysql zip intl opcache exif; \
    if ! php -m | grep -qi '^pdo_sqlite$'; then \
        docker-php-ext-install -j"$(nproc)" pdo_sqlite sqlite3; \
    fi; \
    a2enmod rewrite headers expires; \
    rm -rf /var/lib/apt/lists/*

RUN printf "upload_max_filesize=64M\npost_max_size=64M\nmemory_limit=256M\nmax_execution_time=120\nopcache.enable=1\nopcache.validate_timestamps=1\n" \
    > /usr/local/etc/php/conf.d/nile-route.ini

COPY deploy/apache-nile-route.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY site/ /var/www/html/
COPY nile-route/ /var/www/html/wp-content/themes/nile-route/
COPY work/site-data/ /var/www/seed-data/
COPY site/wp-content/uploads/ /var/www/seed-uploads/
COPY deploy/ /var/www/deploy/

RUN mkdir -p /var/www/site-data /var/www/html/wp-content/uploads /var/www/html/wp-content/mu-plugins \
    && cp /var/www/deploy/wp-config.container.php /var/www/html/wp-config.php \
    && cp /var/www/deploy/mu-nile-route-url.php /var/www/html/wp-content/mu-plugins/nile-route-coolify-url.php \
    && sed -i 's/\r$//' /var/www/deploy/wp-entrypoint.sh \
    && chmod +x /var/www/deploy/wp-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html /var/www/site-data /var/www/seed-data /var/www/seed-uploads

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD sh -c 'curl -fsS -H "Host: localhost" "http://127.0.0.1:${PORT:-80}/" >/dev/null || exit 1'

ENTRYPOINT ["/var/www/deploy/wp-entrypoint.sh"]
