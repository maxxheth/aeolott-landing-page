# CSS Quick Reference - Aura Build Theme

## Available Class Types

### 1. Tailwind Utilities (Always Available)
Use anywhere without namespace requirements:

```html
<!-- Layout -->
<div class="flex justify-between items-center gap-4"></div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3"></div>

<!-- Spacing -->
<div class="p-4 m-6 px-8 py-2"></div>

<!-- Typography -->
<h1 class="text-4xl font-bold text-gray-900"></h1>
<p class="text-sm text-gray-600 leading-relaxed"></p>

<!-- Colors -->
<div class="bg-blue-500 text-white"></div>
<div class="hover:bg-blue-600"></div>

<!-- Responsive -->
<div class="hidden md:block lg:flex"></div>
```

### 2. Tailwind Component Classes (Always Available)
Defined in `app.css` using `@layer components`:

```html
<!-- Buttons -->
<button class="btn btn-primary">Primary Button</button>
<button class="btn btn-secondary">Secondary Button</button>

<!-- Or use with component -->
<x-button variant="primary">Click Me</x-button>
<x-button variant="secondary" size="lg">Large Button</x-button>
```

### 3. Custom Namespaced Classes (Requires .aura-theme parent)
Defined in `custom.css` - only work inside `.aura-theme` scope:

```html
<!-- Cards -->
<div class="custom-card">
  Custom styled card with hover effects
</div>

<!-- Buttons -->
<div class="custom-btn custom-btn-primary">
  Custom Primary Button
</div>

<!-- Text Utilities -->
<h1 class="text-gradient">Gradient Text</h1>
<p class="text-custom-primary">Custom primary color</p>
<p class="text-custom-secondary">Custom secondary color</p>

<!-- Background Utilities -->
<div class="bg-custom-primary">Custom primary background</div>
<div class="bg-gradient-custom">Gradient background</div>

<!-- Interactive Utilities -->
<div class="hover:custom-shadow">Hover for shadow effect</div>
<button class="active:custom-scale">Click for scale effect</button>
```

### 4. CSS Variables (Available Everywhere)
Defined in `:root` in `custom.css`:

```css
/* Use in custom CSS */
.my-element {
  color: var(--aura-primary);
  background: var(--aura-light);
  box-shadow: var(--aura-shadow-md);
}

/* Available variables: */
--aura-primary: #3b82f6
--aura-secondary: #8b5cf6
--aura-accent: #f59e0b
--aura-dark: #1f2937
--aura-light: #f9fafb
--aura-shadow-sm
--aura-shadow-md
--aura-shadow-lg
--aura-transition
```

## Component Usage

### Button Component

```php
<!-- Tailwind variants -->
<x-button variant="primary" size="sm">Small</x-button>
<x-button variant="primary" size="md">Medium</x-button>
<x-button variant="primary" size="lg">Large</x-button>
<x-button variant="secondary">Secondary</x-button>

<!-- Custom namespaced variants -->
<x-button variant="custom-primary">Custom Primary</x-button>
<x-button variant="custom-secondary">Custom Secondary</x-button>

<!-- With additional classes -->
<x-button variant="primary" class="mt-4 w-full">
  Full Width
</x-button>

<!-- Different button types -->
<x-button type="submit" variant="primary">Submit</x-button>
<x-button type="reset" variant="secondary">Reset</x-button>
```

### Card Component

```php
<!-- Tailwind variant -->
<x-card title="Card Title" :hover="true">
  Card content here
</x-card>

<!-- Custom namespaced variant -->
<x-card variant="custom" title="Custom Card">
  Custom styled card with built-in hover effects
</x-card>

<!-- Without title -->
<x-card variant="default">
  <h3 class="text-xl font-bold mb-4">Custom Title</h3>
  <p>Content here</p>
</x-card>

<!-- With additional classes -->
<x-card variant="custom" class="mb-6 border-2 border-blue-500">
  Additional styling
</x-card>
```

## Common Patterns

### Mixing Tailwind and Custom Classes

```html
<!-- ✅ GOOD: Mix freely on same element -->
<div class="flex justify-between p-4 custom-card">
  <!-- Tailwind utilities + custom namespaced class -->
</div>

<h1 class="text-4xl font-bold text-gradient">
  <!-- Tailwind sizing + custom gradient effect -->
</h1>

<button class="btn custom-btn-primary">
  <!-- Tailwind component + custom variant -->
</button>
```

### Responsive Design

```html
<!-- Tailwind responsive utilities -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <x-card variant="custom" title="Card 1">Content</x-card>
  <x-card variant="custom" title="Card 2">Content</x-card>
  <x-card variant="custom" title="Card 3">Content</x-card>
</div>

<!-- Responsive text -->
<h1 class="text-2xl md:text-4xl lg:text-6xl text-gradient">
  Responsive Gradient Heading
</h1>
```

### State Variants

```html
<!-- Tailwind hover/focus/active -->
<button class="btn-primary hover:scale-105 active:scale-95 focus:ring-2">
  Interactive Button
</button>

<!-- Custom namespaced hover -->
<div class="custom-card hover:custom-shadow">
  Hover for custom shadow
</div>

<!-- Mix both -->
<div class="custom-btn-primary hover:scale-105 focus:ring-2 focus:ring-blue-500">
  Combined effects
</div>
```

## Template Structure

### Standard Page Template

```php
@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-12">
    
    <header class="mb-8">
      <h1 class="text-4xl font-bold text-gradient mb-4">
        Page Title
      </h1>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <x-card variant="custom" :hover="true">
        Card content
      </x-card>
      
      <x-card variant="custom" :hover="true">
        Card content
      </x-card>
    </div>

    <div class="mt-8">
      <x-button variant="custom-primary" size="lg">
        Call to Action
      </x-button>
    </div>

  </div>
@endsection
```

## CSS Architecture

### File Organization

```
resources/css/
├── app.css              # Main entry point (imports below)
├── custom.css           # Namespaced custom design system
└── editor.css           # WordPress editor styles
```

### Import Order (app.css)

```css
/* 1. Tailwind base */
@import "tailwindcss";

/* 2. Custom namespaced styles */
@import "./custom.css";

/* 3. Tailwind configuration */
@import "../../tailwind.config.css";

/* 4. Source scanning */
@source "../views/";
@source "../../app/";

/* 5. Custom layers */
@layer base { /* ... */ }
@layer components { /* ... */ }
```

## Development Commands

```bash
# Start development server
npm run dev

# Build for production
npm run build

# Verify CSS compilation
grep -r "aura-theme" public/build/assets/
```

## Troubleshooting

### Custom classes not working?

1. Check `.aura-theme` is on body:
   ```javascript
   document.body.classList.contains('aura-theme') // Should be true
   ```

2. Verify import order in `app.css`

3. Clear cache and rebuild:
   ```bash
   npm run build
   ```

### Styles being overridden?

Check specificity in browser DevTools:
- Tailwind utilities have high specificity
- Custom namespaced classes are more specific than globals
- Inline styles override everything (avoid)

## Best Practices

✅ **DO:**
- Use Tailwind utilities for standard layouts and spacing
- Use custom namespaced classes for brand-specific styling
- Mix both approaches freely when needed
- Create reusable components for common patterns
- Define all variables in `:root`

❌ **DON'T:**
- Override Tailwind classes with `!important`
- Duplicate Tailwind utilities in custom CSS
- Create custom classes for things Tailwind already does well
- Forget the namespace class on body
- Import custom CSS before Tailwind

## Quick Checklist

When creating new components:

- [ ] Does it need custom styling not available in Tailwind?
- [ ] If yes, add to `custom.css` with `.aura-theme` prefix
- [ ] If no, use Tailwind utilities directly
- [ ] Create reusable Blade component if used multiple times
- [ ] Support both Tailwind and custom variants via props
- [ ] Test with and without `.aura-theme` parent
- [ ] Verify in browser DevTools that classes apply correctly

## Resources

- [Full Implementation Guide](./CSS_NAMESPACING_IMPLEMENTATION.md)
- [Tailwind CSS v4 Docs](https://tailwindcss.com/docs)
- [Complete Namespacing Guide](../../../docs/TAILWIND_CSS_NAMESPACING_GUIDE.md)
- Demo Template: `template-css-demo.blade.php`
