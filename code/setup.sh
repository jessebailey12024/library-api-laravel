#!/bin/bash
# One-command setup:  cd code && bash setup.sh
# Adapted from Module 3's run1-5-docker.sh. Safe to run again.
set -e

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SOURCE_DIR="$SCRIPT_DIR/api-src"     # the files I write
TARGET_DIR="$SCRIPT_DIR/laravel"     # the Laravel project this script creates
cd "$SCRIPT_DIR"

step() { echo; echo "==> $*"; }

# Run a command in a throw-away php container (working dir = the Laravel project)
php_run() { docker compose run --rm --no-deps -T -e COMPOSER_ALLOW_SUPERUSER=1 -e COMPOSER_MEMORY_LIMIT=-1 php "$@"; }

# Files made inside containers belong to root. Give them to the current user so they
# can be edited and deleted, and let PHP-FPM (www-data) write to storage/ and bootstrap/cache/.
fix_perms() {
    docker compose run --rm --no-deps -T php sh -c \
        "chown -R $(id -u):$(id -g) /var/www/html && chmod -R a+rwX storage bootstrap/cache"
}

step "1/8 Checking Docker"
command -v docker >/dev/null 2>&1 || { echo "ERROR: Docker is not installed (install Docker Desktop)."; exit 1; }
docker compose version >/dev/null 2>&1 || { echo "ERROR: 'docker compose' is not available."; exit 1; }
docker info >/dev/null 2>&1 || { echo "ERROR: the Docker daemon is not running. Start Docker Desktop."; exit 1; }
[ -d "$SOURCE_DIR" ] || { echo "ERROR: api-src/ not found. Run this script from the code/ folder."; exit 1; }

step "2/8 Creating .env for Docker Compose from env.example"
cp env.example .env
set -a; . ./.env; set +a

step "3/8 Building images and creating the Laravel project"
docker compose config --quiet
docker compose build
if [ ! -f "$TARGET_DIR/artisan" ]; then
    docker compose run --rm --no-deps -T -e COMPOSER_ALLOW_SUPERUSER=1 -e COMPOSER_MEMORY_LIMIT=-1 \
        -v "$SCRIPT_DIR:/work" -w /work php \
        composer create-project laravel/laravel laravel "^13.0" --no-scripts
fi
fix_perms

step "4/8 Writing laravel/.env, installing dependencies, key and Sanctum"
# Keep the app key if there already is one
EXISTING_KEY=""
if [ -f "$TARGET_DIR/.env" ]; then
    EXISTING_KEY=$(grep '^APP_KEY=base64:' "$TARGET_DIR/.env" | head -1 | cut -d= -f2- || true)
fi
# DB_* values come from the MYSQL_* values above, so the two files always match.
# DB_HOST=mysql is the Compose service name (127.0.0.1 would be the php container itself).
cat > "$TARGET_DIR/.env" <<ENVFILE
APP_NAME=LibraryAPI
APP_ENV=local
APP_KEY=${EXISTING_KEY}
APP_DEBUG=false
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=${MYSQL_DATABASE}
DB_USERNAME=${MYSQL_USER}
DB_PASSWORD=${MYSQL_PASSWORD}

SESSION_DRIVER=file
SESSION_LIFETIME=120
CACHE_STORE=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=local
BROADCAST_CONNECTION=log
MAIL_MAILER=log
BCRYPT_ROUNDS=12
ENVFILE

php_run composer install --no-interaction --no-scripts
php_run php artisan package:discover
if ! grep -q '^APP_KEY=base64:' "$TARGET_DIR/.env"; then
    php_run php artisan key:generate --force
fi
# install:api installs Laravel Sanctum (config + personal_access_tokens migration)
if [ ! -f "$TARGET_DIR/config/sanctum.php" ]; then
    php_run php artisan install:api --no-interaction --without-migration-prompt
fi
# install:api names the token migration with today's date. Give it a fixed name so a new
# laravel/ folder never re-creates a table that an old mysql volume already has (error 1050).
php_run sh -c 'for f in database/migrations/*_create_personal_access_tokens_table.php; do
    [ "$f" = "database/migrations/2024_01_01_000002_create_personal_access_tokens_table.php" ] \
        || mv "$f" database/migrations/2024_01_01_000002_create_personal_access_tokens_table.php
done'

step "5/8 Copying my files from api-src/"
docker compose run --rm --no-deps -T -v "$SOURCE_DIR:/source:ro" php sh -c 'cp -R /source/. /var/www/html/'
fix_perms

step "6/8 Starting nginx, php and mysql (waiting until they are healthy)"
docker compose up -d --wait
docker compose exec -T php php artisan config:clear

step "7/8 Running migrations and seeders"
docker compose exec -T php php artisan migrate --force
docker compose exec -T php php artisan db:seed --class=BookSeeder --force
docker compose exec -T php php artisan db:seed --class=UserSeeder --force
docker compose exec -T php php artisan route:list --path=api

step "8/8 Checking the API through nginx"
if command -v curl >/dev/null 2>&1; then
    curl -fsS http://localhost:8000/api/summary && echo
fi
docker compose ps

echo
echo "Setup complete."
echo "API:         http://localhost:8000/api/books"
echo "Test client: http://localhost:8000/test_client.html"
echo "Run tests:   bash test_curl.sh"
echo "Stop:        docker compose down        (keeps the database)"
echo "Reset:       docker compose down -v     (deletes the database)"
