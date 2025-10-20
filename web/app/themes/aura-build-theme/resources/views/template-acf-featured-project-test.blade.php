{{--
  Template Name: ACF Featured Project Test
  Template Post Type: featured-project
--}}

@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-8">
    <article class="max-w-4xl mx-auto">
      {{-- Page Header --}}
      <header class="mb-12 text-center">
        <h1 class="text-5xl font-bold mb-4">Featured Project Card</h1>
        <p class="text-xl text-gray-600">Preview how this featured project appears on the homepage</p>
      </header>

      {{-- Featured Project Card (Homepage Style) --}}
      <section class="mb-12">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden hover:shadow-2xl transition-shadow duration-300">
          {{-- Card Image --}}
          @if(has_post_thumbnail())
            <div class="relative h-64 overflow-hidden">
              <img 
                src="{{ get_the_post_thumbnail_url(get_the_ID(), 'large') }}" 
                alt="{{ get_the_title() }}"
                class="w-full h-full object-cover"
              >
              
              {{-- Category Badge Overlay --}}
              @if(get_field('featured_project_category'))
                <div class="absolute top-4 left-4">
                  <span class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold shadow-lg">
                    {{ get_field('featured_project_category') }}
                  </span>
                </div>
              @endif

              {{-- Order Badge --}}
              @if(get_field('featured_project_order'))
                <div class="absolute top-4 right-4">
                  <span class="px-3 py-1 bg-white text-gray-800 rounded-full text-sm font-bold shadow-lg">
                    #{{ get_field('featured_project_order') }}
                  </span>
                </div>
              @endif
            </div>
          @endif

          {{-- Card Content --}}
          <div class="p-8">
            <h2 class="text-3xl font-bold mb-4">{{ get_the_title() }}</h2>
            
            @if(get_field('featured_project_description'))
              <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                {{ get_field('featured_project_description') }}
              </p>
            @endif

            {{-- Linked Project Info --}}
            @php($linked_project = get_field('featured_project_link'))
            @if($linked_project)
              @php($linked_id = is_array($linked_project) ? $linked_project[0] : $linked_project)
              <div class="border-t pt-6">
                <p class="text-sm text-gray-500 mb-3">Links to:</p>
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="font-semibold text-lg">{{ get_the_title($linked_id) }}</h3>
                    <p class="text-gray-500 text-sm">{{ get_post_type($linked_id) }}</p>
                  </div>
                  <a 
                    href="{{ get_permalink($linked_id) }}" 
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200"
                  >
                    View Project →
                  </a>
                </div>
              </div>
            @endif
          </div>
        </div>
      </section>

      {{-- Alternative Minimal Card Style --}}
      <section class="mb-12">
        <h2 class="text-2xl font-bold mb-6">Alternative Minimal Card Style</h2>
        <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-lg p-8 border border-blue-100">
          <div class="flex items-start justify-between mb-6">
            <div>
              @if(get_field('featured_project_category'))
                <span class="px-3 py-1 bg-blue-600 text-white rounded-full text-sm font-semibold mb-3 inline-block">
                  {{ get_field('featured_project_category') }}
                </span>
              @endif
              <h3 class="text-2xl font-bold">{{ get_the_title() }}</h3>
            </div>
            
            @if(get_field('featured_project_order'))
              <div class="text-4xl font-bold text-blue-600 opacity-50">
                {{ str_pad(get_field('featured_project_order'), 2, '0', STR_PAD_LEFT) }}
              </div>
            @endif
          </div>

          @if(get_field('featured_project_description'))
            <p class="text-gray-700 mb-6">
              {{ get_field('featured_project_description') }}
            </p>
          @endif

          @if($linked_project)
            <a 
              href="{{ get_permalink($linked_id) }}" 
              class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700"
            >
              Explore this project
              <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </a>
          @endif
        </div>
      </section>

      {{-- Hero Banner Style --}}
      <section class="mb-12">
        <h2 class="text-2xl font-bold mb-6">Hero Banner Style</h2>
        @if(has_post_thumbnail())
          <div class="relative h-96 rounded-lg overflow-hidden">
            <img 
              src="{{ get_the_post_thumbnail_url(get_the_ID(), 'large') }}" 
              alt="{{ get_the_title() }}"
              class="w-full h-full object-cover"
            >
            
            {{-- Overlay Gradient --}}
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/30"></div>
            
            {{-- Content Overlay --}}
            <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
              @if(get_field('featured_project_category'))
                <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-3 inline-block w-fit">
                  {{ get_field('featured_project_category') }}
                </span>
              @endif
              
              <h3 class="text-4xl font-bold mb-4">{{ get_the_title() }}</h3>
              
              @if(get_field('featured_project_description'))
                <p class="text-lg mb-6 max-w-2xl text-white/90">
                  {{ get_field('featured_project_description') }}
                </p>
              @endif

              @if($linked_project)
                <a 
                  href="{{ get_permalink($linked_id) }}" 
                  class="px-8 py-4 bg-white text-gray-900 rounded-lg font-bold hover:bg-gray-100 transition-colors duration-200 w-fit"
                >
                  View Full Project
                </a>
              @endif
            </div>

            @if(get_field('featured_project_order'))
              <div class="absolute top-8 right-8 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-xl">
                <span class="text-2xl font-bold text-gray-800">
                  {{ get_field('featured_project_order') }}
                </span>
              </div>
            @endif
          </div>
        @endif
      </section>

      {{-- Field Details Table --}}
      <section class="mb-12">
        <h2 class="text-2xl font-bold mb-6">ACF Field Values</h2>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Field</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr>
                <td class="px-6 py-4 font-medium text-gray-900">Title</td>
                <td class="px-6 py-4 text-gray-600">{{ get_the_title() }}</td>
              </tr>
              <tr>
                <td class="px-6 py-4 font-medium text-gray-900">Category</td>
                <td class="px-6 py-4 text-gray-600">{{ get_field('featured_project_category') ?: 'Not set' }}</td>
              </tr>
              <tr>
                <td class="px-6 py-4 font-medium text-gray-900">Description</td>
                <td class="px-6 py-4 text-gray-600">{{ get_field('featured_project_description') ?: 'Not set' }}</td>
              </tr>
              <tr>
                <td class="px-6 py-4 font-medium text-gray-900">Display Order</td>
                <td class="px-6 py-4 text-gray-600">{{ get_field('featured_project_order') ?: 'Not set' }}</td>
              </tr>
              <tr>
                <td class="px-6 py-4 font-medium text-gray-900">Linked Project</td>
                <td class="px-6 py-4 text-gray-600">
                  @if($linked_project)
                    {{ get_the_title($linked_id) }} (ID: {{ $linked_id }})
                  @else
                    Not set
                  @endif
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      {{-- Debug Section --}}
      <section class="mt-12 p-6 bg-gray-100 rounded-lg">
        <h3 class="text-lg font-bold mb-4">ACF Debug Info</h3>
        <div class="grid md:grid-cols-2 gap-4 text-sm">
          <div>
            <p><strong>ACF Active:</strong> {{ function_exists('get_field') ? 'Yes ✓' : 'No ✗' }}</p>
            <p><strong>Post ID:</strong> {{ get_the_ID() }}</p>
            <p><strong>Post Type:</strong> {{ get_post_type() }}</p>
          </div>
          <div>
            <p><strong>Has Thumbnail:</strong> {{ has_post_thumbnail() ? 'Yes' : 'No' }}</p>
            <p><strong>Linked Project Type:</strong> {{ $linked_project ? get_post_type($linked_id) : 'None' }}</p>
            <p><strong>Template:</strong> template-acf-featured-project-test.blade.php</p>
          </div>
        </div>
      </section>
    </article>
  </div>
@endsection
