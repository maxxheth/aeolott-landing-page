{{--
  Template Name: CSS Namespacing Demo
  
  This template demonstrates the proper use of:
  - Tailwind utility classes (available everywhere)
  - Namespaced custom classes (requires .aura-theme parent, automatically added to body)
  - Components that mix both approaches
--}}

@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-12 max-w-6xl">
    
    {{-- Header --}}
    <header class="mb-12 text-center">
      <h1 class="text-4xl font-bold mb-4 text-gradient">
        CSS Namespacing Demo
      </h1>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto">
        This page demonstrates Tailwind CSS v4 with properly namespaced custom styles.
        The <code class="px-2 py-1 bg-gray-100 rounded">.aura-theme</code> class on the body element enables custom namespaced styles.
      </p>
    </header>

    {{-- Section 1: Standard Tailwind Components --}}
    <section class="mb-16">
      <h2 class="text-2xl font-bold mb-6">Standard Tailwind Components</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <x-card title="Default Card" :hover="true">
          <p class="text-gray-600">
            This card uses standard Tailwind utility classes from the <code class="text-sm bg-gray-100 px-1">@layer components</code> definition.
          </p>
        </x-card>

        <x-card title="Another Card" :hover="true">
          <p class="text-gray-600 mb-4">
            Cards can contain any content and use Tailwind's responsive grid system.
          </p>
          <x-button variant="primary" size="sm">
            Learn More
          </x-button>
        </x-card>

        <x-card title="Third Card" :hover="true">
          <p class="text-gray-600 mb-4">
            These components work without requiring the namespace class.
          </p>
          <x-button variant="secondary" size="sm">
            View Details
          </x-button>
        </x-card>

      </div>
    </section>

    {{-- Section 2: Custom Namespaced Components --}}
    <section class="mb-16">
      <h2 class="text-2xl font-bold mb-6">Custom Namespaced Components</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <x-card variant="custom" title="Custom Card">
          <p class="text-gray-600 mb-4">
            This card uses the <code class="text-sm bg-gray-100 px-1">.custom-card</code> class from custom.css.
            It only works because <code class="text-sm bg-gray-100 px-1">.aura-theme</code> is on the body.
          </p>
          <x-button variant="custom-primary" size="sm">
            Custom Button
          </x-button>
        </x-card>

        <x-card variant="custom" title="Hover Effect">
          <p class="text-gray-600 mb-4">
            Custom cards have built-in hover effects defined in the namespaced CSS.
          </p>
          <x-button variant="custom-secondary" size="sm">
            Try Hover
          </x-button>
        </x-card>

        <x-card variant="custom" title="Mixed Styles">
          <p class="text-custom-primary font-semibold mb-2">
            Custom color utility
          </p>
          <p class="text-gray-600">
            This demonstrates mixing Tailwind utilities with custom namespaced classes.
          </p>
        </x-card>

      </div>
    </section>

    {{-- Section 3: Button Variations --}}
    <section class="mb-16">
      <h2 class="text-2xl font-bold mb-6">Button Variations</h2>
      
      <div class="space-y-6">
        {{-- Tailwind-based buttons --}}
        <div class="p-6 bg-gray-50 rounded-lg">
          <h3 class="text-lg font-semibold mb-4">Tailwind-Based Buttons</h3>
          <div class="flex flex-wrap gap-4">
            <x-button variant="primary" size="sm">Small Primary</x-button>
            <x-button variant="primary" size="md">Medium Primary</x-button>
            <x-button variant="primary" size="lg">Large Primary</x-button>
            <x-button variant="secondary" size="md">Secondary</x-button>
          </div>
        </div>

        {{-- Custom namespaced buttons --}}
        <div class="p-6 bg-gray-50 rounded-lg">
          <h3 class="text-lg font-semibold mb-4">Custom Namespaced Buttons</h3>
          <div class="flex flex-wrap gap-4">
            <x-button variant="custom-primary" size="sm">Small Custom</x-button>
            <x-button variant="custom-primary" size="md">Medium Custom</x-button>
            <x-button variant="custom-primary" size="lg">Large Custom</x-button>
            <x-button variant="custom-secondary" size="md">Custom Secondary</x-button>
          </div>
        </div>
      </div>
    </section>

    {{-- Section 4: Custom Utility Classes --}}
    <section class="mb-16">
      <h2 class="text-2xl font-bold mb-6">Custom Utility Classes</h2>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="p-6 bg-white rounded-lg shadow-md">
          <h3 class="text-lg font-semibold mb-4">Text Utilities</h3>
          <p class="text-custom-primary mb-2">Custom primary color text</p>
          <p class="text-custom-secondary mb-2">Custom secondary color text</p>
          <p class="text-gradient text-2xl font-bold">Gradient text effect</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow-md">
          <h3 class="text-lg font-semibold mb-4">Background Utilities</h3>
          <div class="bg-custom-primary text-white p-4 rounded mb-2">
            Custom primary background
          </div>
          <div class="bg-custom-secondary text-white p-4 rounded mb-2">
            Custom secondary background
          </div>
          <div class="bg-gradient-custom text-white p-4 rounded">
            Gradient background
          </div>
        </div>

      </div>
    </section>

    {{-- Section 5: Technical Details --}}
    <section class="mb-16">
      <h2 class="text-2xl font-bold mb-6">Technical Implementation</h2>
      
      <div class="bg-gray-50 rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">CSS Import Order (app.css)</h3>
        <pre class="bg-gray-900 text-gray-100 p-4 rounded overflow-x-auto"><code>/* 1. Import Tailwind base styles */
@import "tailwindcss";

/* 2. Import custom namespaced styles */
@import "./custom.css";

/* 3. Import Tailwind configuration */
@import "../../tailwind.config.css";

/* 4. Source directories for Tailwind to scan */
@source "../views/";
@source "../../app/";</code></pre>
        
        <h3 class="text-lg font-semibold mb-4 mt-6">Namespace Class on Body</h3>
        <pre class="bg-gray-900 text-gray-100 p-4 rounded overflow-x-auto"><code>&lt;body @php(body_class('aura-theme'))&gt;</code></pre>
        
        <h3 class="text-lg font-semibold mb-4 mt-6">Custom CSS Structure (custom.css)</h3>
        <pre class="bg-gray-900 text-gray-100 p-4 rounded overflow-x-auto"><code>/* CSS Variables in :root - available everywhere */
:root {
  --aura-primary: #3b82f6;
  /* ... */
}

/* Namespaced components */
.aura-theme .custom-card {
  /* styles only apply with .aura-theme parent */
}

/* Global elements (no namespace needed) */
::selection {
  /* applies document-wide */
}</code></pre>
      </div>
    </section>

  </div>
@endsection
