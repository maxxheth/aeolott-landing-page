# Testing Checklist - CSS Namespacing Implementation

## Pre-Build Verification

- [ ] **Verify file structure**
  ```bash
  ls -la web/app/themes/aura-build-theme/resources/css/
  # Should see: app.css, custom.css, editor.css
  ```

- [ ] **Verify component files**
  ```bash
  ls -la web/app/themes/aura-build-theme/resources/views/components/
  # Should see: alert.blade.php, button.blade.php, card.blade.php
  ```

- [ ] **Check app.css import order**
  ```bash
  head -20 web/app/themes/aura-build-theme/resources/css/app.css
  # Verify order: tailwindcss → custom.css → tailwind.config.css
  ```

- [ ] **Check namespace class in layout**
  ```bash
  grep "body_class" web/app/themes/aura-build-theme/resources/views/layouts/app.blade.php
  # Should see: body_class('aura-theme')
  ```

## Build Process

- [ ] **Install dependencies (if needed)**
  ```bash
  cd web/app/themes/aura-build-theme
  npm install
  ```

- [ ] **Run development build**
  ```bash
  npm run dev
  # Should start without errors
  # Vite should be running on port 5173
  ```

- [ ] **Verify no build errors**
  - Check terminal output for errors
  - CSS linter warnings about @source and @apply are expected (Tailwind v4 specific)

- [ ] **Build for production**
  ```bash
  npm run build
  # Should complete successfully
  ```

- [ ] **Verify build output**
  ```bash
  ls -lh public/build/assets/app-*.css
  # Should see compiled CSS file with reasonable size
  ```

## CSS Verification

- [ ] **Check namespaced classes in build**
  ```bash
  grep -r "aura-theme" public/build/assets/ | head -20
  # Should see .aura-theme .custom-card, .aura-theme .custom-btn-primary, etc.
  ```

- [ ] **Check Tailwind utilities in build**
  ```bash
  grep -r "\.flex" public/build/assets/ | head -5
  # Should see Tailwind utility classes
  ```

- [ ] **Check CSS variables in build**
  ```bash
  grep -r "aura-primary" public/build/assets/
  # Should see --aura-primary: #3b82f6
  ```

- [ ] **Verify import was successful**
  ```bash
  grep -r "custom-btn-primary" public/build/assets/
  # Should find the custom button classes
  ```

## WordPress Integration

- [ ] **Activate theme in WordPress**
  - Navigate to Appearance → Themes
  - Activate "Aura Build Theme"

- [ ] **Verify namespace class on body**
  - View any page
  - Inspect `<body>` element
  - Should have class `aura-theme` along with WordPress classes

- [ ] **Check browser console**
  ```javascript
  document.body.classList.contains('aura-theme')
  // Should return: true
  ```

- [ ] **Verify CSS variables accessible**
  ```javascript
  getComputedStyle(document.documentElement).getPropertyValue('--aura-primary')
  // Should return: "#3b82f6" or "rgb(59, 130, 246)"
  ```

## Component Testing

### Button Component

- [ ] **Create test page with buttons**
  - Create new page in WordPress
  - Add content with button components
  
  ```php
  <x-button variant="primary" size="sm">Small Primary</x-button>
  <x-button variant="primary" size="md">Medium Primary</x-button>
  <x-button variant="primary" size="lg">Large Primary</x-button>
  <x-button variant="secondary">Secondary Button</x-button>
  <x-button variant="custom-primary">Custom Primary</x-button>
  <x-button variant="custom-secondary">Custom Secondary</x-button>
  ```

- [ ] **Verify button rendering**
  - All buttons should display correctly
  - Size variants should show different sizes
  - Colors should match variants

- [ ] **Test button interactions**
  - Hover over buttons (should show hover effects)
  - Click buttons (should show active state)
  - Focus buttons with keyboard (should show focus ring)

### Card Component

- [ ] **Create test page with cards**
  ```php
  <x-card title="Test Card" :hover="true">
    Card content
  </x-card>
  
  <x-card variant="custom" title="Custom Card">
    Custom styled card
  </x-card>
  ```

- [ ] **Verify card rendering**
  - Cards should display with proper styling
  - Titles should appear if provided
  - Custom variant should show different styling

- [ ] **Test card hover**
  - Hover over cards with `:hover="true"`
  - Should see hover effect (shadow/transform)

### Demo Template

- [ ] **Create demo page**
  - Create new page in WordPress
  - Assign "CSS Namespacing Demo" template from page attributes
  - Publish page

- [ ] **Verify demo page loads**
  - Visit the demo page
  - Should see multiple sections with examples

- [ ] **Test all demo sections**
  - [ ] Standard Tailwind Components section
  - [ ] Custom Namespaced Components section
  - [ ] Button Variations section
  - [ ] Custom Utility Classes section
  - [ ] Technical Details section

- [ ] **Verify all components work**
  - All cards should render
  - All buttons should be clickable
  - Hover effects should work
  - Text gradients should display
  - Custom backgrounds should show

## Browser Testing

### Chrome/Edge

- [ ] **Open demo page in Chrome**
- [ ] **Check DevTools → Elements**
  - Inspect `.aura-theme` on body
  - Inspect component classes
  - Verify computed styles

- [ ] **Check DevTools → Console**
  ```javascript
  // Test namespace
  document.body.classList.contains('aura-theme')
  
  // Test CSS variables
  getComputedStyle(document.documentElement).getPropertyValue('--aura-primary')
  
  // Test custom classes
  document.querySelector('.custom-card')
  ```

- [ ] **Check custom scrollbar**
  - Should see styled scrollbar (if content overflows)

### Firefox

- [ ] **Open demo page in Firefox**
- [ ] **Verify all components render correctly**
- [ ] **Check browser console (same tests as Chrome)**

### Safari (if available)

- [ ] **Open demo page in Safari**
- [ ] **Verify webkit-specific features**
  - Scrollbar styling
  - Text gradient effects

## Responsive Testing

- [ ] **Test mobile viewport (375px)**
  - Components should stack vertically
  - Grid should show 1 column
  - Text should be readable

- [ ] **Test tablet viewport (768px)**
  - Grid should show 2 columns
  - Spacing should adjust appropriately

- [ ] **Test desktop viewport (1024px+)**
  - Grid should show 3 columns
  - Full layout should display

## Performance Testing

- [ ] **Check CSS file size**
  ```bash
  ls -lh public/build/assets/app-*.css
  # Should be reasonable size (< 200KB for typical setup)
  ```

- [ ] **Test page load time**
  - Open DevTools → Network tab
  - Reload page
  - CSS should load quickly (< 100ms typically)

- [ ] **Verify no duplicate CSS**
  - Check that styles aren't duplicated
  - Tailwind should purge unused utilities

## Functionality Testing

### Mixing Tailwind and Custom Classes

- [ ] **Create test element**
  ```html
  <div class="flex justify-between p-4 custom-card">
    Mixed classes
  </div>
  ```

- [ ] **Verify both styles apply**
  - Tailwind utilities (flex, justify-between, p-4) should work
  - Custom class (custom-card) should work
  - No conflicts should occur

### CSS Variable Usage

- [ ] **Test variable in custom CSS**
  - Custom classes using `var(--aura-primary)` should work
  - Colors should match defined values

- [ ] **Test variable in inline styles**
  ```html
  <div style="background: var(--aura-primary);">
    CSS variable test
  </div>
  ```

### Pseudo-Classes

- [ ] **Test escaped pseudo-classes**
  ```html
  <div class="hover:custom-shadow">
    Hover me
  </div>
  ```
  - Hover should apply custom shadow effect

## Error Testing

### Without Namespace

- [ ] **Temporarily remove namespace from body**
  ```php
  <!-- Change body_class('aura-theme') to body_class() -->
  ```

- [ ] **Verify custom classes don't apply**
  - `.custom-card` should not have custom styling
  - Tailwind utilities should still work

- [ ] **Restore namespace**
  ```php
  <!-- Change back to body_class('aura-theme') -->
  ```

### Build Errors

- [ ] **Test with syntax error in custom.css**
  - Add invalid CSS temporarily
  - Build should fail with clear error
  - Fix error and rebuild

- [ ] **Test with missing import**
  - Comment out `@import "./custom.css"` in app.css
  - Build should succeed but custom classes won't work
  - Restore import

## Documentation Verification

- [ ] **Review implementation guide**
  - Open `resources/CSS_NAMESPACING_IMPLEMENTATION.md`
  - Verify all sections are accurate
  - Test code examples

- [ ] **Review quick reference**
  - Open `resources/CSS_QUICK_REFERENCE.md`
  - Verify examples work as shown
  - Test component usage patterns

- [ ] **Review architecture diagram**
  - Open `docs/CSS_ARCHITECTURE_DIAGRAM.md`
  - Verify flow matches actual implementation

## Final Verification

- [ ] **All CSS files created**
  - app.css (modified)
  - custom.css (new)
  - editor.css (existing)

- [ ] **All components created**
  - button.blade.php
  - card.blade.php

- [ ] **All templates created**
  - template-css-demo.blade.php

- [ ] **All documentation created**
  - CSS_NAMESPACING_IMPLEMENTATION.md
  - CSS_QUICK_REFERENCE.md
  - CSS_ARCHITECTURE_DIAGRAM.md
  - CSS_NAMESPACING_IMPLEMENTATION_SUMMARY.md

- [ ] **Vite configuration correct**
  - Plugin order: tailwindcss() before laravel()

- [ ] **No console errors**
  - JavaScript console clean
  - No CSS parsing errors

- [ ] **HMR working**
  - Make change to CSS
  - Page updates without full reload

## Success Criteria

✅ **All checks above should pass**

✅ **Build completes without errors** (CSS linter warnings for Tailwind v4 directives are expected)

✅ **Demo page displays correctly** with all components working

✅ **Namespace class on body** enables custom styles

✅ **Tailwind utilities work** everywhere without namespace

✅ **Components mix** Tailwind and custom classes successfully

✅ **Documentation is complete** and accurate

✅ **Performance is acceptable** (CSS file size, load time)

## Troubleshooting Guide

If any checks fail, refer to:
1. `resources/CSS_NAMESPACING_IMPLEMENTATION.md` - Full implementation details
2. `resources/CSS_QUICK_REFERENCE.md` - Common patterns and solutions
3. `docs/TAILWIND_CSS_NAMESPACING_GUIDE.md` - Original comprehensive guide

## Notes

- CSS linter warnings about `@source`, `@apply`, `@layer` are expected - these are Tailwind v4 specific directives
- Custom scrollbar styling only works in Webkit browsers (Chrome, Safari, Edge)
- Text gradient effects require `-webkit-` prefix for `background-clip`
- HMR may require browser cache clear after initial setup

## Sign-Off

- [ ] All tests passed
- [ ] Documentation reviewed
- [ ] Demo page working
- [ ] Ready for development use

**Tested by:** _________________  
**Date:** _________________  
**Notes:** _________________
