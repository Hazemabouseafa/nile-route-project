#!/bin/sh
set -eu

WP_ROOT="/var/www/html"
DATA_DIR="${NILE_DATA_DIR:-/var/www/site-data}"
SEED_DATA_DIR="/var/www/seed-data"
SEED_UPLOADS_DIR="/var/www/seed-uploads"
DEPLOY_DIR="/var/www/deploy"

mkdir -p "${DATA_DIR}" "${WP_ROOT}/wp-content/uploads" "${WP_ROOT}/wp-content/mu-plugins"

if [ ! -f "${DATA_DIR}/.htaccess" ]; then
  printf "DENY FROM ALL\n" > "${DATA_DIR}/.htaccess"
fi

if [ ! -f "${DATA_DIR}/index.php" ]; then
  printf "<?php // Silence is golden.\n" > "${DATA_DIR}/index.php"
fi

if [ ! -s "${DATA_DIR}/nile-route.sqlite" ] && [ -s "${SEED_DATA_DIR}/nile-route.sqlite" ]; then
  cp "${SEED_DATA_DIR}/nile-route.sqlite" "${DATA_DIR}/nile-route.sqlite"
fi

if [ -d "${SEED_UPLOADS_DIR}" ]; then
  (
    cd "${SEED_UPLOADS_DIR}"
    find . -type d -exec mkdir -p "${WP_ROOT}/wp-content/uploads/{}" \;
    find . -type f | while IFS= read -r rel; do
      if [ ! -e "${WP_ROOT}/wp-content/uploads/${rel}" ]; then
        cp -p "${rel}" "${WP_ROOT}/wp-content/uploads/${rel}"
      fi
    done
  )
fi

cp -f "${DEPLOY_DIR}/wp-config.container.php" "${WP_ROOT}/wp-config.php"
chmod 0640 "${WP_ROOT}/wp-config.php"

cp -f "${DEPLOY_DIR}/mu-nile-route-url.php" "${WP_ROOT}/wp-content/mu-plugins/nile-route-coolify-url.php"

chown -R www-data:www-data "${DATA_DIR}" "${WP_ROOT}/wp-content/uploads" "${WP_ROOT}/wp-content/mu-plugins" "${WP_ROOT}/wp-config.php"

su -s /bin/sh www-data -c "NILE_WP_ROOT='${WP_ROOT}' NILE_DATA_DIR='${DATA_DIR}' php '${DEPLOY_DIR}/bootstrap-wp.php'"

APP_PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${APP_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${APP_PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
