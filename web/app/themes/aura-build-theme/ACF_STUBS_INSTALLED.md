# ACF Pro Stubs Installation

## Overview

ACF Pro stubs have been successfully installed to provide proper IDE autocompletion and static analysis support for Advanced Custom Fields (ACF) functions.

---

## What Was Installed

### Package Details
- **Package:** `php-stubs/acf-pro-stubs`
- **Version:** `^6.5`
- **Type:** Development dependency
- **Also includes:** `php-stubs/wordpress-stubs` (v6.8.2)

### Installation Command
```bash
docker exec aura-wp composer require --dev php-stubs/acf-pro-stubs \
  --working-dir=/var/www/html/web/app/themes/aura-build-theme
```

---

## What Are Stubs?

Stubs are PHP files that contain function and class declarations without implementations. They help:

1. **IDE Autocompletion** - Your IDE now knows about ACF functions like `get_field()`, `the_field()`, etc.
2. **Type Hints** - Proper return types for better code intelligence
3. **Static Analysis** - Tools like PHPStan and Psalm can now analyze ACF code
4. **Error Prevention** - Catch potential issues before runtime

---

## Benefits

### Before Stubs
```php
// IDE shows error: Undefined function 'get_field'
$value = \get_field('field_name', $post_id);
```

### After Stubs
```php
// IDE recognizes the function with full documentation
$value = \get_field('field_name', $post_id); // ✓ No error
// Hover shows: get_field(string $selector, int|false $post_id = false): mixed
```

---

## Available ACF Functions

The stubs provide definitions for all ACF functions, including:

### Field Functions
- `get_field($selector, $post_id = false)`
- `the_field($selector, $post_id = false)`
- `get_sub_field($selector, $post_id = false)`
- `the_sub_field($selector, $post_id = false)`
- `have_rows($selector, $post_id = false)`
- `get_field_object($selector, $post_id = false)`
- `get_field_objects($post_id = false)`
- `update_field($selector, $value, $post_id = false)`
- `delete_field($selector, $post_id = false)`

### Field Group Functions
- `acf_add_local_field_group($group)`
- `acf_add_local_field($field, $parent = '')`
- `acf_get_field_group($key)`
- `acf_get_field_groups($filter = [])`
- `acf_update_field_group($field_group)`
- `acf_delete_field_group($id)`

### Options Page Functions
- `acf_add_options_page($page)`
- `acf_add_options_sub_page($page)`

### Form Functions
- `acf_form_head()`
- `acf_form($settings = [])`

### And many more...

---

## IDE Configuration

### VS Code
If using VS Code with Intelephense or similar PHP extensions, the stubs should be automatically detected. If not, add to `.vscode/settings.json`:

```json
{
  "intelephense.stubs": [
    "wordpress",
    "acf-pro"
  ]
}
```

### PhpStorm
PhpStorm should automatically detect the stubs. You can verify by going to:
1. Settings → PHP → Composer
2. Ensure "Synchronize IDE settings with composer.json" is checked

---

## Static Analysis Configuration

### PHPStan
If you're using PHPStan, add the stubs to your `phpstan.neon`:

```neon
parameters:
    scanFiles:
        - vendor/php-stubs/wordpress-stubs/wordpress-stubs.php
        - vendor/php-stubs/acf-pro-stubs/acf-pro-stubs.php
```

### Psalm
If you're using Psalm, add to your `psalm.xml`:

```xml
<projectFiles>
    <directory name="app" />
    <file name="vendor/php-stubs/wordpress-stubs/wordpress-stubs.php" />
    <file name="vendor/php-stubs/acf-pro-stubs/acf-pro-stubs.php" />
</projectFiles>
```

---

## Composer Configuration

The stubs have been added to `composer.json` under `require-dev`:

```json
{
  "require-dev": {
    "laravel/pint": "^1.20",
    "php-stubs/acf-pro-stubs": "^6.5"
  }
}
```

---

## Verifying Installation

### Check Installed Packages
```bash
docker exec aura-wp composer show --dev --working-dir=/var/www/html/web/app/themes/aura-build-theme
```

### Check Stubs Location
```bash
ls -la vendor/php-stubs/acf-pro-stubs/
```

### Test in Your IDE
1. Open any View Composer file
2. Type `\get_field(` and hover over it
3. You should see function documentation and parameter hints

---

## Updating Stubs

To update to the latest version:

```bash
docker exec aura-wp composer update php-stubs/acf-pro-stubs \
  --working-dir=/var/www/html/web/app/themes/aura-build-theme
```

---

## Related Packages

The installation also includes:
- **php-stubs/wordpress-stubs** - Core WordPress function stubs
  - Provides definitions for WordPress functions like `get_post()`, `get_the_title()`, etc.
  - Ensures full WordPress function support in your IDE

---

## Documentation Links

- [ACF Pro Stubs GitHub](https://github.com/php-stubs/acf-pro-stubs)
- [WordPress Stubs GitHub](https://github.com/php-stubs/wordpress-stubs)
- [PHP Stubs Organization](https://github.com/php-stubs)

---

## Troubleshooting

### Stubs Not Working in IDE

1. **Restart IDE** - Sometimes a restart is needed to pick up new packages
2. **Rebuild Index** - Force your IDE to rebuild its index
3. **Check Vendor Path** - Ensure `vendor/` directory is not in `.gitignore` for IDE purposes
4. **Check Composer** - Verify the package is in `vendor/php-stubs/acf-pro-stubs/`

### Type Errors Still Showing

If you're still seeing "Undefined function" errors:
1. Make sure you're using the backslash prefix: `\get_field()` not `get_field()`
2. Check that Composer autoloading is working properly
3. Verify the stubs file exists: `vendor/php-stubs/acf-pro-stubs/acf-pro-stubs.php`

---

## Best Practices

1. **Keep Stubs Updated** - Update regularly to match your ACF version
2. **Use Type Hints** - Leverage the type information provided by stubs
3. **Document Custom Fields** - Even with stubs, document your field structure
4. **Version Compatibility** - Ensure stub version matches your ACF version

---

**Installed:** October 18, 2025  
**ACF Pro Stubs Version:** 6.5.0  
**WordPress Stubs Version:** 6.8.2
