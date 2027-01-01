#!/bin/sh
set -eu
mkdir -p /var/data
php /var/www/html/decrypt-demo.php
if [ ! -f /var/data/database.sqlite ]; then
    cp /var/www/html/database/demo.sqlite /var/data/database.sqlite
fi
chown -R www-data:www-data /var/data
php /var/www/html/artisan schedule:work &
exec apache2-foreground
