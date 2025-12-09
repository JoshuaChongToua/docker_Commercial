#!/bin/sh
set -e

# if vendor missing, install dependencies
if [ ! -d /var/www/html/vendor ]; then
  composer install --no-interaction --prefer-dist
fi

# run the CMD
exec "$@"
