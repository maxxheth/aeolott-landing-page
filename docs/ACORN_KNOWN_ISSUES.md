# WP Acorn Known Issues

**Last Updated**: October 19, 2025  
**Acorn Version**: 5.0.5 (latest stable)  
**Laravel Version**: 12.16.0

---

## Critical Issue: `acorn optimize` Memory Leak

### Summary

The `acorn optimize` command has a memory leak that causes infinite recursion in the console output rendering system. This is **not a configuration issue** - it's a bug in how Acorn 5.0.5 integrates Laravel 12's console components with WordPress.

### Symptoms

- Command outputs: `INFO Caching framework bootstrap, configuration, and metadata`
- Output repeats infinitely (hundreds/thousands of times)
- Memory consumption grows linearly until exhaustion
- Fatal error: `Allowed memory size of X bytes exhausted` in `Illuminate\Console\View\Components\Factory.php` line 55
- Occurs even with 512M+ memory limit

### Root Cause

Circular reference in console output rendering:
1. `optimize` command prints INFO message
2. `Factory::render()` tries to render console output
3. Rendering triggers configuration loading
4. Configuration loading triggers more console output
5. Goes back to step 2 → **infinite recursion**

### Affected Commands

- ❌ `php vendor/bin/acorn optimize` - **DO NOT USE**

### Working Commands

- ✅ `php vendor/bin/acorn config:cache` - Works perfectly
- ✅ `php vendor/bin/acorn view:cache` - Works perfectly
- ✅ `php vendor/bin/acorn route:cache` - Works perfectly
- ✅ `php vendor/bin/acorn optimize:clear` - Works perfectly

---

## Production Solution

**Replace `acorn optimize` with individual commands:**

### In Dockerfile

```dockerfile
# After composer install, cache individually
RUN cd /var/www/html/web/app/themes/aura-build-theme && \
    php vendor/bin/acorn config:cache && \
    php vendor/bin/acorn view:cache && \
    php vendor/bin/acorn route:cache
```

### In Deployment Scripts

```bash
#!/bin/bash
# deploy.sh

# Navigate to theme directory
cd /path/to/theme

# Cache individually (same result as optimize, no memory leak)
php vendor/bin/acorn config:cache
php vendor/bin/acorn view:cache
php vendor/bin/acorn route:cache

echo "✅ Acorn caches built successfully"
```

### In CI/CD Pipelines

```yaml
# .github/workflows/deploy.yml
- name: Build Acorn Caches
  run: |
    cd web/app/themes/aura-build-theme
    php vendor/bin/acorn config:cache
    php vendor/bin/acorn view:cache
    php vendor/bin/acorn route:cache
```

---

## Version Information

### Current Version Status

- **Latest Stable**: v5.0.5 (Released: 2025-08-05)
- **Previous Versions**: v5.0.4, v5.0.3, v5.0.2, v5.0.1, v5.0.0
- **Older Stable**: v4.3.1 (uses Laravel 11)

### Downgrade Testing

To test if earlier versions work:

```bash
# Test v5.0.4
composer require roots/acorn:5.0.4
php vendor/bin/acorn optimize

# Or try Laravel 11 version
composer require roots/acorn:^4.3
php vendor/bin/acorn optimize
```

**Note**: Downgrading may introduce other compatibility issues. The individual cache commands workaround is recommended.

---

## Reporting This Issue

If you want to report this bug upstream:

### GitHub Issue Template

**Repository**: https://github.com/roots/acorn/issues

**Title**: Memory leak in `acorn optimize` command causing infinite recursion

**Description**:
```
## Bug Description
The `acorn optimize` command causes infinite recursion in the console output rendering system, exhausting PHP memory.

## Environment
- Acorn: v5.0.5
- Laravel: 12.16.0
- PHP: 8.3
- WordPress: 6.8.3 (Bedrock)
- OS: Docker (PHP-FPM Alpine)

## Steps to Reproduce
1. Install Acorn 5.0.5 in a Bedrock/Sage environment
2. Run: `php vendor/bin/acorn optimize`
3. Observe: Repeated "INFO Caching framework bootstrap..." messages
4. Result: Fatal error after memory exhausted

## Error Details
```
Fatal error: Allowed memory size of 536870912 bytes exhausted 
(tried to allocate 20480 bytes) in 
vendor/illuminate/console/View/Components/Factory.php on line 55
```

## Workaround
Using individual cache commands works perfectly:
- `php vendor/bin/acorn config:cache` ✅
- `php vendor/bin/acorn view:cache` ✅
- `php vendor/bin/acorn route:cache` ✅

## Analysis
Appears to be a circular reference between Laravel's console output 
components and WordPress's output buffering system.
```

### Related Resources

- **Discourse**: https://discourse.roots.io/
- **Debugging Guide**: See `docs/ACORN_MEMORY_DEBUGGING.md` in this project
- **Git Commit**: bc51c932b87fc35dd1c8dd6bacb3c31469fe5029

---

## Recommendations

### For Development
1. ✅ Use individual cache commands instead of `optimize`
2. ✅ Add memory monitoring if you must test `optimize`
3. ✅ Update documentation to warn other developers
4. ❌ Don't waste time increasing memory limits - it won't fix the leak

### For Production
1. ✅ Pre-cache during Docker build with individual commands
2. ✅ Add cache warming to deployment scripts
3. ✅ Monitor memory usage in production (though this only affects cache building)
4. ✅ Consider caching as part of CI/CD, not runtime

### For CI/CD
```yaml
# Good pattern for automated builds
cache-acorn:
  script:
    - cd web/app/themes/aura-build-theme
    - php vendor/bin/acorn config:cache
    - php vendor/bin/acorn view:cache  
    - php vendor/bin/acorn route:cache
  artifacts:
    paths:
      - web/app/themes/aura-build-theme/storage/framework/cache
      - web/app/themes/aura-build-theme/storage/framework/views
```

---

## Related Documentation

- [ACORN_MEMORY_DEBUGGING.md](ACORN_MEMORY_DEBUGGING.md) - Comprehensive debugging guide
- [ACORN_SETUP_COMPLETE.md](ACORN_SETUP_COMPLETE.md) - Acorn installation and verification
- [PROJECT_CONFIGURATION_CONVENTIONS.md](PROJECT_CONFIGURATION_CONVENTIONS.md) - Project standards

---

## Status

**Last Verified**: October 19, 2025  
**Issue Status**: Confirmed in v5.0.5 (latest)  
**Upstream Report**: Not yet filed (as of this writing)  
**Workaround**: ✅ Production-ready (use individual commands)

