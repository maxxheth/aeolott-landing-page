# Troubleshooting Database Connection Issues

## Date: October 19, 2025

## Problem Summary

The WordPress site at `http://mock-ecommerce.local/` was returning a "404 page not found" error. Investigation revealed multiple configuration issues preventing WordPress from connecting to the MySQL database and being properly routed through Traefik.

---

## Issues Identified and Fixed

### 1. Missing Standard WordPress Database Constants

**Issue**: WordPress core and WP-CLI expect standard database constants (`DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`), but the application was only defining custom constants (`WORDPRESS_DB_NAME`, `WORDPRESS_DB_USER`, `WORDPRESS_DB_PASS`, `WORDPRESS_DB_HOST`).

**Error Message**: 
```
Fatal error: Uncaught Error: Undefined constant "DB_NAME" in phar:///usr/local/bin/wp/vendor/wp-cli/db-command/src/DB_Command.php:263
```

**Fix Location**: `/var/www/mock-ecommerce-site/config/application.php`

**Changes Made**:
```php
// After defining WORDPRESS_DB_* constants, add:

// Define standard WordPress DB constants for compatibility
Config::define('DB_NAME', Config::get('WORDPRESS_DB_NAME'));
Config::define('DB_USER', Config::get('WORDPRESS_DB_USER'));
Config::define('DB_PASSWORD', Config::get('WORDPRESS_DB_PASS'));
Config::define('DB_HOST', Config::get('WORDPRESS_DB_HOST'));
Config::define('DB_CHARSET', 'utf8mb4');
Config::define('DB_COLLATE', '');
```

Also updated the MySQL client flags to handle SSL certificate verification:
```php
/**
 * DB settings
 */
if (env('DB_SSL')) {
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
} else {
    // Don't verify SSL certificates for local development
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT);
}
```

---

### 2. Missing Environment Variable

**Issue**: The `.env` file was missing the `WORDPRESS_DB_HOST` environment variable.

**Fix Location**: `/var/www/mock-ecommerce-site/.env`

**Changes Made**:
```env
WORDPRESS_DB_NAME=mock_ecommerce
WORDPRESS_DB_USER=mock_ecommerce
WORDPRESS_DB_PASS=mock_ecommerce_password
WORDPRESS_DB_HOST=mysql  # Added this line
```

---

### 3. Database Does Not Exist

**Issue**: The `mock_ecommerce` database did not exist in MySQL.

**Fix**: Created the database and user with proper permissions.

**Commands Executed**:
```bash
docker exec mysql mysql -uroot -pwertWERT45 -e "CREATE DATABASE IF NOT EXISTS mock_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

docker exec mysql mysql -uroot -pwertWERT45 -e "CREATE USER IF NOT EXISTS 'mock_ecommerce'@'%' IDENTIFIED BY 'mock_ecommerce_password'; GRANT ALL PRIVILEGES ON mock_ecommerce.* TO 'mock_ecommerce'@'%'; FLUSH PRIVILEGES;"
```

---

### 4. MySQL Authentication Plugin Incompatibility

**Issue**: The MySQL user was created with the `caching_sha2_password` authentication plugin by default, but the MariaDB client in the WordPress container doesn't support this plugin.

**Error Message**:
```
ERROR 1045 (28000): Plugin caching_sha2_password could not be loaded: Error loading shared library /usr/lib/mariadb/plugin/caching_sha2_password.so: No such file or directory
```

**Fix**: Changed the authentication plugin to `mysql_native_password`.

**Command Executed**:
```bash
docker exec mysql mysql -uroot -pwertWERT45 -e "ALTER USER 'mock_ecommerce'@'%' IDENTIFIED WITH mysql_native_password BY 'mock_ecommerce_password'; FLUSH PRIVILEGES;"
```

---

### 5. MySQL SSL/TLS Handshake Error

**Issue**: The `wp db check` command was using `mariadb-check` which attempted to establish a TLS connection, but the SSL certificate verification was failing.

**Error Message**:
```
mariadb-check: Got error: 2002: Received error packet before completion of TLS handshake.
```

**Fix**: Modified the startup script to use the `mariadb` client directly with the `--skip-ssl` flag instead of relying on `wp db check`.

**Fix Location**: Created `/var/www/mock-ecommerce-site/docker/startup.sh`

**New Startup Script**:
```bash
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
```

**Dockerfile Changes**: Updated `/var/www/mock-ecommerce-site/Dockerfile` to copy the external startup script:
```dockerfile
# Copy and set up startup script
COPY docker/startup.sh /usr/local/bin/startup.sh
RUN chmod +x /usr/local/bin/startup.sh

# Expose port 80
EXPOSE 80

# Start with our startup script
CMD ["/usr/local/bin/startup.sh"]
```

---

### 6. MySQL Host Blocking Due to Failed Connection Attempts

**Issue**: After multiple failed connection attempts, MySQL blocked the WordPress container's IP address.

**Error Message**:
```
Host '172.23.0.6' is blocked because of many connection errors; unblock with 'mysqladmin flush-hosts'
```

**Fix**: Flushed MySQL hosts to unblock the container.

**Command Executed**:
```bash
docker exec mysql mysqladmin -uroot -pwertWERT45 flush-hosts
```

---

### 7. Traefik Routing Misconfiguration

**Issue**: The `TRAEFIK_HOST` environment variable included the protocol (`http://mock-ecommerce.local`) instead of just the hostname (`mock-ecommerce.local`). Traefik's `Host()` rule expects just the domain name.

**Fix Location**: `/var/www/mock-ecommerce-site/.env`

**Changes Made**:
```env
# Before:
TRAEFIK_HOST='http://mock-ecommerce.local'

# After:
TRAEFIK_HOST='mock-ecommerce.local'
```

---

### 8. WordPress Not Installed

**Issue**: WordPress was not installed in the database, causing the site to return errors.

**Fix**: Installed WordPress using WP-CLI.

**Command Executed**:
```bash
docker exec wp_mockecommerce wp core install \
  --url="http://mock-ecommerce.local" \
  --title="Mock E-Commerce" \
  --admin_user="admin" \
  --admin_password="admin123" \
  --admin_email="admin@mock-ecommerce.local" \
  --allow-root
```

---

### 9. Docker Compose Environment Variable Mismatch

**Issue**: The `docker-compose.yml` was using `WORDPRESS_DB_PASSWORD` in the environment mapping but the `.env` file defined `WORDPRESS_DB_PASS`.

**Fix Location**: `/var/www/mock-ecommerce-site/docker-compose.yml`

**Changes Made**:
```yaml
environment:
  - WORDPRESS_DB_NAME=${WORDPRESS_DB_NAME:-wordpress}
  - WORDPRESS_DB_USER=${WORDPRESS_DB_USER:-wordpress}
  - WORDPRESS_DB_PASSWORD=${WORDPRESS_DB_PASS:-wordpress}
  - WORDPRESS_DB_HOST=${WORDPRESS_DB_HOST:-mysql}
  - WORDPRESS_DB_PASS=${WORDPRESS_DB_PASS:-wordpress}  # Added this line
  - WP_ENV=${WP_ENV:-development}
  - WP_HOME=${WP_HOME:-http://localhost}
  - WP_SITEURL=${WP_HOME}/wp
```

---

### 10. WP-CLI Database Flags Configuration

**Issue**: WP-CLI needed to be configured to handle SSL certificate verification issues.

**Fix Location**: `/var/www/mock-ecommerce-site/wp-cli.yml`

**Changes Made**:
```yaml
path: web/wp
server:
  docroot: web
db:
  flags: ["MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT"]
```

---

## Step-by-Step Instructions to Replicate Fixes

### Prerequisites
- Docker and Docker Compose installed
- MySQL container running with root password `wertWERT45`
- Access to the project directory `/var/www/mock-ecommerce-site`

### Step 1: Fix the Configuration Files

#### 1.1 Update `config/application.php`

Add standard WordPress database constants after the custom constants section:

```bash
# Navigate to project directory
cd /var/www/mock-ecommerce-site

# Edit the file and add the following after the WORDPRESS_DB_* Config::define statements
```

Add this code block after line ~108 in `config/application.php`:
```php
// Define standard WordPress DB constants for compatibility
Config::define('DB_NAME', Config::get('WORDPRESS_DB_NAME'));
Config::define('DB_USER', Config::get('WORDPRESS_DB_USER'));
Config::define('DB_PASSWORD', Config::get('WORDPRESS_DB_PASS'));
Config::define('DB_HOST', Config::get('WORDPRESS_DB_HOST'));
Config::define('DB_CHARSET', 'utf8mb4');
Config::define('DB_COLLATE', '');
```

Also update the DB SSL section (around line 90):
```php
/**
 * DB settings
 */
if (env('DB_SSL')) {
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
} else {
    // Don't verify SSL certificates for local development
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT);
}
```

#### 1.2 Update `.env` file

```bash
# Edit .env file
nano .env
```

Ensure these lines exist with correct values:
```env
WORDPRESS_DB_NAME=mock_ecommerce
WORDPRESS_DB_USER=mock_ecommerce
WORDPRESS_DB_PASS=mock_ecommerce_password
WORDPRESS_DB_HOST=mysql

WP_ENV='development'
WP_HOME='http://mock-ecommerce.local'
WP_SITEURL="${WP_HOME}/wp"
TRAEFIK_HOST='mock-ecommerce.local'  # Note: NO http:// protocol
```

#### 1.3 Update `wp-cli.yml`

```bash
# Edit wp-cli.yml
nano wp-cli.yml
```

Add database flags:
```yaml
path: web/wp
server:
  docroot: web
db:
  flags: ["MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT"]
```

#### 1.4 Update `docker-compose.yml`

Ensure the environment section has both variable names:
```yaml
environment:
  - WORDPRESS_DB_NAME=${WORDPRESS_DB_NAME:-wordpress}
  - WORDPRESS_DB_USER=${WORDPRESS_DB_USER:-wordpress}
  - WORDPRESS_DB_PASSWORD=${WORDPRESS_DB_PASS:-wordpress}
  - WORDPRESS_DB_HOST=${WORDPRESS_DB_HOST:-mysql}
  - WORDPRESS_DB_PASS=${WORDPRESS_DB_PASS:-wordpress}
  - WP_ENV=${WP_ENV:-development}
  - WP_HOME=${WP_HOME:-http://localhost}
  - WP_SITEURL=${WP_HOME}/wp
```

### Step 2: Create the Startup Script

```bash
# Create the startup script
mkdir -p docker
cat > docker/startup.sh << 'EOF'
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
EOF

chmod +x docker/startup.sh
```

### Step 3: Update the Dockerfile

Edit the Dockerfile to replace the inline startup script creation with copying the external file:

```bash
# Edit Dockerfile
nano Dockerfile
```

Replace the "Create startup script" section (around lines 100-130) with:
```dockerfile
# Copy and set up startup script
COPY docker/startup.sh /usr/local/bin/startup.sh
RUN chmod +x /usr/local/bin/startup.sh

# Expose port 80
EXPOSE 80

# Start with our startup script
CMD ["/usr/local/bin/startup.sh"]
```

### Step 4: Set Up the Database

```bash
# Note: Replace 'wertWERT45' with your actual MySQL root password

# Create the database
docker exec mysql mysql -uroot -pwertWERT45 -e "CREATE DATABASE IF NOT EXISTS mock_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Create the user and grant privileges
docker exec mysql mysql -uroot -pwertWERT45 -e "CREATE USER IF NOT EXISTS 'mock_ecommerce'@'%' IDENTIFIED BY 'mock_ecommerce_password'; GRANT ALL PRIVILEGES ON mock_ecommerce.* TO 'mock_ecommerce'@'%'; FLUSH PRIVILEGES;"

# Change authentication plugin to mysql_native_password
docker exec mysql mysql -uroot -pwertWERT45 -e "ALTER USER 'mock_ecommerce'@'%' IDENTIFIED WITH mysql_native_password BY 'mock_ecommerce_password'; FLUSH PRIVILEGES;"

# Flush hosts to clear any connection blocks
docker exec mysql mysqladmin -uroot -pwertWERT45 flush-hosts
```

### Step 5: Rebuild and Start the WordPress Container

```bash
# Rebuild the WordPress container
cd /var/www/mock-ecommerce-site
docker compose build wp_mockecommerce

# Start the container
docker compose up -d wp_mockecommerce

# Wait for services to start
sleep 10

# Check the logs
docker logs wp_mockecommerce --tail 20
```

You should see:
```
Database connection successful!
Starting services...
```

### Step 6: Install WordPress

```bash
# Install WordPress
docker exec wp_mockecommerce wp core install \
  --url="http://mock-ecommerce.local" \
  --title="Mock E-Commerce" \
  --admin_user="admin" \
  --admin_password="admin123" \
  --admin_email="admin@mock-ecommerce.local" \
  --allow-root

# Verify installation
docker exec wp_mockecommerce wp core is-installed --allow-root
echo $?  # Should output 0 for success
```

### Step 7: Activate the Sage Theme and Initialize Acorn

This project uses [Roots Bedrock](https://roots.io/docs/), [Roots Sage](https://roots.io/sage/), and [WP Acorn](https://roots.io/acorn/). Acorn is already installed as a Composer dependency in the theme, but we need to activate the theme and ensure Acorn is properly initialized.

```bash
# Activate the Sage theme (aura-build-theme)
docker exec wp_mockecommerce wp theme activate aura-build-theme --allow-root

# Create Acorn cache directories (if they don't exist from volume mount)
docker exec wp_mockecommerce sh -c 'mkdir -p /var/www/html/web/app/cache/acorn/framework/{cache,views,sessions} && chown -R www-data:www-data /var/www/html/web/app/cache'

# Initialize Acorn (run from theme directory)
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize'

# Verify Acorn is working
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn --version'
```

**About WP Acorn:**
- Acorn is a Laravel-inspired WordPress package that provides a modern PHP framework within WordPress
- It's required for Sage themes to function properly
- Acorn handles view caching, asset compilation, and provides Laravel's powerful features
- The cache directories are mounted as volumes, so they persist between container restarts

### Step 8: Verify the Site is Working

```bash
# Test the site with curl
curl -I http://mock-ecommerce.local/

# Should return HTTP 200 OK
```

Or open in a browser: `http://mock-ecommerce.local/`

---

## Verification Checklist

- [ ] WordPress container starts without database connection errors
- [ ] `docker logs wp_mockecommerce` shows "Database connection successful!"
- [ ] MySQL database `mock_ecommerce` exists
- [ ] MySQL user `mock_ecommerce` can connect with `mysql_native_password`
- [ ] Traefik routes requests correctly to `mock-ecommerce.local`
- [ ] WordPress is installed and accessible at `http://mock-ecommerce.local/`
- [ ] Admin panel is accessible at `http://mock-ecommerce.local/wp/wp-admin/`
- [ ] Sage theme (aura-build-theme) is activated
- [ ] Acorn cache directories exist with proper permissions
- [ ] Acorn commands run without errors

---

## Common Issues and Solutions

### Issue: "Database not ready, waiting..." loops indefinitely

**Solution**:
```bash
# Check if MySQL is running
docker ps | grep mysql

# Check MySQL logs
docker logs mysql --tail 50

# Flush hosts
docker exec mysql mysqladmin -uroot -pwertWERT45 flush-hosts

# Restart WordPress container
docker compose restart wp_mockecommerce
```

### Issue: "Host blocked because of many connection errors"

**Solution**:
```bash
docker exec mysql mysqladmin -uroot -pwertWERT45 flush-hosts
docker compose restart wp_mockecommerce
```

### Issue: "Plugin caching_sha2_password could not be loaded"

**Solution**:
```bash
docker exec mysql mysql -uroot -pwertWERT45 -e "ALTER USER 'mock_ecommerce'@'%' IDENTIFIED WITH mysql_native_password BY 'mock_ecommerce_password'; FLUSH PRIVILEGES;"
```

### Issue: 404 page not found after fixes

**Solution**:
```bash
# Check Traefik labels
docker inspect wp_mockecommerce | grep -A 10 Labels

# Verify TRAEFIK_HOST doesn't include protocol
grep TRAEFIK_HOST .env

# Should be: TRAEFIK_HOST='mock-ecommerce.local'
# NOT: TRAEFIK_HOST='http://mock-ecommerce.local'

# Recreate container if needed
docker compose up -d --force-recreate wp_mockecommerce
```

### Issue: Acorn not working or cache errors

**Solution**:
```bash
# Ensure theme is activated
docker exec wp_mockecommerce wp theme list --allow-root
docker exec wp_mockecommerce wp theme activate aura-build-theme --allow-root

# Recreate cache directories with correct permissions
docker exec wp_mockecommerce sh -c 'rm -rf /var/www/html/web/app/cache/acorn && mkdir -p /var/www/html/web/app/cache/acorn/framework/{cache,views,sessions} && chown -R www-data:www-data /var/www/html/web/app/cache'

# Clear Acorn cache
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize:clear'

# Regenerate optimized files
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize'

# Verify Acorn is working
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn --version'
```

### Issue: Theme not displaying correctly

**Solution**:
```bash
# Check if theme assets are compiled
docker logs wp_mockecommercetheme

# The Vite dev server should be running on port 5173
# Check if npm is running
docker exec wp_mockecommercetheme npm run dev

# Verify theme is active
docker exec wp_mockecommerce wp theme list --allow-root
```

---

## Files Modified

1. `/var/www/mock-ecommerce-site/config/application.php`
2. `/var/www/mock-ecommerce-site/.env`
3. `/var/www/mock-ecommerce-site/wp-cli.yml`
4. `/var/www/mock-ecommerce-site/docker-compose.yml`
5. `/var/www/mock-ecommerce-site/docker/startup.sh` (created)
6. `/var/www/mock-ecommerce-site/Dockerfile`

---

## Key Takeaways

1. **WordPress Constant Compatibility**: Always define both standard WordPress constants (`DB_NAME`, etc.) and custom constants for hosting compatibility.

2. **MySQL Authentication**: Use `mysql_native_password` for compatibility with MariaDB clients in Alpine Linux containers.

3. **SSL Certificate Handling**: For local development, configure MySQL clients to skip SSL verification to avoid certificate validation issues.

4. **Startup Scripts**: Use direct database connections (e.g., `mariadb` client) instead of WP-CLI for health checks to avoid complex SSL/TLS issues.

5. **Traefik Configuration**: Host rules should only contain the domain name, not the full URL with protocol.

6. **Environment Variables**: Ensure environment variable names are consistent between `.env`, `docker-compose.yml`, and application configuration.

7. **Roots Stack (Bedrock, Sage, Acorn)**: This project uses the Roots ecosystem:
   - **Bedrock**: Modern WordPress boilerplate with improved folder structure and dependency management
   - **Sage**: Modern WordPress starter theme with Laravel Blade templating
   - **Acorn**: Laravel-inspired framework that powers Sage themes
   - Acorn requires cache directories and the theme to be active to function properly
   - Cache directories should be created and writable by `www-data` user

---

## Author Notes

These fixes were implemented on October 19, 2025, to resolve connection issues between the WordPress Bedrock application and MySQL database in a Dockerized environment with Traefik reverse proxy.

The root cause was a combination of:
- Missing WordPress standard constants
- MySQL authentication plugin incompatibility
- SSL/TLS certificate verification failures
- Traefik routing misconfiguration

All issues have been resolved and the site is now fully functional.

### Roots Stack Implementation

This project successfully implements the modern Roots stack:

**✅ Bedrock (WordPress Boilerplate)**
- Modern folder structure with `web/` as document root
- Environment-based configuration via `.env`
- Composer-based dependency management
- Improved security with sensitive files outside web root

**✅ Sage (WordPress Starter Theme)**
- Theme: `aura-build-theme` (Sage 11.0.1)
- Laravel Blade templating engine
- Modern frontend workflow with Vite
- Component-based development
- Currently activated and rendering correctly

**✅ Acorn (Laravel Framework for WordPress)**
- Version 5.0+ installed via Composer in theme
- Provides Laravel's powerful features within WordPress
- Handles view caching and compilation
- Cache directories configured at `/var/www/html/web/app/cache/acorn/`
- Working correctly with theme activation

The Vite development server runs in a separate container (`wp_mockecommercetheme`) on port 5173 for hot module replacement during development.
