#!/bin/sh

set -e

echo "📦 Installing PHP dependencies (Composer via Docker)..."
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    composer:latest \
    install --ignore-platform-reqs --no-interaction --prefer-dist --optimize-autoloader

echo "📦 Installing Node dependencies (Yarn via Docker)..."
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/app" \
    -w /app \
    node:22 \
    sh -c "corepack enable && yarn install"

echo "🧱 Running migrations..."
php artisan migrate:fresh --seed --force

echo "✅ Setup done"
touch storage/ready

echo "🚀 Starting PHP-FPM..."
exec php-fpm