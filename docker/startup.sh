#!/bin/bash
set -e

# Install/update dependencies if needed
echo "Checking vendor dependencies..."
if [ ! -f "/var/www/html/vendor/autoload.php" ]; then
  echo "Installing main vendor dependencies..."
  cd /var/www/html && composer install --no-dev --optimize-autoloader --no-interaction
fi
if [ ! -f "/var/www/html/web/app/themes/aura-build-theme/vendor/autoload.php" ]; then
  echo "Installing theme vendor dependencies..."
  cd /var/www/html/web/app/themes/aura-build-theme && composer install --no-dev --optimize-autoloader --no-interaction
fi

# Wait for database to be ready using mariadb client directly
echo "Waiting for database connection..."
until mariadb -h "${WORDPRESS_DB_HOST}" -u "${WORDPRESS_DB_USER}" -p"${WORDPRESS_DB_PASS}" --skip-ssl -e "SELECT 1" >/dev/null 2>&1; do
  echo "Database not ready, waiting..."
  sleep 2
done

echo "Database connection successful!"

# Start supervisor
echo "Starting services..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
