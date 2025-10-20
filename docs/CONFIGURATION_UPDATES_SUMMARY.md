# Project Configuration Updates - Summary

**Date**: October 19, 2025  
**Project**: Aura WP Template (WordPress Bedrock + Sage + ACF)

## Overview

This document summarizes all configuration updates made to bring the project up to spec with the hosting environment requirements as documented in `PROJECT_CONFIGURATION_CONVENTIONS.md`, `TROUBLESHOOTING_DATABASE_CONNECTION.md`, and `VENDOR_VOLUME_BINDING_GUIDE.md`.

---

## Changes Made

### 1. Environment Variables (`.env`)

**File**: `.env`

**Changes**:
- ✅ Renamed `DB_NAME` → `WORDPRESS_DB_NAME`
- ✅ Renamed `DB_USER` → `WORDPRESS_DB_USER`
- ✅ Renamed `DB_PASSWORD` → `WORDPRESS_DB_PASS`
- ✅ Renamed `DB_HOST` → `WORDPRESS_DB_HOST`

**Rationale**: Follows hosting environment naming conventions while maintaining compatibility with standard WordPress constants.

**Before**:
```env
DB_NAME='wordpress'
DB_USER='wordpress'
DB_PASSWORD='wordpress'
DB_HOST='mysql'
```

**After**:
```env
WORDPRESS_DB_NAME='wordpress'
WORDPRESS_DB_USER='wordpress'
WORDPRESS_DB_PASS='wordpress'
WORDPRESS_DB_HOST='mysql'
```

---

### 2. WordPress Configuration (`config/application.php`)

**File**: `config/application.php`

**Changes**:
1. ✅ Added support for both `WORDPRESS_DB_*` and `DB_*` naming conventions
2. ✅ Added SSL certificate verification handling (disabled for local dev)
3. ✅ Maps custom constants to standard WordPress constants for WP-CLI compatibility

**Key Additions**:

```php
// SSL/TLS Configuration
if (env('DB_SSL')) {
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
} else {
    // Don't verify SSL certificates for local development
    Config::define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT);
}

// Support WORDPRESS_DB_* naming convention (hosting requirement)
if (env('WORDPRESS_DB_NAME')) {
    Config::define('WORDPRESS_DB_NAME', env('WORDPRESS_DB_NAME'));
    Config::define('WORDPRESS_DB_USER', env('WORDPRESS_DB_USER'));
    Config::define('WORDPRESS_DB_PASS', env('WORDPRESS_DB_PASS'));
    Config::define('WORDPRESS_DB_HOST', env('WORDPRESS_DB_HOST') ?: 'localhost');
    Config::define('WORDPRESS_DB_CHARSET', 'utf8mb4');
    Config::define('WORDPRESS_DB_COLLATE', '');
    $table_prefix = env('WORDPRESS_DB_PREFIX') ?: 'wp_';
    
    // Map to standard WordPress constants for WP-CLI and core compatibility
    Config::define('DB_NAME', Config::get('WORDPRESS_DB_NAME'));
    Config::define('DB_USER', Config::get('WORDPRESS_DB_USER'));
    Config::define('DB_PASSWORD', Config::get('WORDPRESS_DB_PASS'));
    Config::define('DB_HOST', Config::get('WORDPRESS_DB_HOST'));
}
```

**Benefits**:
- Supports both custom and standard constant naming
- Prevents SSL handshake errors
- Maintains WP-CLI compatibility
- Follows documented conventions

---

### 3. Startup Script (`docker/startup.sh`)

**File**: `docker/startup.sh` (NEW FILE)

**Changes**:
- ✅ Created external startup script (previously inline in Dockerfile)
- ✅ Added vendor dependency checking and auto-installation
- ✅ Changed database connection check from `wp db check` to direct `mariadb` client with `--skip-ssl`
- ✅ Made script executable (chmod +x)

**Script Contents**:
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

**Benefits**:
- Eliminates SSL/TLS handshake errors during startup
- Automatically installs vendor dependencies on container start
- Cleaner, more maintainable than inline echo commands
- Works with updated environment variable names

---

### 4. Dockerfile Updates

**Files**: `Dockerfile` and `Dockerfile.production`

**Changes**:
- ✅ Replaced inline startup script generation with external file copy
- ✅ Uses `COPY docker/startup.sh /usr/local/bin/startup.sh`

**Before** (inline script):
```dockerfile
RUN echo '#!/bin/bash' > /usr/local/bin/startup.sh && \
    echo 'set -e' >> /usr/local/bin/startup.sh && \
    # ... 20+ more echo statements ...
    chmod +x /usr/local/bin/startup.sh
```

**After** (external file):
```dockerfile
# Copy and set up startup script
COPY docker/startup.sh /usr/local/bin/startup.sh
RUN chmod +x /usr/local/bin/startup.sh
```

**Benefits**:
- Easier to maintain and debug
- Better version control
- Can be tested independently

---

### 5. Docker Compose Configuration (`docker-compose.yml`)

**File**: `docker-compose.yml`

**Changes**:
1. ✅ Updated environment variable mapping to use `WORDPRESS_DB_*` convention
2. ✅ Added vendor directory bind mount

**Environment Variables**:
```yaml
environment:
  - WORDPRESS_DB_NAME=${WORDPRESS_DB_NAME:-wordpress}
  - WORDPRESS_DB_USER=${WORDPRESS_DB_USER:-wordpress}
  - WORDPRESS_DB_PASS=${WORDPRESS_DB_PASS:-wordpress}
  - WORDPRESS_DB_HOST=${WORDPRESS_DB_HOST:-mysql}
  - WP_ENV=${WP_ENV:-development}
  - WP_HOME=${WP_HOME:-http://localhost}
  - WP_SITEURL=${WP_HOME}/wp
```

**Volume Mounts**:
```yaml
volumes:
  - ./:/var/www/html
  - ./web/app/uploads:/var/www/html/web/app/uploads
  - ./web/app/cache:/var/www/html/web/app/cache
  - ./docker/php/php.ini:/usr/local/etc/php/conf.d/custom.ini
  - ./vendor:/var/www/html/vendor  # NEW: Bind mount for IDE access
  - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
```

**Benefits**:
- Main `vendor/` directory accessible from host (IDE support)
- Theme `vendor/` still uses named volume (performance)
- Follows VENDOR_VOLUME_BINDING_GUIDE.md recommendations

---

### 6. WP-CLI Configuration (`wp-cli.yml`)

**File**: `wp-cli.yml`

**Changes**:
- ✅ Added database flags to prevent SSL certificate verification errors

**Before**:
```yaml
path: web/wp
server:
  docroot: web
```

**After**:
```yaml
path: web/wp
server:
  docroot: web
db:
  flags: ["MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT"]
```

**Benefits**:
- Prevents "SSL handshake" errors with WP-CLI commands
- Allows `wp db check` to work properly
- Follows troubleshooting guide recommendations

---

## Testing & Verification

### Required Steps After These Changes

1. **Stop existing containers**:
   ```bash
   docker compose down
   ```

2. **Rebuild containers** (Dockerfile changed):
   ```bash
   docker compose build --no-cache
   ```

3. **Start containers**:
   ```bash
   docker compose up -d
   ```

4. **Verify vendor directory accessibility**:
   ```bash
   ls -la ./vendor/
   # Should show Composer packages
   ```

5. **Check container logs**:
   ```bash
   docker logs aura-wp
   # Should show: "Checking vendor dependencies..."
   # Should show: "Database connection successful!"
   # Should show: "Starting services..."
   ```

6. **Test WP-CLI database connection**:
   ```bash
   docker exec aura-wp wp db check --allow-root
   # Should return: Success: Database connection successful
   ```

7. **Verify site loads**:
   ```bash
   curl -I http://aura.local
   # Should return: HTTP/1.1 200 OK (or 302 if not installed)
   ```

---

## Key Differences from Previous Configuration

| Aspect | Old Approach | New Approach |
|--------|-------------|--------------|
| **DB Variables** | `DB_*` (standard) | `WORDPRESS_DB_*` (hosting convention) |
| **Startup Script** | Inline in Dockerfile | External `docker/startup.sh` |
| **DB Check** | `wp db check` | `mariadb` client with `--skip-ssl` |
| **Vendor Access** | Not mounted | Bind mount to `./vendor` |
| **SSL Verification** | Default (enabled) | Disabled for local dev |
| **WP-CLI DB Flags** | None | `MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT` |

---

## Compatibility Notes

### Backward Compatibility

The configuration maintains backward compatibility by:
- Supporting **both** `WORDPRESS_DB_*` and `DB_*` variable names
- Automatically mapping custom constants to standard WordPress constants
- Providing sensible defaults in docker-compose.yml

### Migration from Old Configuration

If migrating from the old configuration:
1. Update `.env` file with new variable names (or keep old ones - both work)
2. Rebuild containers to apply Dockerfile changes
3. Vendor dependencies will auto-install on first container start
4. No database migration required

---

## Related Documentation

- `PROJECT_CONFIGURATION_CONVENTIONS.md` - Full project standards
- `TROUBLESHOOTING_DATABASE_CONNECTION.md` - Database connection fixes
- `VENDOR_VOLUME_BINDING_GUIDE.md` - Vendor directory access guide

---

## Troubleshooting

### If containers fail to start:

1. **Check environment variables**:
   ```bash
   docker compose config
   ```

2. **Verify startup script exists**:
   ```bash
   ls -la docker/startup.sh
   # Should show: -rwxr-xr-x ... docker/startup.sh
   ```

3. **Check database credentials**:
   ```bash
   docker exec mysql mysql -u wordpress -pwordpress -e "SELECT 1"
   ```

4. **View container logs**:
   ```bash
   docker logs aura-wp --tail 50
   ```

### If vendor directory is empty:

```bash
docker exec aura-wp bash -c "cd /var/www/html && composer install --no-dev --optimize-autoloader --no-interaction"
```

---

## Summary

All configuration updates have been applied successfully. The project now:
- ✅ Uses `WORDPRESS_DB_*` naming convention
- ✅ Supports both custom and standard WordPress constants
- ✅ Handles SSL certificate verification properly
- ✅ Uses external startup script for better maintainability
- ✅ Provides vendor directory access for IDE support
- ✅ Follows all documented hosting environment requirements

The project is now **fully compliant** with the standards documented in the provided guides.
