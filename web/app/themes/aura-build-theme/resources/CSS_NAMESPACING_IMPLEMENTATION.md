# Tailwind CSS v4 Namespacing Implementation

This document describes the CSS namespacing implementation for the Aura Build Theme, following the best practices outlined in the [Tailwind CSS Namespacing Guide](../../../docs/TAILWIND_CSS_NAMESPACING_GUIDE.md).

## Overview

The theme uses a hybrid approach combining:
- **Tailwind CSS v4 utilities** - Available everywhere, no namespacing required
- **Custom namespaced styles** - Scoped under `.aura-theme` class to prevent conflicts
- **Component-based architecture** - Blade components that mix both approaches

## File Structure

```
resources/
├── css/
│   ├── app.css              # Main stylesheet (imports in correct order)
│   ├── custom.css           # Namespaced custom design system
│   └── editor.css           # WordPress editor styles
└── views/
    ├── layouts/
    │   └── app.blade.php    # Main layout (adds .aura-theme to body)
    ├── components/
    │   ├── button.blade.php # Button component (Tailwind + custom)
    │   └── card.blade.php   # Card component (Tailwind + custom)
    └── template-css-demo.blade.php  # Demo template
```

## Implementation Details

### 1. CSS Import Order (app.css)

The imports follow the critical order specified in the guide:

```css
/* 1. Import Tailwind base styles */
@import "tailwindcss";

/* 2. Import custom namespaced styles - AFTER Tailwind */
@import "./custom.css";

/* 3. Import Tailwind configuration */
@import "../../tailwind.config.css";

/* 4. Source directories for Tailwind to scan */
@source "../views/";
@source "../../app/";
```

**Why this order matters:**
- Tailwind base must load first
- Custom styles come after so they can reference Tailwind's CSS variables
- Config comes after custom imports but before layers
- @source tells Tailwind where to find classes

### 2. Namespace Class on Body

The main layout adds the namespace class using WordPress's `body_class()` function:

```php
<!-- resources/views/layouts/app.blade.php -->
<body @php(body_class('aura-theme'))>
```

**Critical:** Use `body_class('aura-theme')` NOT `body_class()` with a separate `class="aura-theme"`. WordPress's `body_class()` outputs a complete class attribute, so adding another creates invalid HTML.

### 3. Custom CSS Architecture (custom.css)

The custom CSS file uses three scoping strategies:

#### A. Global CSS Variables (`:root`)
Available everywhere for maximum flexibility:

```css
:root {
  --aura-primary: #3b82f6;
  --aura-secondary: #8b5cf6;
  --aura-accent: #f59e0b;
  /* ... */
}
```

#### B. Namespaced Components (`.aura-theme .class`)
Only apply when `.aura-theme` parent exists:

```css
.aura-theme .custom-card {
  background: var(--aura-light);
  box-shadow: var(--aura-shadow-md);
  /* ... */
}

.aura-theme .custom-btn-primary {
  background: var(--aura-primary);
  color: white;
}
```

#### C. Global Elements (no namespace)
Applied document-wide:

```css
::selection {
  background-color: var(--aura-primary);
  color: white;
}

::-webkit-scrollbar {
  width: 10px;
}
```

### 4. Blade Components

Components mix Tailwind utilities with namespaced custom classes:

#### Button Component

```php
<!-- Standard Tailwind button -->
<x-button variant="primary" size="md">
  Click Me
</x-button>

<!-- Custom namespaced button -->
<x-button variant="custom-primary" size="lg">
  Custom Style
</x-button>
```

The component internally handles class composition:

```php
// Tailwind utilities (always available)
$baseClasses = 'inline-flex items-center justify-center font-medium...';

// Mix of Tailwind and custom classes based on variant
$variantClasses = match($variant) {
  'primary' => 'btn-primary',              // Tailwind-based
  'custom-primary' => 'custom-btn custom-btn-primary', // Namespaced
  // ...
};
```

#### Card Component

```php
<!-- Standard Tailwind card -->
<x-card title="My Card" :hover="true">
  Content here
</x-card>

<!-- Custom namespaced card -->
<x-card variant="custom" title="Custom Card">
  Content here
</x-card>
```

### 5. Vite Configuration

The Vite config has the correct plugin order (critical):

```typescript
plugins: [
  tailwindcss(),  // MUST be first!
  laravel({
    input: [
      'resources/css/app.css',
      'resources/js/app.ts',
      // ...
    ],
    refresh: true,
  }),
],
```

**Why:** Tailwind must process CSS before the Laravel Vite plugin.

## Usage Patterns

### Mixing Tailwind and Custom Classes

You can freely mix both in the same element:

```php
<div class="flex justify-between p-4 custom-card">
  <!-- 
    - flex, justify-between, p-4 = Tailwind utilities
    - custom-card = Namespaced custom class
    Both work because .aura-theme is on body
  -->
</div>
```

### Custom Utility Classes

Custom utilities are namespaced and work like Tailwind utilities:

```php
<h1 class="text-gradient text-4xl font-bold">
  Gradient Text
</h1>

<p class="text-custom-primary">
  Custom colored text
</p>

<div class="bg-gradient-custom p-6">
  Custom gradient background
</div>
```

### Pseudo-Classes

Escape special characters in custom class names:

```css
/* In custom.css */
.aura-theme .hover\:custom-shadow:hover {
  box-shadow: var(--aura-shadow-lg);
}
```

```php
<!-- In Blade templates -->
<div class="hover:custom-shadow">
  Hover me
</div>
```

## Demo Template

A comprehensive demo is available at `template-css-demo.blade.php`. To use it:

1. Create a new page in WordPress
2. Assign the "CSS Namespacing Demo" template
3. View the page to see all patterns in action

The demo shows:
- Standard Tailwind components
- Custom namespaced components
- Button variations
- Custom utility classes
- Technical implementation details

## Development Workflow

### Starting Development Server

```bash
npm run dev
```

Vite will:
1. Process Tailwind CSS v4
2. Import custom.css with namespaced styles
3. Enable Hot Module Replacement (HMR)
4. Watch for changes in CSS and Blade files

### Building for Production

```bash
npm run build
```

### Verifying CSS Compilation

```bash
# Check that namespaced styles are in build
cat public/build/assets/app-*.css | grep -A 5 'aura-theme'

# Verify file size
ls -lh public/build/assets/app-*.css
```

## Best Practices

### 1. When to Use Namespaced vs Tailwind

| Use Case | Approach | Example |
|----------|----------|---------|
| Standard layouts | Tailwind utilities | `flex justify-between p-4` |
| Custom design system | Namespaced classes | `custom-card` |
| Reusable components | Mix both | `flex p-4 custom-btn` |
| Quick prototyping | Tailwind utilities | `bg-blue-500 text-white` |
| Brand-specific styles | Namespaced classes | `bg-custom-primary` |

### 2. CSS Variable Strategy

- Define all variables in `:root` for maximum flexibility
- Use descriptive names with `--aura-` prefix
- Reference variables in both custom CSS and Tailwind config

### 3. Component Architecture

- Create reusable Blade components for common patterns
- Support both Tailwind and custom variants via props
- Use `@props` and `match()` for clean variant handling
- Always merge classes with `$attributes->merge(['class' => ...])`

### 4. Avoiding Common Pitfalls

❌ **Don't:** Use `body_class()` with separate class attribute
```php
<body @php(body_class()) class="aura-theme"> <!-- WRONG -->
```

✅ **Do:** Pass namespace to body_class()
```php
<body @php(body_class('aura-theme'))> <!-- CORRECT -->
```

❌ **Don't:** Import custom CSS before Tailwind
```css
@import "./custom.css";  /* WRONG ORDER */
@import "tailwindcss";
```

✅ **Do:** Import Tailwind first
```css
@import "tailwindcss";   /* CORRECT ORDER */
@import "./custom.css";
```

❌ **Don't:** Forget to escape special characters
```css
.aura-theme .hover:scale:hover { /* WRONG - won't work */
```

✅ **Do:** Escape with backslash
```css
.aura-theme .hover\:scale:hover { /* CORRECT */
```

## Browser Compatibility

The implementation uses modern CSS features:

- CSS Variables (Custom Properties) - Supported in all modern browsers
- `::selection` pseudo-element - Widely supported
- `::-webkit-scrollbar` - Webkit/Blink only (Chrome, Safari, Edge)
- `background-clip: text` - Requires `-webkit-` prefix for gradients

## Troubleshooting

### Styles Not Applying

1. **Check namespace class is on body:**
   ```javascript
   document.body.classList.contains('aura-theme') // Should be true
   ```

2. **Verify CSS compiled correctly:**
   ```bash
   grep -r "aura-theme" public/build/assets/
   ```

3. **Check browser DevTools:**
   - Inspect element
   - Verify both Tailwind and custom classes are present
   - Check if styles are being overridden

### HMR Not Working

1. Check Vite server is running on correct port (5173)
2. Verify CORS settings in vite.config.ts
3. Clear browser cache and restart Vite

### CSS Variables Not Working

1. Verify variables are defined in `:root` not `.aura-theme`
2. Check variable names match (case-sensitive)
3. Use DevTools to inspect computed values

## References

- [Tailwind CSS v4 Documentation](https://tailwindcss.com/docs/configuration)
- [Full Namespacing Guide](../../../docs/TAILWIND_CSS_NAMESPACING_GUIDE.md)
- [Vite Plugin Documentation](https://github.com/tailwindlabs/tailwindcss-vite)
- [Laravel Vite Plugin](https://laravel.com/docs/vite)

## Summary

This implementation provides:

✅ Complete separation between Tailwind utilities and custom design system  
✅ No naming conflicts or class collisions  
✅ Flexibility to use either approach or mix both  
✅ Clean, maintainable code with proper documentation  
✅ Component-based architecture for reusability  
✅ HMR support for rapid development  

The namespace approach allows the theme to evolve independently while leveraging Tailwind's powerful utility-first approach.
