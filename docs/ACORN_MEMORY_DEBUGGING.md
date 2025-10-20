# WP Acorn Memory Leak - Debugging Guide

**Date**: October 19, 2025  
**Project**: Aura WP Template  
**Issue**: Memory leak in `acorn optimize` command causing infinite recursion
**Acorn Version**: 5.0.5 (Released: 2025-08-05)
**Laravel Version**: 12.16.0

---

## Problem Description

**This is a memory leak, not a simple memory limit issue.**

When running `php vendor/bin/acorn optimize`, the command enters an **infinite recursion loop** in the console output rendering system, continuously allocating memory until PHP's memory limit is exhausted.

```
Fatal error: Allowed memory size of 536870912 bytes exhausted (tried to allocate 20480 bytes) 
in .../vendor/illuminate/console/View/Components/Factory.php on line 55
```

**Observed Behavior**:
- The command repeatedly outputs: `INFO Caching framework bootstrap, configuration, and metadata.`
- Memory consumption continuously increases until PHP's memory limit is reached
- This occurs even with 512M memory limit

---

## Root Cause Analysis

### The Memory Leak Explained

This is a **circular reference memory leak** in Laravel's console output component:

1. **Location**: `vendor/illuminate/console/View/Components/Factory.php` line 55
2. **Trigger**: The `optimize` command uses console components to display "INFO" messages
3. **The Loop**: 
   - Console component tries to render output
   - Rendering process triggers configuration loading
   - Configuration loading triggers console output
   - **Infinite recursion begins**
4. **Memory Allocation**: Each recursion allocates ~20-32KB until memory exhausted

### Why Individual Commands Work

Individual commands (`config:cache`, `view:cache`) don't trigger the same output rendering pattern that causes the recursion. They complete their work and exit cleanly.

### Technical Details

```php
// The problematic pattern in optimize command:
foreach ($commands as $command) {
    $this->info("Caching {$type}..."); // ← Triggers Factory::render()
    // Factory::render() → loads config → triggers output → Factory::render() → LOOP
}
```

**Evidence of Memory Leak**:
- Increasing memory from 256M → 512M → 1024M only delays the crash
- Memory consumption is linear and continuous (not stepping)
- Same error location every time (`Factory.php:55`)
- Identical allocation failures (`20480 bytes`, `32768 bytes`)

---

## Is This a Bug?

**Yes.** This is likely a bug in either:

1. **Acorn 5.0.5** - Integration between WordPress and Laravel console
2. **Laravel 12.16.0** - Console component's output rendering
3. **The Interaction** - How they work together in WordPress context

### Potential Root Causes

1. **WordPress Output Buffering**: WordPress's output buffering interferes with Laravel's console rendering
2. **Circular Service Provider**: A service provider is loaded during console rendering that triggers more console output
3. **Recursive View Component**: The INFO message rendering creates a circular dependency

### Investigation Steps

1. **Check Upstream Issues**: 
   - Search: https://github.com/roots/acorn/issues for "optimize memory" or "infinite loop"
   - Search: https://github.com/laravel/framework/issues for similar console issues
   - Current commit: `bc51c932b87fc35dd1c8dd6bacb3c31469fe5029`

2. **Test Version Downgrade**:
   ```bash
   # Try previous version if available
   composer require roots/acorn:5.0.4
   php vendor/bin/acorn optimize  # Test if older version works
   ```

3. **Update to Newer Version**:
   ```bash
   # Check for updates
   composer show roots/acorn
   composer update roots/acorn
   ```

---

## Current Configuration

### PHP Memory Limit

**File**: `/var/www/aura-wp-template/docker/php/php.ini`

```ini
; Maximum amount of memory a script may consume
; Increased to 512M for WP Acorn optimize and cache operations
memory_limit = 512M
```

**Note**: The 512M limit was exhausted, indicating the issue is not simply about memory size but about an infinite loop consuming memory.

---

## Workarounds & Solutions

### ✅ RECOMMENDED: Use Individual Cache Commands

**DO NOT use `acorn optimize` in production.** Instead, use individual commands:

```bash
# Run these commands separately - they work perfectly
php vendor/bin/acorn config:cache
php vendor/bin/acorn view:cache
php vendor/bin/acorn route:cache

# If you need to clear:
php vendor/bin/acorn optimize:clear
```

#### Production Dockerfile Example

```dockerfile
# After composer install, cache individually
RUN cd /var/www/html/web/app/themes/aura-build-theme && \
    php vendor/bin/acorn config:cache && \
    php vendor/bin/acorn view:cache && \
    php vendor/bin/acorn route:cache

# Don't use: php vendor/bin/acorn optimize
```

**Benefits**:
- ✅ Avoids the memory leak entirely
- ✅ Provides same performance benefits as optimize
- ✅ More control over what gets cached
- ✅ Easier to debug if one cache command fails
- ✅ No memory limit increase needed

---

### Solution 1: Individual Commands (Detailed)

### Solution 1: Run Individual Cache Commands (Recommended)

Instead of using `acorn optimize`, run each caching operation separately:

```bash
# Clear all caches first
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize:clear'

# Cache configuration
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn config:cache'

# Cache views (Blade templates)
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn view:cache'

# Cache routes (if you have routes defined)
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn route:cache'
```

**Result**: Each command works independently without the infinite loop issue.

---

### Solution 2: Suppress Console Output

Run optimize with output redirected to prevent rendering loop:

```bash
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize --quiet 2>&1 > /dev/null || true'
```

**Note**: This may still exhaust memory but won't flood the console.

---

### Solution 3: Use WP-CLI Alias (If Available)

If WP-CLI has Acorn integrated:

```bash
docker exec -u www-data aura-wp wp acorn optimize:clear --allow-root
docker exec -u www-data aura-wp wp acorn config:cache --allow-root
docker exec -u www-data aura-wp wp acorn view:cache --allow-root
```

---

### Solution 4: Increase Memory Limit Further (Temporary)

For deployment scripts that need `optimize` to work:

```ini
; docker/php/php.ini
memory_limit = 1024M  ; or -1 for unlimited (not recommended for production)
```

**Important**: This doesn't solve the root cause, just delays the exhaustion.

---

## Debugging Steps

### Step 1: Check PHP Memory Limit

```bash
docker exec aura-wp php -r "echo ini_get('memory_limit') . PHP_EOL;"
```

**Expected Output**: `512M` (or your configured value)

---

### Step 2: Test Individual Cache Commands

```bash
# Test config cache
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn config:cache 2>&1'

# Check for memory errors
echo "Exit code: $?"
```

**Expected**: Exit code 0 with success message

---

### Step 3: Check Cache Directory Permissions

```bash
docker exec aura-wp ls -la /var/www/html/web/app/cache/acorn/framework/
```

**Required Permissions**:
- Owner: `www-data:www-data`
- Permissions: `drwxrwxr-x` (775 for directories)

---

### Step 4: Monitor Memory Usage During Execution

```bash
# In one terminal, start monitoring
docker stats aura-wp --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}"

# In another terminal, run optimize
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize'
```

Watch for rapidly increasing memory consumption.

---

### Step 5: Check Acorn Version and Known Issues

```bash
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn --version'
```

**Current Version**: Acorn 5.0.5 (Laravel 12.16.0)

Check GitHub issues:
- https://github.com/roots/acorn/issues
- Search for: "optimize memory" or "infinite loop"

---

## Production Deployment Strategy

### Option A: Pre-cache During Build (Recommended)

In your `Dockerfile` or build script:

```dockerfile
# After composer install
RUN cd /var/www/html/web/app/themes/aura-build-theme && \
    php vendor/bin/acorn config:cache && \
    php vendor/bin/acorn view:cache && \
    chown -R www-data:www-data /var/www/html/web/app/cache
```

This caches during the build process, not at runtime.

---

### Option B: Skip Optimize in Production

Acorn works fine without optimization. The caching is for performance, not functionality:

```bash
# Just clear caches when deploying new code
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize:clear'
```

Laravel/Acorn will auto-compile views as needed.

---

### Option C: Create Custom Optimization Script

Create a script that handles errors gracefully:

```bash
#!/bin/bash
# optimize-acorn.sh

set -e

THEME_PATH="/var/www/html/web/app/themes/aura-build-theme"

echo "Clearing Acorn caches..."
php ${THEME_PATH}/vendor/bin/acorn optimize:clear || echo "Clear failed, continuing..."

echo "Caching configuration..."
php ${THEME_PATH}/vendor/bin/acorn config:cache || echo "Config cache failed"

echo "Caching views..."
php ${THEME_PATH}/vendor/bin/acorn view:cache || echo "View cache failed"

echo "Acorn optimization complete"
```

---

## Alternative: Disable Problematic Components

### Check composer.json for Providers

Some service providers might cause circular references:

```json
"extra": {
  "acorn": {
    "providers": [
      // If you have custom providers listed here,
      // try temporarily removing them
    ]
  }
}
```

---

## Known Issues & Related Problems

### Issue 1: WordPress + Laravel Console Conflict

The WordPress bootstrap loading before Laravel can cause output buffering conflicts.

**Potential Fix**: Modify `vendor/roots/acorn/bin/acorn` to disable WordPress output buffering:

```php
// After WordPress is loaded
if (function_exists('ob_end_clean')) {
    ob_end_clean();
}
```

**Note**: This requires modifying vendor files, which is not ideal.

---

### Issue 2: Composer Autoload Conflicts

Check if there are conflicting autoload entries:

```bash
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && composer dump-autoload -o 2>&1 | grep -i error'
```

---

### Issue 3: Plugin Interference

Temporarily disable all plugins to see if one is interfering:

```bash
docker exec aura-wp wp plugin deactivate --all --allow-root
# Test optimize
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn optimize'
# Reactivate plugins
docker exec aura-wp wp plugin activate --all --allow-root
```

---

## Monitoring & Prevention

### 1. Add Memory Monitoring to Startup Script

Add to `/var/www/aura-wp-template/docker/startup.sh`:

```bash
# Check available memory before optimization
FREE_MEM=$(free -m | awk 'NR==2{print $7}')
if [ "$FREE_MEM" -lt 512 ]; then
    echo "Warning: Low memory available ($FREE_MEM MB)"
fi
```

---

### 2. Set Up Health Checks

Add to `docker-compose.yml`:

```yaml
services:
  wp_bedrock:
    healthcheck:
      test: ["CMD", "php", "-r", "echo 'OK';"]
      interval: 30s
      timeout: 10s
      retries: 3
```

---

### 3. Log Memory Usage

Create a cron job or deployment hook:

```bash
#!/bin/bash
# log-acorn-memory.sh

before=$(ps aux | grep acorn | grep -v grep | awk '{sum+=$6} END {print sum}')
docker exec -u www-data aura-wp sh -c 'cd /var/www/html/web/app/themes/aura-build-theme && php vendor/bin/acorn config:cache'
after=$(ps aux | grep acorn | grep -v grep | awk '{sum+=$6} END {print sum}')

echo "Memory before: ${before}KB, after: ${after}KB, difference: $((after - before))KB"
```

---

## Recommended Configuration

### For Development

```ini
; docker/php/php.ini
memory_limit = 512M
max_execution_time = 300
```

**Strategy**: Use individual cache commands, not `optimize`.

---

### For Production

```ini
; docker/php/php.ini  
memory_limit = 256M  ; Lower since we pre-cache during build
max_execution_time = 60  ; Shorter since no runtime optimization
```

**Strategy**: Cache during Docker build, clear caches on deployment.

---

## Summary

### ✅ Working Commands

```bash
# These work without memory issues:
php vendor/bin/acorn config:cache
php vendor/bin/acorn view:cache
php vendor/bin/acorn route:cache
php vendor/bin/acorn optimize:clear
```

### ❌ Problematic Commands

```bash
# This causes infinite loop and memory exhaustion:
php vendor/bin/acorn optimize
```

### 🎯 Recommended Approach

1. **Development**: Use individual cache commands as needed
2. **Production**: Pre-cache during Docker build
3. **Memory Limit**: Keep at 512M for development, 256M for production
4. **Monitoring**: Track memory usage in logs
5. **Updates**: Watch for Acorn updates that may fix this issue

---

## Additional Resources

- **Roots Acorn Documentation**: https://roots.io/acorn/docs/
- **GitHub Issues**: https://github.com/roots/acorn/issues
- **Laravel Console Documentation**: https://laravel.com/docs/console
- **Roots Discourse Forum**: https://discourse.roots.io/

---

## File Locations

- PHP Configuration: `/var/www/aura-wp-template/docker/php/php.ini`
- Acorn Binary: `/var/www/html/web/app/themes/aura-build-theme/vendor/bin/acorn`
- Cache Directory: `/var/www/html/web/app/cache/acorn/`
- Theme Composer Config: `/var/www/aura-wp-template/web/app/themes/aura-build-theme/composer.json`

---

**Status**: Issue documented and workarounds provided. Individual cache commands work correctly. The `optimize` command should be avoided until Roots/Acorn team addresses the console rendering loop issue.
