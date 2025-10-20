# Vendor Directory Volume Binding Guide

## Problem Statement

When developing WordPress applications with Docker using Bedrock and Composer, the vendor directories built inside Docker containers are not accessible from the host machine. This causes several issues:

1. **IDE/Editor limitations**: No syntax checking, autocompletion, or code intelligence
2. **Development workflow issues**: Unable to analyze dependencies locally
3. **Debugging difficulties**: Cannot inspect vendor code directly from the host

## Solution Overview

This guide provides a complete solution for making Composer vendor directories accessible from the host machine while maintaining proper container functionality.

## Changes Made

### 1. Docker Compose Volume Configuration

**File**: `docker-compose.yml`

**Before**:
```yaml
volumes:
  - ./:/var/www/html
  - ./web/app/uploads:/var/www/html/web/app/uploads
  - ./web/app/cache:/var/www/html/web/app/cache
  - ./docker/php/php.ini:/usr/local/etc/php/conf.d/custom.ini
  - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
```

**After**:
```yaml
volumes:
  - ./:/var/www/html
  - ./web/app/uploads:/var/www/html/web/app/uploads
  - ./web/app/cache:/var/www/html/web/app/cache
  - ./docker/php/php.ini:/usr/local/etc/php/conf.d/custom.ini
  - ./vendor:/var/www/html/vendor
  - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
```

**Volume declarations**:
```yaml
volumes:
  theme-node-modules:
  theme-vendor:
  # Removed: main-vendor (no longer needed as named volume)
```

### 2. Dockerfile Startup Script Enhancement

**File**: `Dockerfile`

Enhanced the startup script to ensure vendor dependencies are installed when containers start:

```dockerfile
# Create startup script
RUN echo '#!/bin/bash' > /usr/local/bin/startup.sh && \
    echo 'set -e' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Install/update dependencies if needed' >> /usr/local/bin/startup.sh && \
    echo 'echo "Checking vendor dependencies..."' >> /usr/local/bin/startup.sh && \
    echo 'if [ ! -f "/var/www/html/vendor/autoload.php" ]; then' >> /usr/local/bin/startup.sh && \
    echo '  echo "Installing main vendor dependencies..."' >> /usr/local/bin/startup.sh && \
    echo '  cd /var/www/html && composer install --no-dev --optimize-autoloader --no-interaction' >> /usr/local/bin/startup.sh && \
    echo 'fi' >> /usr/local/bin/startup.sh && \
    echo 'if [ ! -f "/var/www/html/web/app/themes/aura-build-theme/vendor/autoload.php" ]; then' >> /usr/local/bin/startup.sh && \
    echo '  echo "Installing theme vendor dependencies..."' >> /usr/local/bin/startup.sh && \
    echo '  cd /var/www/html/web/app/themes/aura-build-theme && composer install --no-dev --optimize-autoloader --no-interaction' >> /usr/local/bin/startup.sh && \
    echo 'fi' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Wait for database to be ready' >> /usr/local/bin/startup.sh && \
    echo 'echo "Waiting for database connection..."' >> /usr/local/bin/startup.sh && \
    echo 'until wp db check --allow-root 2>/dev/null; do' >> /usr/local/bin/startup.sh && \
    echo '  echo "Database not ready, waiting..."' >> /usr/local/bin/startup.sh && \
    echo '  sleep 2' >> /usr/local/bin/startup.sh && \
    echo 'done' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Start supervisor' >> /usr/local/bin/startup.sh && \
    echo 'echo "Starting services..."' >> /usr/local/bin/startup.sh && \
    echo 'exec /usr/bin/supervisord -c /etc/supervisord.conf' >> /usr/local/bin/startup.sh && \
    chmod +x /usr/local/bin/startup.sh
```

## Step-by-Step Instructions for LLMs

### Prerequisites
- Docker and Docker Compose installed
- WordPress Bedrock project with Composer
- Existing docker-compose.yml file
- Existing Dockerfile

### Step 1: Update Docker Compose Volume Mounts

1. **Locate the docker-compose.yml file** in the project root
2. **Find the service** that contains the WordPress/PHP application
3. **Add vendor directory bind mount**:
   - Add `- ./vendor:/var/www/html/vendor` to the volumes section
   - Ensure this comes after the main project mount (`./:/var/www/html`)
4. **Remove any named volume** for the main vendor directory from the volumes list at the bottom

### Step 2: Update Dockerfile Startup Script

1. **Locate the Dockerfile** in the project root
2. **Find the section** that creates the startup script (usually near the end)
3. **Replace the startup script creation** with the enhanced version that includes:
   - Vendor dependency checking
   - Conditional composer install for main project
   - Conditional composer install for theme (if applicable)
   - Original database and service startup logic

### Step 3: Rebuild and Deploy

1. **Stop existing containers**:
   ```bash
   docker compose down
   ```

2. **Rebuild the container** (if Dockerfile was modified):
   ```bash
   docker compose build --no-cache [service-name]
   ```

3. **Start containers**:
   ```bash
   docker compose up -d
   ```

4. **Verify vendor directory accessibility**:
   ```bash
   ls -la ./vendor/
   ```

### Step 4: Force Initial Vendor Install (if needed)

If the vendor directory is empty after startup:

```bash
docker exec [container-name] bash -c "cd /var/www/html && composer install --no-dev --optimize-autoloader --no-interaction"
```

## Verification Steps

1. **Check host vendor directory**:
   ```bash
   ls -la ./vendor/
   ```
   Should contain: autoload.php, composer/, and various package directories

2. **Verify container functionality**:
   ```bash
   docker exec [container-name] php -r "require '/var/www/html/vendor/autoload.php'; echo 'Autoloader works!';"
   ```

3. **Test IDE integration**:
   - Open project in IDE/editor
   - Verify autocompletion works for Composer packages
   - Check that syntax highlighting recognizes vendor classes

## Benefits

- ✅ **IDE Support**: Full autocompletion and syntax checking
- ✅ **Local Development**: Direct access to vendor code for debugging
- ✅ **Container Functionality**: Maintains proper application operation
- ✅ **Persistent Storage**: Vendor packages persist between container restarts
- ✅ **Performance**: No need to reinstall packages unless composer.json changes

## Troubleshooting

### Vendor Directory Empty
- Run manual composer install in container
- Check file permissions (should be accessible by both container and host user)
- Verify bind mount syntax in docker-compose.yml

### Permission Issues
- Ensure Docker is running with appropriate user permissions
- Check that host vendor directory has correct ownership
- Consider using Docker user mapping if needed

### Container Build Failures
- Verify Dockerfile syntax for startup script
- Check that all echo statements are properly escaped
- Ensure bash is available in the container base image

## Technical Notes

- **Bind Mount vs Named Volume**: Uses bind mount for host accessibility while maintaining named volumes for theme vendor (performance)
- **Runtime Installation**: Vendor packages installed at container startup rather than build time to work with volume mounts
- **Conditional Logic**: Only installs dependencies if autoload.php is missing to avoid unnecessary reinstalls
- **Multi-stage Support**: Works with both main project and theme-specific vendor directories

## File Locations

- Main vendor directory: `./vendor/` (host) → `/var/www/html/vendor` (container)
- Theme vendor directory: Named volume → `/var/www/html/web/app/themes/[theme-name]/vendor` (container)
- Startup script: Generated in Dockerfile → `/usr/local/bin/startup.sh` (container)