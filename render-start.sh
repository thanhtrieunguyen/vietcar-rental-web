#!/bin/sh
set -eu
mkdir -p /var/data
if [ ! -f /var/data/database.sqlite ]; then
    cp /var/www/html/database/demo.sqlite /var/data/database.sqlite
fi
chown -R www-data:www-data /var/data
exec apache2-foreground
