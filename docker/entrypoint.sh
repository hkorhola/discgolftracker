#!/usr/bin/env bash
set -e

if [ ! -f /var/www/html/database/database.sqlite ]; then
  touch /var/www/html/database/database.sqlite
  chown www-data:www-data /var/www/html/database/database.sqlite
fi

if [ "${RUN_MIGRATIONS}" = "true" ]; then
  php /var/www/html/artisan migrate --force
fi

exec "$@"
