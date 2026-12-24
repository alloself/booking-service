#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    key_file=/var/lib/booking/app.key

    if [ ! -s "$key_file" ]; then
        php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$key_file"
    fi

    APP_KEY="$(cat "$key_file")"
    export APP_KEY
fi

if [ "$PREPARE_DATABASE" = "true" ]; then
    php artisan migrate --force

    if [ "$DEMO_DATA" = "true" ]; then
        php artisan db:seed --force
    fi
fi

exec "$@"
