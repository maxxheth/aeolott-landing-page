{{--
  Button Component
  
  Demonstrates mixing Tailwind utilities with namespaced custom classes
  
  @props
    - variant: 'primary' | 'secondary' | 'custom-primary' | 'custom-secondary'
    - size: 'sm' | 'md' | 'lg'
    - type: 'button' | 'submit' | 'reset'
  
  Example usage:
    <x-button variant="primary" size="lg">Click Me</x-button>
    <x-button variant="custom-primary" class="mt-4">Custom Styled</x-button>
--}}

@props([
  'variant' => 'primary',
  'size' => 'md',
  'type' => 'button',
])

@php
  // Base classes using Tailwind utilities
  $baseClasses = 'inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';
  
  // Size classes (Tailwind utilities)
  $sizeClasses = match($size) {
    'sm' => 'px-3 py-1.5 text-sm',
    'lg' => 'px-6 py-3 text-lg',
    default => 'px-4 py-2 text-base',
  };
  
  // Variant classes - mix of Tailwind and namespaced custom classes
  $variantClasses = match($variant) {
    // Standard Tailwind-based variants
    'primary' => 'btn-primary',
    'secondary' => 'btn-secondary',
    
    // Custom namespaced variants (requires .aura-theme parent)
    'custom-primary' => 'custom-btn custom-btn-primary',
    'custom-secondary' => 'custom-btn custom-btn-secondary',
    
    default => 'btn-primary',
  };
  
  // Focus ring color based on variant
  $focusClasses = match($variant) {
    'custom-primary', 'custom-secondary' => 'focus:ring-blue-500',
    default => 'focus:ring-blue-500',
  };
  
  $allClasses = "$baseClasses $sizeClasses $variantClasses $focusClasses";
@endphp

<button 
  type="{{ $type }}"
  {{ $attributes->merge(['class' => $allClasses]) }}
>
  {{ $slot }}
</button>
