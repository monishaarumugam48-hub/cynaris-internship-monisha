#!/bin/sh
set -e

# Build the production caches using the container's real environment variables
runuser -u www-data -- php artisan config:cache
runuser -u www-data -- php artisan route:cache
runuser -u www-data -- php artisan view:cache

# Optional: run migrations on start (useful on hosts without SSH, like Render)
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    runuser -u www-data -- php artisan migrate --force
fi

exec "$@"