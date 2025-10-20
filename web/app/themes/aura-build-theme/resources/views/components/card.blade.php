{{--
  Card Component
  
  Demonstrates mixing Tailwind utilities with namespaced custom classes
  
  @props
    - title: Card title (optional)
    - variant: 'default' | 'custom' - use 'custom' for namespaced custom-card class
    - hover: boolean - whether to show hover effect
  
  Example usage:
    <x-card title="My Card">
      Card content here
    </x-card>
    
    <x-card variant="custom" :hover="true">
      Custom styled card with hover effect
    </x-card>
--}}

@props([
  'title' => null,
  'variant' => 'default',
  'hover' => false,
])

@php
  // Base classes using Tailwind utilities
  $baseClasses = 'rounded-lg overflow-hidden';
  
  // Variant classes
  $variantClasses = match($variant) {
    // Standard Tailwind-based card
    'default' => 'bg-white shadow-md p-6',
    
    // Custom namespaced card (requires .aura-theme parent)
    'custom' => 'custom-card',
    
    default => 'bg-white shadow-md p-6',
  };
  
  // Hover effect using Tailwind
  $hoverClasses = $hover ? 'transition-all duration-300 hover:shadow-lg hover:-translate-y-1' : '';
  
  $allClasses = trim("$baseClasses $variantClasses $hoverClasses");
@endphp

<div {{ $attributes->merge(['class' => $allClasses]) }}>
  @if($title)
    <h3 class="text-xl font-bold mb-4 text-gray-900">
      {{ $title }}
    </h3>
  @endif
  
  <div class="card-content">
    {{ $slot }}
  </div>
</div>
