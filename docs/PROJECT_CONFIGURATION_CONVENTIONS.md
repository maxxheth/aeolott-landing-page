# Project Configuration Conventions

## Document Purpose

This document serves as a comprehensive reference for the configuration conventions, patterns, and standards used in this WordPress Bedrock + Sage + Acorn project running in a Dockerized environment with Traefik reverse proxy. Use this as a guide to bring similar projects up to specification or to understand the architectural decisions made.

**Last Updated**: October 19, 2025  
**Project Type**: WordPress Bedrock with Roots Sage Theme  
**Infrastructure**: Docker Compose, Traefik, MySQL, Vite

---

## Table of Contents

1. [Project Stack Overview](#project-stack-overview)
2. [Directory Structure](#directory-structure)
3. [Environment Configuration](#environment-configuration)
4. [Database Configuration](#database-configuration)
5. [Docker Configuration](#docker-configuration)
6. [Traefik Configuration](#traefik-configuration)
7. [WordPress Configuration](#wordpress-configuration)
8. [Theme Configuration](#theme-configuration)
9. [Composer Dependencies](#composer-dependencies)
10. [File Permissions](#file-permissions)
11. [Volume Mounting Strategy](#volume-mounting-strategy)
12. [Startup Sequence](#startup-sequence)
13. [Common Patterns](#common-patterns)
14. [Security Considerations](#security-considerations)

---

## Project Stack Overview

### Core Technologies

```
┌─────────────────────────────────────────┐
│         Traefik Reverse Proxy           │
│       (Port 80/443 - Host: *.local)     │
└─────────────┬───────────────────────────┘
              │
              ├─────────────────────────────┐
              │                             │
┌─────────────▼──────────┐   ┌─────────────▼─────────┐
│  WordPress Container   │   │   Vite Dev Server     │
│  (Bedrock + Sage)      │   │   (Frontend Assets)   │
│  PHP 8.3 FPM + Nginx   │   │   Node 20 Alpine      │
│  Port: 80 (internal)   │   │   Port: 5173          │
└─────────────┬──────────┘   └───────────────────────┘
              │
              │
┌─────────────▼──────────┐
│    MySQL Container     │
│    (Database Server)   │
│    Port: 3306          │
└────────────────────────┘
```

### Technology Versions

- **PHP**: 8.3-fpm-alpine
- **WordPress**: Latest (via Composer)
- **Bedrock**: Latest (Roots ecosystem)
- **Sage Theme**: 11.0.1
- **Acorn**: 5.0+
- **Node.js**: 20-alpine
- **Vite**: 5.x
- **MySQL**: 8.x
- **Traefik**: 3.1.6
- **Docker Compose**: 3.8 (file format)

---

## Directory Structure

### Standard Bedrock Layout

```
mock-ecommerce-site/
├── .env                          # Environment variables (never commit)
├── .env.example                  # Environment template
├── composer.json                 # PHP dependencies (Bedrock + plugins)
├── composer.lock                 # Locked PHP dependencies
├── docker-compose.yml            # Container orchestration
├── Dockerfile                    # WordPress container definition
├── Dockerfile.production         # Production build (optimized)
├── wp-cli.yml                    # WP-CLI configuration
├── pint.json                     # PHP code style configuration
├── README.md                     # Project documentation
├── add-safe-dir-to-git.sh       # Git safe directory script
│
├── config/                       # Bedrock configuration
│   ├── application.php           # Main WordPress configuration
│   └── environments/             # Environment-specific configs
│       ├── development.php       # Dev environment overrides
│       ├── staging.php           # Staging environment overrides
│       └── production.php        # Production environment overrides
│
├── docker/                       # Docker configuration files
│   ├── nginx/                    # Nginx web server config
│   │   ├── nginx.conf           # Main Nginx configuration
│   │   └── default.conf         # Site configuration
│   ├── php/                      # PHP-FPM configuration
│   │   ├── php.ini              # PHP settings
│   │   └── php-fpm.conf         # PHP-FPM pool settings
│   ├── supervisor/               # Process manager config
│   │   └── supervisord.conf     # Supervisor configuration
│   └── startup.sh                # Container startup script
│
├── docs/                         # Project documentation
│   ├── TROUBLESHOOTING_DATABASE_CONNECTION.md
│   ├── VENDOR_VOLUME_BINDING_GUIDE.md
│   ├── PROJECT_CONFIGURATION_CONVENTIONS.md
│   └── [other documentation files]
│
├── vendor/                       # Composer dependencies (gitignored, volume-mounted)
│   └── autoload.php             # Composer autoloader
│
└── web/                          # Document root (public files)
    ├── index.php                 # WordPress bootstrap
    ├── wp-config.php            # WordPress config loader
    │
    ├── app/                      # WordPress content directory
    │   ├── cache/               # Application cache (volume-mounted)
    │   │   └── acorn/           # Acorn framework cache
    │   │       └── framework/   # Laravel cache, views, sessions
    │   ├── mu-plugins/          # Must-use plugins
    │   │   └── bedrock-autoloader.php
    │   ├── plugins/             # Regular plugins
    │   ├── themes/              # WordPress themes
    │   │   └── aura-build-theme/   # Sage theme
    │   │       ├── app/         # Theme PHP (controllers, etc.)
    │   │       ├── resources/   # Theme assets (views, css, js)
    │   │       ├── public/      # Compiled assets
    │   │       ├── vendor/      # Theme composer deps (named volume)
    │   │       ├── node_modules/# Theme npm deps (named volume)
    │   │       ├── composer.json
    │   │       ├── package.json
    │   │       ├── vite.config.js
    │   │       └── bud.config.js
    │   └── uploads/             # Media uploads (volume-mounted)
    │
    └── wp/                       # WordPress core (via Composer)
        └── [WordPress files]
```

### Key Directory Purposes

| Directory | Purpose | Volume Mount | Gitignore |
|-----------|---------|--------------|-----------|
| `vendor/` | PHP dependencies | Bind mount | Yes |
| `web/app/cache/` | Runtime cache | Bind mount | Yes |
| `web/app/uploads/` | Media files | Bind mount | Yes |
| `web/app/themes/*/vendor/` | Theme PHP deps | Named volume | Yes |
| `web/app/themes/*/node_modules/` | Theme JS deps | Named volume | Yes |
| `web/wp/` | WordPress core | Not mounted | Yes |

---

## Environment Configuration

### Environment Variable Naming Convention

This project uses **custom variable names** for database configuration to maintain compatibility with specific hosting requirements while also defining standard WordPress constants.

#### Primary Convention: `WORDPRESS_*` Prefix

```env
# Database Configuration (Custom hosting convention)
WORDPRESS_DB_NAME='database_name'
WORDPRESS_DB_USER='database_user'
WORDPRESS_DB_PASS='database_password'
WORDPRESS_DB_HOST='mysql'
WORDPRESS_DB_PREFIX='wp_'

# Environment
WP_ENV='development'

# URLs (must include protocol)
WP_HOME='http://example.com'
WP_SITEURL="${WP_HOME}/wp"

# Traefik Configuration (domain only, NO protocol)
TRAEFIK_HOST='example.com'

# WordPress Salts (generate from roots.io/salts.html)
AUTH_KEY='unique-key-here'
SECURE_AUTH_KEY='unique-key-here'
LOGGED_IN_KEY='unique-key-here'
NONCE_KEY='unique-key-here'
AUTH_SALT='unique-salt-here'
SECURE_AUTH_SALT='unique-salt-here'
LOGGED_IN_SALT='unique-salt-here'
NONCE_SALT='unique-salt-here'
```

### Environment Variable Mapping Rules

1. **Database Variables**: 
   - Use `WORDPRESS_DB_*` prefix for all database-related variables
   - Map to standard WordPress constants in `application.php`
   - Include `WORDPRESS_DB_HOST` (even though Bedrock doesn't require it by default)

2. **URL Variables**:
   - `WP_HOME`: Full URL with protocol (e.g., `http://site.local`)
   - `WP_SITEURL`: Derived from `WP_HOME` using variable substitution
   - `TRAEFIK_HOST`: Domain only, **no protocol** (e.g., `site.local`)

3. **Environment Type**:
   - `WP_ENV`: Must be one of: `development`, `staging`, `production`, `local`
   - Determines which config file loads from `config/environments/`

### File: `.env.example`

Always maintain an up-to-date `.env.example` with:
- All required variables
- Placeholder values
- Comments explaining purpose
- Never include real credentials

---

## Database Configuration

### MySQL Authentication Convention

**Critical**: This project uses `mysql_native_password` authentication for MariaDB client compatibility.

#### MySQL User Creation Pattern

```sql
-- Create database
CREATE DATABASE IF NOT EXISTS dbname 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Create user with mysql_native_password
CREATE USER IF NOT EXISTS 'username'@'%' 
IDENTIFIED WITH mysql_native_password BY 'password';

-- Grant privileges
GRANT ALL PRIVILEGES ON dbname.* TO 'username'@'%';
FLUSH PRIVILEGES;
```

### WordPress Database Constants

The project defines **both custom and standard** WordPress database constants:

**File**: `config/application.php`

```php
// Custom constants (for hosting compatibility)
Config::define('WORDPRESS_DB_NAME', env('WORDPRESS_DB_NAME'));
Config::define('WORDPRESS_DB_USER', env('WORDPRESS_DB_USER'));
Config::define('WORDPRESS_DB_PASS', env('WORDPRESS_DB_PASS'));
Config::define('WORDPRESS_DB_HOST', env('WORDPRESS_DB_HOST') ?: 'localhost');
Config::define('WORDPRESS_DB_CHARSET', 'utf8mb4');
Config::define('WORDPRESS_DB_COLLATE', '');
$table_prefix = env('WORDPRESS_DB_PREFIX') ?: 'wp_';

// Standard WordPress constants (for WP-CLI and core compatibility)
Config::define('DB_NAME', Config::get('WORDPRESS_DB_NAME'));
Config::define('DB_USER', Config::get('WORDPRESS_DB_USER'));
Config::define('DB_PASSWORD', Config::get('WORDPRESS_DB_PASS'));
Config::define('DB_HOST', Config::get('WORDPRESS_DB_HOST'));
Config::define('DB_CHARSET', 'utf8mb4');
Config::define('DB_COLLATE', '');
```

### SSL/TLS Configuration

For local development, SSL certificate verification is disabled:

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

### WP-CLI Database Configuration

**File**: `wp-cli.yml`

```yaml
path: web/wp
server:
  docroot: web
db:
  flags: ["MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT"]
```

This prevents SSL handshake errors when WP-CLI connects to MySQL.

---

## Docker Configuration

### Container Naming Convention

```
[project]_[service]
```

Examples:
- `wp_mockecommerce` - WordPress/PHP-FPM container
- `wp_mockecommercetheme` - Vite development server
- `mysql` - MySQL database server
- `traefik` - Reverse proxy

### Docker Compose Service Structure

**File**: `docker-compose.yml`

```yaml
version: '3.8'

services:
  # WordPress + PHP-FPM + Nginx
  wp_mockecommerce:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: wp_mockecommerce
    restart: unless-stopped
    volumes:
      # Main application code (bind mount)
      - ./:/var/www/html
      # User uploads (bind mount for persistence)
      - ./web/app/uploads:/var/www/html/web/app/uploads
      # Application cache (bind mount for persistence)
      - ./web/app/cache:/var/www/html/web/app/cache
      # PHP configuration
      - ./docker/php/php.ini:/usr/local/etc/php/conf.d/custom.ini
      # Root vendor directory (bind mount for IDE access)
      - ./vendor:/var/www/html/vendor
      # Theme vendor (named volume for performance)
      - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
    environment:
      # Pass environment variables
      - WORDPRESS_DB_NAME=${WORDPRESS_DB_NAME:-wordpress}
      - WORDPRESS_DB_USER=${WORDPRESS_DB_USER:-wordpress}
      - WORDPRESS_DB_PASSWORD=${WORDPRESS_DB_PASS:-wordpress}
      - WORDPRESS_DB_HOST=${WORDPRESS_DB_HOST:-mysql}
      - WORDPRESS_DB_PASS=${WORDPRESS_DB_PASS:-wordpress}
      - WP_ENV=${WP_ENV:-development}
      - WP_HOME=${WP_HOME:-http://localhost}
      - WP_SITEURL=${WP_HOME}/wp
    labels:
      # Traefik routing
      - "traefik.enable=true"
      - "traefik.http.routers.aura-wp.rule=Host(`${TRAEFIK_HOST:-aura.local}`)"
      - "traefik.http.routers.aura-wp.entrypoints=web"
      - "traefik.http.services.aura-wp.loadbalancer.server.port=80"
    networks:
      - web
      - mysql
    depends_on:
      - aura-theme

  # Vite development server
  aura-theme:
    build:
      context: ./web/app/themes/aura-build-theme
      dockerfile: Dockerfile
    container_name: wp_mockecommercetheme
    restart: unless-stopped
    ports:
      - "5173:5173"
    volumes:
      - ./web/app/themes/aura-build-theme:/app
      - theme-node-modules:/app/node_modules
    environment:
      - NODE_ENV=${NODE_ENV:-development}
    command: npm run dev
    labels:
      - "traefik.enable=true"
      - "traefik.http.routers.aura-vite.rule=Host(`${TRAEFIK_HOST:-aura.local}`) && PathPrefix(`/@vite`) || PathPrefix(`/app/themes/sage/public/build/`)"
      - "traefik.http.routers.aura-vite.entrypoints=web"
      - "traefik.http.services.aura-vite.loadbalancer.server.port=5173"
    networks:
      - web

volumes:
  theme-node-modules:
  theme-vendor:

networks:
  web:
    external: true
  mysql:
    external: true
```

### Volume Mounting Strategy

#### Bind Mounts (Host ↔ Container)

Use for files that need to be:
- Edited from host (source code)
- Accessed by IDE (vendor directories)
- Persisted long-term (uploads, cache)

```yaml
volumes:
  - ./:/var/www/html                    # All application code
  - ./vendor:/var/www/html/vendor       # Root dependencies (IDE access)
  - ./web/app/uploads:/var/www/html/web/app/uploads
  - ./web/app/cache:/var/www/html/web/app/cache
```

#### Named Volumes (Docker-managed)

Use for:
- Performance-critical directories
- Large node_modules
- No need for host access

```yaml
volumes:
  - theme-node-modules:/app/node_modules
  - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
```

### Environment Variable Defaults

Always provide sensible defaults:

```yaml
environment:
  - VARIABLE=${ENV_VAR:-default_value}
```

This allows the container to start even without a `.env` file.

---

## Traefik Configuration

### Routing Rules

#### Host-based Routing

```yaml
labels:
  - "traefik.enable=true"
  - "traefik.http.routers.service-name.rule=Host(`${TRAEFIK_HOST}`)"
  - "traefik.http.routers.service-name.entrypoints=web"
  - "traefik.http.services.service-name.loadbalancer.server.port=80"
```

**Critical Rules**:
1. `TRAEFIK_HOST` must contain **domain only** (no protocol)
   - ✅ Correct: `mock-ecommerce.local`
   - ❌ Wrong: `http://mock-ecommerce.local`

2. Host rule format: `Host(\`domain\`)` with backticks

3. Internal port (80, 5173) vs external port (80, 443)

#### Path-based Routing (Vite HMR)

For Vite's hot module replacement:

```yaml
labels:
  - "traefik.http.routers.vite.rule=Host(`${TRAEFIK_HOST}`) && PathPrefix(`/@vite`) || PathPrefix(`/app/themes/sage/public/build/`)"
```

This ensures Vite's development server responds to HMR requests.

### Network Configuration

Services must be on the same network to communicate:

```yaml
networks:
  web:      # For Traefik communication
    external: true
  mysql:    # For database communication
    external: true
```

Create external networks once:

```bash
docker network create web
docker network create mysql
```

---

## WordPress Configuration

### Bedrock Configuration Structure

**File**: `config/application.php`

```php
<?php
use Roots\WPConfig\Config;
use function Env\env;

// Environment options for dotenv
Env\Env::$options = 31; // USE_ENV_ARRAY + CONVERT_* + STRIP_QUOTES

// Load .env files
$root_dir = dirname(__DIR__);
$webroot_dir = $root_dir . '/web';

if (file_exists($root_dir . '/.env')) {
    $env_files = file_exists($root_dir . '/.env.local')
        ? ['.env', '.env.local']
        : ['.env'];

    $repository = Dotenv\Repository\RepositoryBuilder::createWithNoAdapters()
        ->addAdapter(Dotenv\Repository\Adapter\EnvConstAdapter::class)
        ->addAdapter(Dotenv\Repository\Adapter\PutenvAdapter::class)
        ->immutable()
        ->make();

    $dotenv = Dotenv\Dotenv::create($repository, $root_dir, $env_files, false);
    $dotenv->load();

    // Require critical variables
    $dotenv->required(['WP_HOME', 'WP_SITEURL']);
    if (!env('DATABASE_URL')) {
        $dotenv->required(['WORDPRESS_DB_NAME', 'WORDPRESS_DB_USER', 'WORDPRESS_DB_PASS']);
    }
}

// Define environment
define('WP_ENV', env('WP_ENV') ?: 'production');

// Infer WP_ENVIRONMENT_TYPE
if (!env('WP_ENVIRONMENT_TYPE') && in_array(WP_ENV, ['production', 'staging', 'development', 'local'])) {
    Config::define('WP_ENVIRONMENT_TYPE', WP_ENV);
}

// URLs
Config::define('WP_HOME', env('WP_HOME'));
Config::define('WP_SITEURL', env('WP_SITEURL'));

// Custom content directory
Config::define('CONTENT_DIR', '/app');
Config::define('WP_CONTENT_DIR', $webroot_dir . Config::get('CONTENT_DIR'));
Config::define('WP_CONTENT_URL', Config::get('WP_HOME') . Config::get('CONTENT_DIR'));

// Database settings (as shown in Database Configuration section)
// ... (DB configuration from earlier)

// Security
Config::define('AUTOMATIC_UPDATER_DISABLED', true);
Config::define('DISALLOW_FILE_EDIT', true);
Config::define('DISALLOW_FILE_MODS', true);

// Performance
Config::define('WP_POST_REVISIONS', env('WP_POST_REVISIONS') ?? true);
Config::define('CONCATENATE_SCRIPTS', false);

// Load environment-specific config
$env_config = __DIR__ . '/environments/' . WP_ENV . '.php';
if (file_exists($env_config)) {
    require_once $env_config;
}

Config::apply();

// Bootstrap WordPress
if (!defined('ABSPATH')) {
    define('ABSPATH', $webroot_dir . '/wp/');
}
```

### Environment-Specific Configuration

**File**: `config/environments/development.php`

```php
<?php
use Roots\WPConfig\Config;

Config::define('SAVEQUERIES', true);
Config::define('WP_DEBUG', true);
Config::define('WP_DEBUG_DISPLAY', true);
Config::define('WP_DEBUG_LOG', true);
Config::define('SCRIPT_DEBUG', true);
ini_set('display_errors', '1');

// Enable development features
Config::define('WP_ENVIRONMENT_TYPE', 'local');
```

**File**: `config/environments/production.php`

```php
<?php
use Roots\WPConfig\Config;

Config::define('WP_DEBUG_DISPLAY', false);
Config::define('WP_DEBUG_LOG', false);
Config::define('SCRIPT_DEBUG', false);
ini_set('display_errors', '0');
```

### WordPress Core Location

WordPress core is installed via Composer to `web/wp/` and is **not** in the document root.

**File**: `web/wp-config.php`

```php
<?php
/**
 * Do not edit this file. Edit the config files found in the config/ dir instead.
 * This file is required in the root directory so WordPress can find it.
 * WP is hardcoded to look in its own directory or one directory up for wp-config.php.
 */
require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/application.php';
require_once ABSPATH . 'wp-settings.php';
```

---

## Theme Configuration

### Sage Theme Structure

Sage uses a modern development workflow with:
- **Blade** templating (Laravel)
- **Vite** for asset compilation
- **Acorn** for Laravel features

### Theme Dependencies

**File**: `web/app/themes/aura-build-theme/composer.json`

```json
{
  "name": "roots/sage",
  "type": "wordpress-theme",
  "require": {
    "php": ">=8.2",
    "roots/acorn": "^5.0"
  },
  "autoload": {
    "psr-4": {
      "App\\": "app/"
    }
  }
}
```

### Acorn Configuration

Acorn requires cache directories for Laravel features:

```
web/app/cache/acorn/framework/
├── cache/      # Cache storage
├── views/      # Compiled Blade views
└── sessions/   # Session storage
```

**Creating cache directories**:

```bash
mkdir -p web/app/cache/acorn/framework/{cache,views,sessions}
chown -R www-data:www-data web/app/cache
chmod -R 775 web/app/cache
```

### Vite Configuration

**File**: `web/app/themes/aura-build-theme/vite.config.js`

Key settings:
- Hot module replacement (HMR) on port 5173
- Proxy to WordPress container
- Asset manifest generation

The Vite dev server runs in a separate container for optimal performance.

### Theme Activation

Sage themes **must be activated** for Acorn to function:

```bash
wp theme activate aura-build-theme --allow-root
```

---

## Composer Dependencies

### Root `composer.json`

**File**: `composer.json`

```json
{
  "name": "roots/bedrock",
  "type": "project",
  "require": {
    "php": ">=8.1",
    "composer/installers": "^2.2",
    "vlucas/phpdotenv": "^5.5",
    "oscarotero/env": "^2.1",
    "roots/bedrock-autoloader": "^1.0",
    "roots/bedrock-disallow-indexing": "^2.0",
    "roots/wordpress": "^6.4",
    "roots/wp-config": "^1.0",
    "roots/wp-password-bcrypt": "^1.1",
    "wpackagist-plugin/*": "*"
  },
  "repositories": [
    {
      "type": "composer",
      "url": "https://wpackagist.org"
    }
  ],
  "extra": {
    "installer-paths": {
      "web/app/mu-plugins/{$name}/": ["type:wordpress-muplugin"],
      "web/app/plugins/{$name}/": ["type:wordpress-plugin"],
      "web/app/themes/{$name}/": ["type:wordpress-theme"]
    },
    "wordpress-install-dir": "web/wp"
  },
  "config": {
    "allow-plugins": {
      "composer/installers": true,
      "roots/wordpress-core-installer": true
    }
  }
}
```

### Plugin Installation via Composer

Install plugins from WordPress.org:

```bash
composer require wpackagist-plugin/plugin-name
```

Install premium plugins:

```bash
composer config repositories.plugin-name path /path/to/plugin
composer require vendor/plugin-name
```

---

## File Permissions

### User and Group IDs

**Critical**: Container and host users must align for proper file access.

**Dockerfile user configuration**:

```dockerfile
# Change www-data GID to match host (33) for proper volume permissions
RUN deluser --remove-home www-data 2>/dev/null || true && \
    addgroup -g 33 www-data && \
    adduser -D -u 82 -G www-data www-data
```

### Directory Permissions

```bash
# Application code
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html

# Uploads (writable)
chown -R www-data:www-data /var/www/html/web/app/uploads
chmod -R 775 /var/www/html/web/app/uploads

# Cache (writable)
chown -R www-data:www-data /var/www/html/web/app/cache
chmod -R 775 /var/www/html/web/app/cache
```

### Volume Mount Permissions

When using bind mounts, ensure host directories are accessible:

```bash
# On host (if needed)
sudo chown -R $USER:www-data vendor/
chmod -R 775 vendor/
```

---

## Volume Mounting Strategy

### Bind Mount Use Cases

**Purpose**: Host ↔ Container synchronization

Use when you need:
1. IDE access (e.g., `vendor/` for autocomplete)
2. Live code editing (application source)
3. Long-term persistence (uploads, logs)

**Example**:
```yaml
volumes:
  - ./:/var/www/html                      # Source code
  - ./vendor:/var/www/html/vendor         # Dependencies
  - ./web/app/uploads:/var/www/html/web/app/uploads  # Media
```

### Named Volume Use Cases

**Purpose**: Performance optimization

Use when you need:
1. Fast I/O (node_modules)
2. No host access required
3. Container-only data

**Example**:
```yaml
volumes:
  - theme-node-modules:/app/node_modules
  - theme-vendor:/var/www/html/web/app/themes/aura-build-theme/vendor
```

### Volume Initialization

If vendors are empty after container start, the startup script installs them:

**File**: `docker/startup.sh`

```bash
#!/bin/bash
set -e

# Check and install main dependencies
if [ ! -f "/var/www/html/vendor/autoload.php" ]; then
  echo "Installing main vendor dependencies..."
  cd /var/www/html && composer install --no-dev --optimize-autoloader --no-interaction
fi

# Check and install theme dependencies
if [ ! -f "/var/www/html/web/app/themes/aura-build-theme/vendor/autoload.php" ]; then
  echo "Installing theme vendor dependencies..."
  cd /var/www/html/web/app/themes/aura-build-theme && composer install --no-dev --optimize-autoloader --no-interaction
fi

# Continue with rest of startup...
```

---

## Startup Sequence

### Container Initialization Order

1. **Build Phase** (Dockerfile)
   - Install system dependencies
   - Install PHP extensions
   - Copy application files
   - Run initial composer install
   - Set permissions

2. **Runtime Phase** (startup.sh)
   - Check vendor dependencies
   - Wait for database connection
   - Start services (nginx, php-fpm)

### Database Connection Verification

**Critical**: Use direct MariaDB client instead of WP-CLI for health checks.

**Why**: WP-CLI's `wp db check` uses `mariadb-check` which has SSL/TLS issues in Alpine Linux.

**Pattern**:
```bash
until mariadb -h "${WORDPRESS_DB_HOST}" \
              -u "${WORDPRESS_DB_USER}" \
              -p"${WORDPRESS_DB_PASS}" \
              --skip-ssl \
              -e "SELECT 1" >/dev/null 2>&1; do
  echo "Database not ready, waiting..."
  sleep 2
done
```

### Process Management

Uses **supervisord** to manage multiple processes:

**File**: `docker/supervisor/supervisord.conf`

```ini
[supervisord]
nodaemon=true
user=root

[program:nginx]
command=/usr/sbin/nginx -g "daemon off;"
autostart=true
autorestart=true
stdout_logfile=/dev/stdout
stderr_logfile=/dev/stderr

[program:php-fpm]
command=/usr/local/sbin/php-fpm -F
autostart=true
autorestart=true
stdout_logfile=/dev/stdout
stderr_logfile=/dev/stderr
```

---

## Common Patterns

### Environment Variable Access

**In PHP** (via oscarotero/env):
```php
use function Env\env;

$value = env('VARIABLE_NAME');
$with_default = env('VARIABLE_NAME', 'default');
```

**In Shell Scripts**:
```bash
VALUE="${VARIABLE_NAME:-default}"
```

**In Docker Compose**:
```yaml
environment:
  - VARIABLE=${ENV_VAR:-default}
```

### WP-CLI Commands

Always use `--allow-root` in containers:

```bash
docker exec wp_mockecommerce wp option get siteurl --allow-root
docker exec wp_mockecommerce wp theme list --allow-root
docker exec wp_mockecommerce wp plugin activate plugin-name --allow-root
```

### Acorn Commands

Run from theme directory:

```bash
docker exec wp_mockecommerce sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn [command]'
```

Common commands:
```bash
# Clear cache
php vendor/bin/acorn optimize:clear

# ⚠️ WARNING: Do NOT use 'acorn optimize' - it has a memory leak bug
# See docs/ACORN_MEMORY_DEBUGGING.md for details
# Instead, use individual cache commands:
php vendor/bin/acorn config:cache
php vendor/bin/acorn view:cache
php vendor/bin/acorn route:cache

# List commands
php vendor/bin/acorn list
```

**Important**: Acorn 5.0.5 has a known memory leak in the `optimize` command that causes infinite recursion in the console output rendering system. Always use individual cache commands instead. See [ACORN_MEMORY_DEBUGGING.md](ACORN_MEMORY_DEBUGGING.md) for full details.

### Container Rebuilding

When to rebuild:
- Dockerfile changes
- System dependencies added
- PHP extensions changed

```bash
docker compose build --no-cache service-name
docker compose up -d --force-recreate service-name
```

When to restart only:
- Environment variable changes
- Code changes (bind mounts)
- Configuration file changes

```bash
docker compose restart service-name
```

---

## Security Considerations

### Secrets Management

**Never commit**:
- `.env` file
- Database credentials
- API keys
- Salts/secrets

**Always commit**:
- `.env.example` (with placeholders)
- Documentation of required variables

### WordPress Hardening

**File**: `config/application.php`

```php
// Disable file editing from admin
Config::define('DISALLOW_FILE_EDIT', true);

// Disable plugin/theme installation from admin
Config::define('DISALLOW_FILE_MODS', true);

// Disable automatic updates
Config::define('AUTOMATIC_UPDATER_DISABLED', true);

// Limit post revisions
Config::define('WP_POST_REVISIONS', 10);
```

### Docker Security

1. **Non-root user**: Run PHP-FPM as `www-data`
2. **Read-only mounts**: Where possible
3. **Minimal base image**: Alpine Linux
4. **No exposed ports**: Except via Traefik

### SSL/TLS in Production

For production, enable HTTPS in Traefik:

```yaml
labels:
  - "traefik.http.routers.service-secure.rule=Host(`${TRAEFIK_HOST}`)"
  - "traefik.http.routers.service-secure.entrypoints=websecure"
  - "traefik.http.routers.service-secure.tls=true"
  - "traefik.http.routers.service-secure.tls.certresolver=letsencrypt"
```

---

## Troubleshooting Quick Reference

### Database Connection Issues

**Symptoms**: "Database not ready, waiting..." loops

**Solutions**:
1. Check MySQL is running: `docker ps | grep mysql`
2. Verify credentials in `.env`
3. Flush MySQL hosts: `docker exec mysql mysqladmin -uroot -p[password] flush-hosts`
4. Check authentication plugin: Must be `mysql_native_password`

### 404 Errors

**Symptoms**: All pages return 404

**Solutions**:
1. Verify `TRAEFIK_HOST` has no protocol
2. Check Traefik labels are correct
3. Ensure networks are connected
4. Verify WordPress is installed: `wp core is-installed --allow-root`

### Theme Not Working

**Symptoms**: White screen, errors

**Solutions**:
1. Activate theme: `wp theme activate theme-name --allow-root`
2. Create Acorn cache directories
3. Check Vite dev server is running: `docker logs wp_mockecommercetheme`
4. Verify theme vendor dependencies exist

### Permission Errors

**Symptoms**: Can't write files, upload media

**Solutions**:
1. Fix ownership: `chown -R www-data:www-data /var/www/html/web/app/uploads`
2. Fix permissions: `chmod -R 775 /var/www/html/web/app/uploads`
3. Check host user alignment with container user

---

## Checklist for New Projects

Use this checklist when setting up a new project based on these conventions:

### Initial Setup
- [ ] Copy `.env.example` to `.env`
- [ ] Update `WORDPRESS_DB_*` variables
- [ ] Set `WP_HOME` with protocol
- [ ] Set `TRAEFIK_HOST` without protocol
- [ ] Generate WordPress salts from roots.io/salts.html
- [ ] Create external Docker networks (`web`, `mysql`)

### Database Setup
- [ ] Create database with utf8mb4 charset
- [ ] Create user with `mysql_native_password`
- [ ] Grant appropriate privileges
- [ ] Test connection from container

### Container Configuration
- [ ] Update container names in `docker-compose.yml`
- [ ] Update Traefik host labels
- [ ] Configure volume mounts (bind vs named)
- [ ] Set environment variables with defaults
- [ ] Build containers: `docker compose build`
- [ ] Start containers: `docker compose up -d`

### WordPress Installation
- [ ] Verify database connection in logs
- [ ] Install WordPress: `wp core install`
- [ ] Activate Sage theme
- [ ] Create Acorn cache directories
- [ ] Verify site loads at configured URL

### Theme Setup
- [ ] Ensure Vite dev server is running
- [ ] Check Acorn is working
- [ ] Verify assets are loading
- [ ] Test HMR functionality

### Documentation
- [ ] Update README.md with project-specific info
- [ ] Document custom plugins/dependencies
- [ ] Note any deviations from conventions
- [ ] Add deployment instructions

---

## Additional Resources

### Related Documentation
- `TROUBLESHOOTING_DATABASE_CONNECTION.md` - Detailed troubleshooting guide
- `VENDOR_VOLUME_BINDING_GUIDE.md` - Volume mounting strategies
- `README.md` - Project-specific documentation

### External References
- [Roots Bedrock](https://roots.io/bedrock/) - WordPress boilerplate
- [Roots Sage](https://roots.io/sage/) - WordPress starter theme
- [Roots Acorn](https://roots.io/acorn/) - Laravel framework for WordPress
- [Traefik Documentation](https://doc.traefik.io/traefik/) - Reverse proxy
- [Docker Compose Documentation](https://docs.docker.com/compose/) - Container orchestration

---

## Maintenance Notes

### Keeping Conventions Updated

This document should be updated when:
- Major architectural changes occur
- New patterns are established
- Dependencies are upgraded
- Issues are discovered and resolved

### Version History

- **2025-10-19**: Initial documentation of established conventions
  - Database configuration patterns
  - Docker and Traefik setup
  - Roots stack integration
  - Volume mounting strategies
  - Startup sequences

---

## Contributing

When suggesting changes to these conventions:
1. Explain the problem being solved
2. Provide specific examples
3. Consider backward compatibility
4. Update related documentation
5. Test thoroughly in development

---

**End of Document**
