#!/bin/sh
set -e

# Wait for database if DB_HOST is set
if [ -n "$DB_HOST" ]; then
    echo "Waiting for database connection at $DB_HOST:${DB_PORT:-3306}..."
    until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: 3306), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0); } catch (Throwable \$e) { exit(1); }" 2>/dev/null; do
        echo "Database is unavailable - sleeping..."
        sleep 2
    done
    echo "Database is up and running!"
fi


# Ensure .env file exists
if [ ! -f .env ]; then
    touch .env
fi

# Ensure storage directories exist and have proper permissions

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chmod -R 775 storage bootstrap/cache || true
chown -R www-data:www-data storage bootstrap/cache || true

# Auto-generate APP_KEY if missing or placeholder
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:GENERATE_YOUR_KEY_HERE" ]; then
    echo "APP_KEY is empty, generating application key..."
    php artisan key:generate --force || true
fi

# Run Laravel optimizations

if [ "$APP_ENV" = "production" ]; then
    echo "Running production optimization..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# Storage link
php artisan storage:link --quiet || true

# Run database migrations if enabled
if [ "$RUN_MIGRATIONS" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force
fi

echo "Starting application process..."
exec "$@"
