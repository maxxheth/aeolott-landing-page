# CSS Architecture Diagram - Aura Build Theme

```
┌─────────────────────────────────────────────────────────────────┐
│                     WordPress Page Request                      │
└─────────────────────────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────┐
│              resources/views/layouts/app.blade.php              │
│                                                                 │
│  <!doctype html>                                                │
│  <html>                                                         │
│    <head>                                                       │
│      @vite(['resources/css/app.css', ...])  ◄────┐             │
│    </head>                                        │             │
│    <body @php(body_class('aura-theme'))>  ◄──────┼─────┐       │
│      @yield('content')                            │     │       │
│    </body>                                        │     │       │
│  </html>                                          │     │       │
└───────────────────────────────────────────────────┼─────┼───────┘
                                                    │     │
                    ┌───────────────────────────────┘     │
                    │                                     │
                    ▼                                     │
┌─────────────────────────────────────────────────────────────────┐
│                   resources/css/app.css                         │
│                                                                 │
│  /* 1. TAILWIND BASE */                                         │
│  @import "tailwindcss";                                         │
│      │                                                           │
│      ├─► Generates utility classes (flex, p-4, text-xl, etc.)   │
│      └─► Available everywhere, no namespace required            │
│                                                                 │
│  /* 2. CUSTOM NAMESPACED STYLES */                              │
│  @import "./custom.css";  ◄────────────────┐                    │
│      │                                      │                   │
│      ├─► Scoped under .aura-theme          │                   │
│      ├─► Custom components and utilities   │                   │
│      └─► Only works with namespace parent ─┼───┐               │
│                                             │   │               │
│  /* 3. TAILWIND CONFIGURATION */            │   │               │
│  @import "../../tailwind.config.css";       │   │               │
│      │                                      │   │               │
│      ├─► @theme customizations             │   │               │
│      ├─► Custom colors, spacing, etc.      │   │               │
│      └─► @layer utilities and components   │   │               │
│                                             │   │               │
│  /* 4. SOURCE SCANNING */                   │   │               │
│  @source "../views/";                       │   │               │
│  @source "../../app/";                      │   │               │
│                                             │   │               │
│  /* 5. CUSTOM LAYERS */                     │   │               │
│  @layer components {                        │   │               │
│    .btn { @apply ...; }  ◄─────────────────┼───┼───┐           │
│  }                                          │   │   │           │
└─────────────────────────────────────────────┼───┼───┼───────────┘
                                              │   │   │
                                              │   │   │
        ┌─────────────────────────────────────┘   │   │
        ▼                                         │   │
┌─────────────────────────────────────────────────────────────────┐
│                  resources/css/custom.css                       │
│                                                                 │
│  /* GLOBAL CSS VARIABLES */                                     │
│  :root {                                                        │
│    --aura-primary: #3b82f6;  ◄──────────────────────────┐       │
│    --aura-secondary: #8b5cf6;                           │       │
│    --aura-shadow-md: 0 4px 6px...                       │       │
│  }  │                                                   │       │
│      └─► Available everywhere ─────────────────────────┼───┐   │
│                                                         │   │   │
│  /* NAMESPACED COMPONENTS */                            │   │   │
│  .aura-theme .custom-card {  ◄──────────────────────────┼───┼─┐ │
│    background: var(--aura-light);  ◄────────────────────┘   │ │ │
│    box-shadow: var(--aura-shadow-md);                       │ │ │
│  }  │                                                       │ │ │
│      └─► Only works inside .aura-theme parent ──────────────┼─┼─┤
│                                                             │ │ │
│  .aura-theme .custom-btn-primary {                          │ │ │
│    background: var(--aura-primary);                         │ │ │
│    color: white;                                            │ │ │
│  }                                                          │ │ │
│                                                             │ │ │
│  /* PSEUDO-CLASSES (ESCAPED) */                             │ │ │
│  .aura-theme .hover\:custom-shadow:hover {                  │ │ │
│    box-shadow: var(--aura-shadow-lg);                       │ │ │
│  }                                                          │ │ │
│                                                             │ │ │
│  /* GLOBAL ELEMENTS */                                      │ │ │
│  ::selection {                                              │ │ │
│    background-color: var(--aura-primary);                   │ │ │
│  }                                                          │ │ │
└─────────────────────────────────────────────────────────────┼─┼─┘
                                                              │ │
                ┌─────────────────────────────────────────────┘ │
                │                                               │
                ▼                                               │
┌─────────────────────────────────────────────────────────────────┐
│                     COMPILED CSS OUTPUT                         │
│                                                                 │
│  /* Tailwind Utilities - Always Available */                   │
│  .flex { display: flex; }                                      │
│  .p-4 { padding: 1rem; }                                       │
│  .text-xl { font-size: 1.25rem; }                              │
│  ...thousands of utilities...                                  │
│                                                                 │
│  /* Tailwind Components - Always Available */                  │
│  .btn { padding: 1rem...; }  ◄──────────────────────────────────┤
│  .btn-primary { background: #3b82f6; }  ◄───────────────────────┤
│                                                                 │
│  /* Custom Namespaced - Requires .aura-theme Parent */          │
│  .aura-theme .custom-card { background: #f9fafb; ... }  ◄───────┤
│  .aura-theme .custom-btn-primary { ... }                        │
│  .aura-theme .text-gradient { ... }                             │
│                                                                 │
│  /* Global Elements */                                          │
│  ::selection { background-color: #3b82f6; }                     │
│  ::-webkit-scrollbar { width: 10px; }                           │
└─────────────────────────────────────────────────────────────────┘
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────┐
│                      RENDERED HTML OUTPUT                       │
│                                                                 │
│  <body class="aura-theme page-id-123 ... wp-classes">           │
│                                                                 │
│    <!-- Tailwind utilities work everywhere -->                 │
│    <div class="flex justify-between p-4">                       │
│                                                                 │
│      <!-- Mixing Tailwind + Custom namespaced -->              │
│      <div class="text-xl font-bold text-gradient">             │
│        Gradient Text  (text-gradient requires .aura-theme)     │
│      </div>                                                     │
│                                                                 │
│      <!-- Component using both approaches -->                  │
│      <x-button variant="custom-primary" size="lg">             │
│        <!-- Compiles to: -->                                   │
│        <button class="inline-flex px-6 py-3                     │
│                       custom-btn custom-btn-primary">          │
│          Click Me                                              │
│        </button>                                               │
│      </x-button>                                               │
│                                                                 │
│    </div>                                                       │
│                                                                 │
│    <!-- Custom card with Tailwind spacing -->                  │
│    <x-card variant="custom" class="mt-8">                      │
│      <!-- Compiles to: -->                                     │
│      <div class="rounded-lg overflow-hidden                    │
│                  custom-card mt-8">                            │
│        Card Content                                            │
│      </div>                                                    │
│    </x-card>                                                   │
│                                                                 │
│  </body>                                                        │
└─────────────────────────────────────────────────────────────────┘


┌─────────────────────────────────────────────────────────────────┐
│                       CLASS AVAILABILITY                        │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ✅ ALWAYS AVAILABLE (No namespace required)                    │
│     • All Tailwind utilities: flex, p-4, text-xl, bg-blue-500  │
│     • Tailwind components: .btn, .btn-primary                  │
│     • CSS variables: var(--aura-primary)                       │
│                                                                 │
│  🔒 NAMESPACE REQUIRED (.aura-theme parent)                     │
│     • Custom components: .custom-card, .custom-btn-*           │
│     • Custom utilities: .text-gradient, .bg-gradient-custom    │
│     • Pseudo-classes: .hover\:custom-shadow                    │
│                                                                 │
│  🌐 GLOBAL (Applied document-wide)                              │
│     • Element styles: ::selection, ::-webkit-scrollbar         │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘


┌─────────────────────────────────────────────────────────────────┐
│                       COMPONENT FLOW                            │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  Template Usage:                                                │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │ <x-button variant="custom-primary" size="lg">            │  │
│  │   Click Me                                               │  │
│  │ </x-button>                                              │  │
│  └──────────────────────────────────────────────────────────┘  │
│                         │                                       │
│                         ▼                                       │
│  Component Processing:                                          │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │ resources/views/components/button.blade.php              │  │
│  │                                                          │  │
│  │ @php                                                     │  │
│  │   $baseClasses = 'inline-flex items-center...'  ← Tailwind │
│  │   $sizeClasses = 'px-6 py-3 text-lg'  ← Tailwind        │  │
│  │   $variantClasses = 'custom-btn custom-btn-primary'  ← Custom│
│  │ @endphp                                                  │  │
│  └──────────────────────────────────────────────────────────┘  │
│                         │                                       │
│                         ▼                                       │
│  Rendered HTML:                                                 │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │ <button class="inline-flex items-center justify-center  │  │
│  │                px-6 py-3 text-lg font-medium            │  │
│  │                rounded-lg transition-all                │  │
│  │                custom-btn custom-btn-primary            │  │
│  │                focus:ring-2 focus:ring-blue-500">       │  │
│  │   Click Me                                              │  │
│  │ </button>                                               │  │
│  └──────────────────────────────────────────────────────────┘  │
│                         │                                       │
│                         ▼                                       │
│  Applied Styles (because .aura-theme on body):                 │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │ From Tailwind: flex layout, padding, text size, etc.    │  │
│  │ From custom.css: custom button styling, colors, effects │  │
│  │ Result: Fully styled button with both approaches        │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

## Key Takeaways

1. **Import Order is Critical**
   - Tailwind base → Custom CSS → Tailwind config → Sources → Layers

2. **Namespace Enables Custom Styles**
   - `.aura-theme` on body activates all namespaced classes
   - Without it, only Tailwind utilities work

3. **CSS Variables are Global**
   - Defined in `:root`, accessible everywhere
   - Can be used in both Tailwind config and custom CSS

4. **Components Mix Both Approaches**
   - Tailwind for layout, spacing, responsive design
   - Custom namespaced for brand-specific styling
   - Freely combine in same element

5. **Build Process**
   - Vite processes all CSS through Tailwind v4 plugin
   - Output is single optimized CSS file
   - HMR works for rapid development
