# Docker Setup for Aura WordPress Template

This setup includes Docker configuration for both the WordPress Bedrock application and the Vite-based theme builder, integrated with your existing Traefik reverse proxy and MySQL database.

## Prerequisites

- Docker and Docker Compose installed
- Existing Traefik instance running on the `web` network
- Existing MySQL container running and accessible

## Architecture

- **WordPress Container**: PHP-FPM + Nginx serving the Bedrock application
- **Theme Builder Container**: Node.js running Vite dev server for hot module reloading
- **Traefik Integration**: Routes traffic to the WordPress container
- **MySQL**: Uses your existing MySQL container

## Setup Instructions

### 1. Configure Environment Variables

Copy the example environment file:

```bash
cp .env.docker .env
```

Edit `.env` and update the following:

- `DB_HOST`: Set to your MySQL container name (e.g., `mysql`, `db`, `mariadb`)
- `DB_NAME`, `DB_USER`, `DB_PASSWORD`: Match your existing MySQL credentials
- `TRAEFIK_HOST`: Set your desired domain (e.g., `aura.local`, `aura.example.com`)
- `WP_HOME`: Update to match your Traefik host
- Generate new WordPress salts from https://roots.io/salts.html

### 2. Update Local Hosts (for local development)

If using a `.local` domain, add it to your `/etc/hosts` file:

```bash
echo "127.0.0.1 aura.local" | sudo tee -a /etc/hosts
```

### 3. Ensure Network Exists

Make sure the `web` network exists (should already exist if Traefik is running):

```bash
docker network ls | grep web
```

If not, create it:

```bash
docker network create web
```

### 4. Build and Start Containers

```bash
docker-compose build
docker-compose up -d
```

### 5. Install WordPress

Visit your configured domain (e.g., http://aura.local) and complete the WordPress installation.

## Container Management

### View Logs

```bash
# All containers
docker-compose logs -f

# WordPress only
docker-compose logs -f wordpress

# Theme builder only
docker-compose logs -f theme-builder
```

### Stop Containers

```bash
docker-compose down
```

### Restart Containers

```bash
docker-compose restart
```

### Rebuild After Changes

```bash
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

## Theme Development

The theme builder container runs Vite in development mode with hot module reloading:

- Vite dev server runs on port 5173 inside the container
- Changes to theme files are automatically detected and rebuilt
- Browser will automatically refresh when changes are detected

To build for production:

```bash
docker-compose exec theme-builder npm run build
```

## Connecting to Existing MySQL Container

The WordPress container needs to connect to your existing MySQL container. Make sure:

1. The MySQL container is on the same Docker network (`web`)
2. The `DB_HOST` in `.env` matches your MySQL container name
3. The database specified in `DB_NAME` exists in MySQL

To check your MySQL container name:

```bash
docker ps | grep mysql
```

If your MySQL container is not on the `web` network, add it:

```bash
docker network connect web <mysql-container-name>
```

## Traefik Configuration

The `docker-compose.yml` includes Traefik labels for HTTP routing. For HTTPS:

1. Uncomment the HTTPS labels in `docker-compose.yml`
2. Ensure your Traefik instance has a certificate resolver configured
3. Update the `certresolver` name if different from `letsencrypt`

## File Permissions

The WordPress container runs as `www-data` user. If you encounter permission issues:

```bash
# On host machine
sudo chown -R $USER:www-data web/app/uploads
sudo chmod -R 775 web/app/uploads
```

## Troubleshooting

### Can't connect to database

- Verify MySQL container is running: `docker ps`
- Check if containers are on the same network: `docker network inspect web`
- Verify credentials in `.env` file
- Check MySQL logs: `docker logs <mysql-container-name>`

### Traefik not routing traffic

- Verify Traefik is running: `docker ps | grep traefik`
- Check Traefik logs: `docker logs <traefik-container-name>`
- Ensure `TRAEFIK_HOST` matches your routing rule
- Verify containers are on the `web` network

### Theme not building

- Check theme-builder logs: `docker-compose logs theme-builder`
- Ensure Node.js dependencies are installed
- Try rebuilding: `docker-compose build theme-builder`

### Permission denied errors

- Check file ownership: `ls -la web/app/uploads`
- Ensure www-data has write permissions
- Run permission fix commands above

## Development Workflow

### Development Setup (Current)

1. Make changes to PHP/WordPress files - changes are reflected immediately (volume mounted)
2. Make changes to theme files - Vite hot-reloads automatically via the theme-builder container
3. Commit changes to Git as normal
4. Theme assets are built in real-time by the `theme-builder` container running `npm run dev`

### Theme Development Commands

```bash
# View theme builder logs (Vite dev server)
docker compose logs -f theme-builder

# Restart theme builder
docker compose restart theme-builder

# Build theme assets manually for testing
docker compose exec theme-builder npm run build

# Install new npm packages
docker compose exec theme-builder npm install <package-name>

# Run theme PHP commands
docker exec aura-wp wp --allow-root --path=/var/www/html/web/wp theme list
```

### WordPress CLI Commands

```bash
# List all themes
docker exec aura-wp wp --allow-root theme list

# Activate a theme
docker exec aura-wp wp --allow-root theme activate aura-build-theme

# List plugins
docker exec aura-wp wp --allow-root plugin list

# Install and activate a plugin
docker exec aura-wp wp --allow-root plugin install <plugin-name> --activate

# Run database migrations
docker exec aura-wp wp --allow-root db check

# Clear WordPress cache
docker exec aura-wp wp --allow-root cache flush

# Search and replace in database
docker exec aura-wp wp --allow-root search-replace 'old-url' 'new-url' --dry-run
```

### Building for Production

When you're ready to deploy, the production build will:

1. Install all npm dependencies fresh
2. Run `npm run build` to compile optimized theme assets
3. Install all Composer dependencies (root and theme)
4. Copy compiled assets into the final image
5. Set proper permissions

No separate build step needed - just use `Dockerfile.production`!

## Development Workflow

1. Make changes to PHP/WordPress files - changes are reflected immediately (volume mounted)
2. Make changes to theme files - Vite hot-reloads automatically
3. Commit changes to Git as normal
4. For production, build theme assets: `docker-compose exec theme-builder npm run build`

## Production Considerations

For production deployment:

### Using the Production Dockerfile

The repository includes two Dockerfiles:

- **`Dockerfile`** - Development setup with volume mounts for live editing
- **`Dockerfile.production`** - Production-optimized build with compiled theme assets

#### Building for Production

```bash
# Build production image with compiled theme assets
docker build -f Dockerfile.production -t aura-wp:production .

# Or use with docker-compose by overriding the build context
docker compose -f docker-compose.prod.yml build
```

#### Production Build Process

The production Dockerfile performs these steps:

1. **Stage 1 - Theme Builder**:
   - Installs Node.js dependencies (`npm install`)
   - Runs `npm run build` to compile Vite assets
   - Generates optimized CSS and JS bundles

2. **Stage 2 - WordPress Container**:
   - Installs PHP dependencies via Composer (root level)
   - Installs theme PHP dependencies via Composer
   - Copies pre-built theme assets from Stage 1
   - Configures PHP, Nginx, and Supervisor

#### Production Checklist

1. Set `WP_ENV='production'` in `.env`
2. Use strong, unique WordPress salts (generate from https://roots.io/salts.html)
3. Build theme assets: The production Dockerfile handles this automatically
4. Use Docker secrets for sensitive credentials instead of environment variables
5. Enable HTTPS through Traefik (uncomment HTTPS labels in `docker-compose.yml`)
6. Set up proper backup strategy for uploads and database
7. Configure log rotation for application logs
8. Use a separate optimized Dockerfile without dev dependencies (use `Dockerfile.production`)
9. Consider using a CDN for static assets
10. Set up monitoring and health checks

#### Production Docker Compose

Create a `docker-compose.prod.yml`:

```yaml
version: '3.8'

services:
  wordpress:
    build:
      context: .
      dockerfile: Dockerfile.production
    container_name: aura-wp-prod
    restart: always
    volumes:
      - ./web/app/uploads:/var/www/html/web/app/uploads
      # No source code volumes - everything is baked into the image
    environment:
      - DB_NAME=${DB_NAME}
      - DB_USER=${DB_USER}
      - DB_PASSWORD=${DB_PASSWORD}
      - DB_HOST=${DB_HOST}
      - WP_ENV=production
      - WP_HOME=${WP_HOME}
      - WP_SITEURL=${WP_HOME}/wp
    labels:
      - "traefik.enable=true"
      - "traefik.http.routers.aura-wp.rule=Host(`${TRAEFIK_HOST}`)"
      - "traefik.http.routers.aura-wp.entrypoints=websecure"
      - "traefik.http.routers.aura-wp.tls=true"
      - "traefik.http.routers.aura-wp.tls.certresolver=letsencrypt"
      - "traefik.http.services.aura-wp.loadbalancer.server.port=80"
    networks:
      - web

networks:
  web:
    external: true
```

Deploy with:

```bash
docker compose -f docker-compose.prod.yml up -d
```

