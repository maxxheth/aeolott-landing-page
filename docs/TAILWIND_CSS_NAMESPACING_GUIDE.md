# Tailwind CSS v4 Namespacing Guide for Roots Sage

## Overview
This guide provides comprehensive instructions for configuring a Roots Sage WordPress theme with Tailwind CSS v4 to support CSS imports with proper namespacing. This architecture prevents namespace collisions between Tailwind utilities and custom design systems (like neumorphic styles) while maintaining clean, maintainable code.

## Table of Contents
1. [Project Structure](#project-structure)
2. [Vite Configuration](#vite-configuration)
3. [Tailwind CSS v4 Setup](#tailwind-css-v4-setup)
4. [CSS Import Architecture](#css-import-architecture)
5. [Namespacing Strategy](#namespacing-strategy)
6. [Blade Template Integration](#blade-template-integration)
7. [Best Practices](#best-practices)
8. [Common Pitfalls](#common-pitfalls)

---

## Project Structure

### Required Directory Layout
```
web/app/themes/aura-build-theme/
├── resources/
│   ├── css/
│   │   ├── app.css              # Main stylesheet
│   │   ├── editor.css           # WordPress editor styles
│   │   └── neumorphic.css       # Custom namespaced styles
│   ├── js/
│   │   ├── app.ts               # Main JavaScript entry
│   │   └── editor.ts            # Editor JavaScript
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php    # Main layout
│       ├── sections/
│       │   ├── header.blade.php
│       │   └── footer.blade.php
│       └── components/
│           └── *.blade.php
├── tailwind.config.css          # Tailwind v4 config
├── vite.config.ts               # Vite configuration
└── package.json
```

---

## Vite Configuration

### Step 1: Install Required Dependencies

```json
{
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",
    "laravel-vite-plugin": "^1.0.0",
    "vite": "^6.0.0",
    "typescript": "^5.0.0"
  }
}
```

### Step 2: Configure vite.config.ts

```typescript
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    origin: 'http://your-site.local:5173',
    cors: {
      origin: ['http://your-site.local', 'http://your-site.local:5173'],
      credentials: true,
    },
  },
  plugins: [
    // Tailwind CSS v4 Vite plugin - MUST come before Laravel plugin
    tailwindcss(),
    
    // Laravel Vite plugin for WordPress theme integration
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.ts',
        'resources/css/editor.css',
        'resources/js/editor.ts',
      ],
      refresh: true, // Enable hot module replacement
    }),
  ],
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },
})
```

**Key Points**:
- `tailwindcss()` plugin MUST be placed **before** `laravel()` plugin
- Use TypeScript entry points for better type safety
- Configure CORS properly for local development
- Set up path aliases for cleaner imports

---

## Tailwind CSS v4 Setup

### Step 1: Create tailwind.config.css

Tailwind v4 uses CSS-first configuration instead of JavaScript config files.

```css
/**
 * Tailwind CSS v4 Configuration
 * @see https://tailwindcss.com/docs/configuration
 */

@import "tailwindcss";

/**
 * Theme customization using CSS variables
 */
@theme {
  /* Custom Colors */
  --color-primary: #3b82f6;
  --color-secondary: #8b5cf6;
  --color-accent: #f59e0b;
  
  /* Custom Fonts */
  --font-sans: ui-sans-serif, system-ui, sans-serif;
  
  /* Custom Spacing */
  --spacing-sm: 0.75rem;
  --spacing-xl: 2rem;
  
  /* Custom Breakpoints */
  --breakpoint-xl: 1280px;
}

/**
 * Custom utility classes
 */
@layer utilities {
  .text-balance {
    text-wrap: balance;
  }
  
  .bg-gradient-primary {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
  }
}

/**
 * WordPress-specific utilities
 */
@layer utilities {
  .wp-block {
    max-width: 65ch;
    margin-inline: auto;
  }
  
  .alignwide {
    max-width: var(--breakpoint-xl);
    margin-inline: auto;
  }
  
  .alignfull {
    width: 100%;
    max-width: none;
  }
}
```

**Important Notes**:
- Use `@theme` directive for theme customization
- Define custom utilities in `@layer utilities`
- CSS variables can be referenced in both Tailwind and custom CSS

---

## CSS Import Architecture

### Step 1: Main Stylesheet (app.css)

```css
/**
 * Main Application Stylesheet
 * Tailwind CSS v4 with custom configuration
 */

/* Import Tailwind base styles */
@import "tailwindcss";

/* Import custom namespaced styles - AFTER Tailwind */
@import "./neumorphic.css";

/* Import Tailwind configuration */
@import "../../tailwind.config.css";

/* Source directories for Tailwind to scan */
@source "../views/";
@source "../../app/";

/**
 * Global Styles
 */
@layer base {
  :root {
    font-family: ui-sans-serif, system-ui, sans-serif;
  }

  body {
    @apply antialiased text-gray-900 bg-white;
  }
}

/**
 * Component styles (if needed)
 */
@layer components {
  .btn {
    @apply px-4 py-2 font-medium rounded-lg transition-colors;
  }
  
  .btn-primary {
    @apply bg-primary text-white;
    
    &:hover {
      @apply bg-primary/90;
    }
  }
  
  .card {
    @apply p-6 bg-white rounded-lg shadow-md;
  }
}
```

**Import Order (Critical)**:
1. `@import "tailwindcss"` - Base Tailwind styles
2. `@import "./custom-styles.css"` - Your namespaced custom styles
3. `@import "../../tailwind.config.css"` - Tailwind configuration
4. `@source` directives - Tell Tailwind where to scan for classes
5. `@layer` definitions - Custom base, component, and utility styles

### Step 2: Create Namespaced Custom Styles

Create a separate CSS file for your custom design system with proper namespacing.

**Example: neumorphic.css**

```css
/* Namespaced Neumorphic Design System */

/**
 * Step 1: Define CSS Variables in :root for Global Access
 */
:root {
  --bg-color: #e5e5e5;
  --light-shadow: #ffffff;
  --dark-shadow: #b8b8b8;
  --primary-color: #14213d;
  --primary-dark-color: #0c1425;
  --accent-color: #fca311;
  --text-color-dark: #333333;
  --text-color-light: #666666;
}

/**
 * Step 2: Scope All Custom Styles Under Namespace Class
 * Pattern: .namespace-class .custom-class { ... }
 */
.aura-neumorphic,
.aura-neumorphic body {
  font-family: 'Poppins', sans-serif;
  background-color: var(--bg-color);
  color: var(--text-color-dark);
}

/* Base neumorphic effects */
.aura-neumorphic .neumorphic {
  background: var(--bg-color);
  border-radius: 1rem;
  box-shadow: 6px 6px 12px var(--dark-shadow), -6px -6px 12px var(--light-shadow);
  transition: all 0.2s ease-in-out;
}

.aura-neumorphic .neumorphic-inset {
  background: var(--bg-color);
  border-radius: 1rem;
  box-shadow: inset 6px 6px 12px var(--dark-shadow), inset -6px -6px 12px var(--light-shadow);
}

.aura-neumorphic .neumorphic-flat {
  background: var(--bg-color);
  border-radius: 1rem;
  box-shadow: 4px 4px 8px var(--dark-shadow), -4px -4px 8px var(--light-shadow);
}

/* Interactive states */
.aura-neumorphic .neumorphic-button:hover {
  box-shadow: 4px 4px 8px var(--dark-shadow), -4px -4px 8px var(--light-shadow);
}

.aura-neumorphic .neumorphic-button:active,
.aura-neumorphic .size-selector button.active {
  box-shadow: inset 4px 4px 8px var(--dark-shadow), inset -4px -4px 8px var(--light-shadow);
}

/**
 * Step 3: Global Elements (No Namespacing Needed)
 * Some elements like scrollbars should be global
 */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: var(--bg-color);
}

::-webkit-scrollbar-thumb {
  background: var(--dark-shadow);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a3a3a3;
}

/**
 * Step 4: Utility Classes (Namespaced)
 */
.aura-neumorphic .bg-primary { 
  background-color: var(--primary-color); 
}

.aura-neumorphic .hover\:bg-primary-dark:hover { 
  background-color: var(--primary-dark-color); 
}

.aura-neumorphic .text-primary { 
  color: var(--primary-color); 
}

.aura-neumorphic .text-light { 
  color: var(--text-color-light); 
}

/**
 * Step 5: Global Input Styles (Optional Namespacing)
 */
input::placeholder {
  color: var(--text-color-light);
}

/* OR with namespacing: */
.aura-neumorphic input::placeholder {
  color: var(--text-color-light);
}
```

---

## Namespacing Strategy

### Namespace Architecture Patterns

#### Pattern 1: Full Namespacing (Recommended)
**Use Case**: Complete style isolation for design systems

```css
/* All styles scoped under namespace */
.design-system .custom-class {
  /* styles */
}

.design-system .another-class {
  /* styles */
}
```

**Pros**:
- Complete isolation from Tailwind
- No risk of class conflicts
- Easy to enable/disable entire system

**Cons**:
- Requires namespace class on parent element
- Slightly more verbose HTML

#### Pattern 2: Hybrid Namespacing
**Use Case**: Mix of namespaced and global styles

```css
/* Global CSS variables */
:root {
  --custom-color: #123456;
}

/* Namespaced component styles */
.design-system .component {
  background: var(--custom-color);
}

/* Global element styles (scrollbar, placeholder, etc.) */
::-webkit-scrollbar {
  width: 8px;
}
```

**Pros**:
- Variables accessible everywhere
- Global elements work naturally
- Components remain isolated

**Cons**:
- Need to decide what's global vs namespaced
- Requires careful planning

#### Pattern 3: Pseudo-Class Namespacing
**Use Case**: Handling pseudo-classes and escaped characters

```css
/* Regular class */
.namespace .button {
  /* styles */
}

/* Hover state - must escape the colon */
.namespace .hover\:button:hover {
  /* styles */
}

/* Active state */
.namespace .button:active,
.namespace .button.active {
  /* styles */
}
```

**Important**: Escape special characters in class names with backslash (`\`)

---

## Blade Template Integration

### Step 1: Apply Namespace to Root Element

**Method 1: Using WordPress body_class() (Recommended)**

```php
<!-- resources/views/layouts/app.blade.php -->
<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
  </head>
  
  <!-- Pass namespace class to body_class() function -->
  <body @php(body_class('aura-neumorphic'))>
    @php(wp_body_open())
    
    <div id="app">
      @include('sections.header')
      
      <main id="main" class="main">
        @yield('content')
      </main>
      
      @include('sections.footer')
    </div>
    
    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
```

**Critical**: Use `body_class('namespace')` NOT `body_class()` with separate `class="namespace"`

**Why**: WordPress `body_class()` outputs a complete class attribute. Adding a separate class attribute creates invalid HTML and the second one is ignored.

**Method 2: Component-Level Namespacing**

```php
<!-- For specific sections that need isolation -->
<section class="aura-neumorphic">
  <div class="neumorphic p-6">
    <!-- Namespaced styles apply here -->
  </div>
</section>
```

### Step 2: Mixing Tailwind and Custom Classes

**Best Practice**: Combine Tailwind utilities with namespaced custom classes

```php
<!-- resources/views/sections/header.blade.php -->
<header class="fixed top-0 left-0 right-0 z-50 p-4 transition-all duration-300">
  <div class="container mx-auto max-w-7xl">
    <!-- Mix Tailwind (flex, justify-between) with namespaced (neumorphic-flat) -->
    <div class="neumorphic-flat flex justify-between items-center p-4">
      <a href="{{ home_url('/') }}" class="text-2xl font-bold text-primary">
        AURA
      </a>
      
      <!-- Tailwind utilities work alongside namespaced classes -->
      <nav class="hidden md:flex items-center space-x-8">
        <a href="#" class="hover:text-primary transition-colors">Home</a>
      </nav>
    </div>
  </div>
</header>
```

**Key Points**:
- Tailwind utilities (`flex`, `justify-between`, `p-4`) work normally
- Custom namespaced classes (`neumorphic-flat`, `text-primary`) require namespace parent
- Can freely mix both in the same element

### Step 3: Component Examples

**Button Component**

```php
<!-- resources/views/components/button.blade.php -->
@props([
  'variant' => 'primary',
  'size' => 'md',
])

@php
  $baseClasses = 'neumorphic-button font-bold rounded-full transition-all duration-200';
  $variantClasses = match($variant) {
    'primary' => 'bg-primary text-white hover:bg-primary-dark',
    'secondary' => 'bg-accent text-white',
    default => 'bg-primary text-white'
  };
  $sizeClasses = match($size) {
    'sm' => 'py-2 px-4 text-sm',
    'md' => 'py-3 px-6',
    'lg' => 'py-4 px-8 text-lg',
    default => 'py-3 px-6'
  };
@endphp

<button {{ $attributes->merge(['class' => "$baseClasses $variantClasses $sizeClasses"]) }}>
  {{ $slot }}
</button>
```

**Usage**:

```php
<x-button variant="primary" size="lg">
  Shop Now
</x-button>

<x-button variant="secondary" class="mt-4">
  Learn More
</x-button>
```

**Card Component with Namespaced Styles**

```php
<!-- resources/views/components/product-card.blade.php -->
@props(['product'])

<div class="product-card neumorphic p-4 flex flex-col group cursor-pointer">
  <!-- Namespaced class: neumorphic-inset, Tailwind: rounded-lg overflow-hidden mb-4 -->
  <div class="neumorphic-inset rounded-lg overflow-hidden mb-4">
    <img 
      src="{{ $product['image'] }}" 
      alt="{{ $product['name'] }}"
      class="w-full h-auto transform group-hover:scale-105 transition-transform duration-300"
    >
  </div>
  
  <h3 class="font-bold text-lg">{{ $product['name'] }}</h3>
  <p class="text-light mb-2">{{ $product['category'] }}</p>
  
  <div class="flex justify-between items-center mt-auto">
    <span class="font-bold text-xl text-accent">${{ $product['price'] }}</span>
    <button class="neumorphic-button p-3 rounded-full hover:text-primary">
      <i data-lucide="plus" class="w-5 h-5"></i>
    </button>
  </div>
</div>
```

---

## Best Practices

### 1. CSS Variable Organization

**Define variables in :root for maximum flexibility**:

```css
:root {
  /* Design tokens */
  --color-brand-primary: #14213d;
  --color-brand-accent: #fca311;
  
  /* Semantic colors (reference design tokens) */
  --color-button-primary: var(--color-brand-primary);
  --color-button-hover: var(--color-brand-primary-dark);
  
  /* Component-specific */
  --shadow-neumorphic: 6px 6px 12px var(--dark-shadow);
}
```

### 2. Namespace Naming Conventions

**Use consistent, descriptive namespaces**:

```css
/* Good */
.design-system .component { }
.aura-neumorphic .button { }
.custom-theme .card { }

/* Avoid */
.ds .c { }  /* Too abbreviated */
.mystyles .thing { }  /* Not descriptive */
```

### 3. Import Order Strategy

**Always import in this order**:

1. Tailwind base (`@import "tailwindcss"`)
2. Custom style systems (your namespaced CSS)
3. Tailwind config (`@import "../../tailwind.config.css"`)
4. Source directives (`@source`)
5. Layer definitions (`@layer`)

### 4. Scope Decisions

**When to use global vs namespaced styles**:

| Element Type | Scope | Reason |
|--------------|-------|--------|
| CSS Variables | Global (`:root`) | Maximum flexibility |
| Scrollbars | Global | Apply document-wide |
| Input placeholders | Global or Namespaced | Depends on use case |
| Component styles | Namespaced | Prevent conflicts |
| Utility classes | Namespaced | Avoid Tailwind collisions |
| Pseudo-classes | Namespaced | Controlled behavior |

### 5. Build Process

**Development Workflow**:

```bash
# Start development server with HMR
npm run dev

# Build for production
npm run build

# Watch mode (if needed)
npm run watch
```

**Verify CSS compilation**:

```bash
# Check that namespaced styles are in build
cat public/build/assets/app-*.css | grep -A 5 'your-namespace'

# Verify file size (should be reasonable)
ls -lh public/build/assets/app-*.css
```

---

## Common Pitfalls

### Pitfall 1: Body Class Syntax Error

❌ **Wrong**:
```php
<body @php(body_class()) class="namespace">
```

✅ **Correct**:
```php
<body @php(body_class('namespace'))>
```

**Why**: `body_class()` outputs a complete `class=""` attribute. Adding another creates invalid HTML.

### Pitfall 2: Tailwind Plugin Order

❌ **Wrong**:
```typescript
plugins: [
  laravel({ ... }),
  tailwindcss(),  // Wrong order!
]
```

✅ **Correct**:
```typescript
plugins: [
  tailwindcss(),  // Must be first!
  laravel({ ... }),
]
```

**Why**: Tailwind must process CSS before Laravel Vite plugin.

### Pitfall 3: Missing Namespace Parent

❌ **Wrong**:
```php
<!-- No namespace parent -->
<div class="neumorphic-button">
  Click me
</div>
```

✅ **Correct**:
```php
<body class="aura-neumorphic">
  <!-- Now namespaced styles apply -->
  <div class="neumorphic-button">
    Click me
  </div>
</body>
```

### Pitfall 4: Escaped Class Names

❌ **Wrong**:
```css
.namespace .hover:button:hover {
  /* Won't work - colon not escaped */
}
```

✅ **Correct**:
```css
.namespace .hover\:button:hover {
  /* Backslash escapes the colon */
}
```

### Pitfall 5: CSS Variable Scope

❌ **Wrong**:
```css
.namespace {
  --color: red;  /* Only available inside .namespace */
}
```

✅ **Correct**:
```css
:root {
  --color: red;  /* Available everywhere */
}
```

---

## Testing & Verification

### Browser DevTools Checklist

1. **Verify namespace class is applied**:
```javascript
document.body.classList.contains('aura-neumorphic')  // Should return true
```

2. **Check computed styles**:
```javascript
const element = document.querySelector('.neumorphic');
window.getComputedStyle(element).boxShadow;  // Should show shadow values
```

3. **Verify CSS variables**:
```javascript
getComputedStyle(document.documentElement).getPropertyValue('--bg-color')
// Should return "#e5e5e5"
```

4. **Inspect element classes**:
- Open DevTools
- Inspect any component
- Verify both Tailwind and custom classes are present
- Check that styles are computed correctly

### Command-Line Verification

```bash
# Verify build output
npm run build

# Check built CSS contains namespaced styles
grep -r "aura-neumorphic" public/build/assets/

# Verify file sizes are reasonable
ls -lh public/build/assets/*.css
```

---

## Summary

This guide provides a complete framework for integrating custom CSS with Tailwind CSS v4 in a Roots Sage WordPress theme. Key takeaways:

1. **Vite Configuration**: Place `tailwindcss()` before `laravel()` plugin
2. **Import Order**: Tailwind base → Custom styles → Config → Sources → Layers
3. **Namespacing**: Scope custom classes under a namespace to prevent conflicts
4. **CSS Variables**: Define in `:root` for global access
5. **Blade Integration**: Use `body_class('namespace')` syntax correctly
6. **Mixing Classes**: Freely combine Tailwind utilities with namespaced custom classes

By following these patterns, you can maintain clean separation between Tailwind's utility classes and custom design systems while enjoying the benefits of both.