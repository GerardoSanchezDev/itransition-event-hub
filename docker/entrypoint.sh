#!/binsh
set -e

echo "Waiting for database..."
until php artisan migrate:status >/dev/null 2>&1; do
  sleep 2
done

echo "Database ready"

php artisan migrate --force

if [ "$APP_ENV" = "local" ]; then
  php artisan db:seed --force
fi

exec "$@"
