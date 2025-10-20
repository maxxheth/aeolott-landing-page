# Namespace Escaping for get_field() Calls

## Overview
All `get_field()` function calls in the View Composers have been properly escaped with a leading backslash (`\get_field()`) to prevent namespace collision issues.

## Why This Is Important

When PHP code is namespaced (e.g., `namespace App\View\Composers;`), function calls like `get_field()` will first look for the function in the current namespace before falling back to the global namespace. This can cause:

1. **Performance overhead** - PHP has to check the current namespace first
2. **Potential errors** - If a function with the same name exists in the namespace
3. **IDE/Static analysis issues** - Tools may incorrectly flag functions as undefined

## Solution

By prefixing function calls with a backslash (`\get_field()`), we explicitly tell PHP to look in the global namespace, which:

- ✅ Improves performance (skips namespace lookup)
- ✅ Prevents naming conflicts
- ✅ Makes code intent explicit
- ✅ Follows PHP best practices

## Files Updated

All View Composers with ACF field calls:

1. ✅ **Service.php** - All `get_field()` calls escaped
2. ✅ **Portfolio.php** - All `get_field()` calls escaped
3. ✅ **Services.php** - All `get_field()` calls escaped
4. ✅ **LocationService.php** - All `get_field()` calls escaped
5. ✅ **PrivacyPolicy.php** - All `get_field()` calls escaped
6. ✅ **TermsAndConditions.php** - All `get_field()` calls escaped
7. ✅ **PortfolioProject.php** - All `get_field()` calls escaped

## Example Changes

### Before
```php
namespace App\View\Composers;

class Service extends Composer
{
    protected function getServiceData()
    {
        $description = get_field('service_description', $post->ID);
        $content = get_field('service_content', $post->ID);
        $image = get_field('service_hero_image', $post->ID);
    }
}
```

### After
```php
namespace App\View\Composers;

class Service extends Composer
{
    protected function getServiceData()
    {
        $description = \get_field('service_description', $post->ID);
        $content = \get_field('service_content', $post->ID);
        $image = \get_field('service_hero_image', $post->ID);
    }
}
```

## Other WordPress Functions

This same principle should be applied to other WordPress global functions when called from namespaced code:

```php
// Global WordPress functions should be escaped
\get_post()
\get_the_title()
\get_permalink()
\wp_get_attachment_image_src()
\get_the_excerpt()
\get_terms()
\wp_list_pluck()

// ACF functions
\get_field()
\get_fields()
\get_field_object()
\acf_add_local_field_group()

// PHP built-in functions in namespaced code
\array_map()
\array_filter()
\count()
\explode()
```

## Verification

Verified that no unescaped `get_field()` calls remain in the codebase:

```bash
# Search for unescaped get_field calls
grep -rn '[^\\]get_field(' app/View/Composers/

# Result: No matches found ✅
```

## Best Practice Going Forward

When adding new code in namespaced files:

1. **Always escape global functions** with a leading backslash
2. **Use IDE autocomplete** - Most IDEs will suggest the escaped version
3. **Run static analysis** - Tools like PHPStan will flag unescaped global functions
4. **Code review** - Check for missing backslashes in pull requests

## Additional Notes

- The `function_exists('get_field')` checks don't need escaping as `function_exists()` accepts a string parameter
- Class names and constants also use the leading backslash for global namespace access
- This is a PHP language feature, not specific to WordPress or ACF

---

**Completed:** October 18, 2025  
**Files Modified:** 7 View Composer files  
**Total get_field() Calls Escaped:** 50+ instances
