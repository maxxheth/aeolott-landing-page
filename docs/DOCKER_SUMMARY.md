# Docker Setup Summary

## What Was Created

### Development Setup

**Main Dockerfile** (`Dockerfile`)
- PHP 8.3-FPM with Alpine Linux
- Nginx web server
- Supervisor to manage PHP-FPM + Nginx processes
- WP-CLI for command-line WordPress management
- Composer for PHP dependency management
- All required PHP extensions (GD, MySQL, Imagick, etc.)
- Installs Composer dependencies for both root and theme

### Production Setup

**Production Dockerfile** (`Dockerfile.production`)
- Multi-stage build for optimized image size
- **Stage 1**: Node.js builder that compiles theme assets
  - Runs `npm install` to install dependencies
  - Runs `npm run build` to compile Vite assets
  - Generates production-ready CSS/JS bundles
- **Stage 2**: WordPress container with pre-built assets
  - Same PHP/Nginx setup as development
  - Installs Composer dependencies
  - Copies compiled theme assets from Stage 1

### Docker Compose Setup

**docker-compose.yml**
- **wordpress service**: Main WordPress/PHP/Nginx container
  - Volume mounts for live development
  - Connected to Traefik via `web` network
  - Labeled for Traefik routing
- **theme-builder service**: Vite development server
  - Runs `npm run dev` for hot module reloading
  - Watches theme files for changes
  - Named volume for node_modules

### Configuration Files

1. **docker/php/php.ini** - PHP runtime configuration
2. **docker/php/php-fpm.conf** - PHP-FPM process manager
3. **docker/nginx/nginx.conf** - Main Nginx config
4. **docker/nginx/default.conf** - WordPress-specific Nginx rules
5. **docker/supervisor/supervisord.conf** - Process manager config
6. **.dockerignore** - Excludes unnecessary files from builds
7. **.env** - Environment configuration (created from .env.docker)

### Theme Dockerfile

**web/app/themes/aura-build-theme/Dockerfile**
- Node.js 20 Alpine
- Runs Vite dev server on port 5173
- Hot module reloading for theme development

## Build Process

### Development (Current Setup)

```bash
# Build containers
docker compose build

# Start services
docker compose up -d

# View logs
docker compose logs -f
```

**What happens:**
1. WordPress container builds with PHP dependencies
2. Theme builder container starts Vite dev server
3. Theme assets are compiled on-the-fly
4. Changes to theme files trigger automatic rebuilds

### Production Deployment

```bash
# Build production image
docker build -f Dockerfile.production -t aura-wp:production .

# Or use docker compose
docker compose -f docker-compose.prod.yml up -d
```

**What happens:**
1. **Theme Build Stage**: 
   - Copies `package.json` and `package-lock.json`
   - Runs `npm install` (or `npm ci` if lockfile exists)
   - Copies all theme source files
   - Runs `npm run build` - compiles Vite assets to `/theme/public/`
   
2. **WordPress Build Stage**:
   - Installs PHP, Nginx, Supervisor
   - Installs PHP extensions
   - Adds Composer and WP-CLI
   - Copies WordPress application files
   - Runs `composer install` in root directory
   - Runs `composer install` in theme directory
   - **Copies compiled assets from Stage 1 to `/var/www/html/web/app/themes/aura-build-theme/public/`**
   - Sets proper file permissions

## Key Features

✅ **Dual Setup**: Separate Dockerfiles for development and production
✅ **Theme Compilation**: Production build automatically compiles Vite assets
✅ **Composer Integration**: Installs PHP dependencies at both root and theme level
✅ **Hot Reloading**: Development mode has live Vite server for instant updates
✅ **Traefik Integration**: Pre-configured labels for reverse proxy routing
✅ **WP-CLI**: Command-line WordPress management included
✅ **Optimized**: Multi-stage builds keep production images lean

## Dependencies Installed

### WordPress Container (Production Build)
- **Root Level**: `composer install` runs for Bedrock core dependencies
- **Theme Level**: `composer install` runs for theme-specific PHP packages
- **Theme Assets**: Pre-compiled from build stage (no npm in final image)

### Theme Builder (Development Only)
- **npm packages**: All devDependencies from `package.json`
  - @roots/vite-plugin
  - @tailwindcss/vite
  - laravel-vite-plugin
  - tailwindcss
  - vite

## File Locations in Container

```
/var/www/html/                              # WordPress root
├── web/
│   ├── wp/                                 # WordPress core
│   ├── app/
│   │   ├── themes/
│   │   │   └── aura-build-theme/
│   │   │       ├── public/                 # Compiled assets (production)
│   │   │       │   └── build/              # Vite build output
│   │   │       ├── resources/              # Source files
│   │   │       ├── app/                    # PHP theme code
│   │   │       └── vendor/                 # Theme PHP dependencies
│   │   ├── plugins/
│   │   └── uploads/                        # User uploads (volume mounted)
│   └── index.php
├── vendor/                                 # Root PHP dependencies
└── config/                                 # Bedrock config
```

## Network Topology

```
┌─────────────────┐
│    Traefik      │ (existing, on 'web' network)
│   Port 80/443   │
└────────┬────────┘
         │
         │ web network
         │
         ├──────────────┐
         │              │
┌────────▼────────┐ ┌──▼──────────────┐
│   aura-wp       │ │ aura-theme-     │
│   (WordPress)   │ │ builder (Vite)  │
│                 │ │                 │
│ nginx:80        │ │ (dev server)    │
│ php-fpm:9000    │ │                 │
└────────┬────────┘ └─────────────────┘
         │
         │ web network
         │
┌────────▼────────┐
│     MySQL       │ (existing, connected to 'web' network)
│   Port 3306     │
└─────────────────┘
```

## Next Steps

1. **For Development**: You're all set! Just use `docker compose up -d`
2. **For Production**: Use `Dockerfile.production` when deploying
3. **Theme Updates**: Edit theme files and see changes instantly via Vite HMR
4. **Database**: Already connected to your existing MySQL container
5. **SSL**: Uncomment HTTPS labels in docker-compose.yml when ready

## Commands Quick Reference

```bash
# Development
docker compose up -d                        # Start all services
docker compose logs -f wordpress            # View WordPress logs
docker compose logs -f theme-builder        # View Vite dev server logs
docker exec aura-wp wp --allow-root ...     # Run WP-CLI commands

# Production
docker build -f Dockerfile.production -t aura-wp:prod .
docker run -d --name aura-wp-prod aura-wp:prod

# Theme development
docker compose exec theme-builder npm install package-name
docker compose exec theme-builder npm run build
```
