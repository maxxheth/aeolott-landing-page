{{--
  Template Name: ACF Service Test Template
  Template Post Type: service
--}}

@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-8">
    <article class="max-w-4xl mx-auto">
      {{-- Hero Section --}}
      @if(get_field('service_hero_image'))
        <div class="mb-8">
          <img 
            src="{{ get_field('service_hero_image')['url'] }}" 
            alt="{{ get_field('service_hero_image')['alt'] ?? get_the_title() }}"
            class="w-full h-96 object-cover rounded-lg shadow-lg"
          >
        </div>
      @endif

      {{-- Title & Description --}}
      <header class="mb-8">
        <h1 class="text-4xl font-bold mb-4">{{ get_the_title() }}</h1>
        
        @if(get_field('service_description'))
          <p class="text-xl text-gray-600 mb-4">
            {{ get_field('service_description') }}
          </p>
        @endif
      </header>

      {{-- Main Content --}}
      @if(get_field('service_content'))
        <div class="prose prose-lg max-w-none mb-12">
          {!! get_field('service_content') !!}
        </div>
      @endif

      {{-- Service Features --}}
      @if(have_rows('service_features'))
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Key Features</h2>
          <div class="grid md:grid-cols-2 gap-6">
            @while(have_rows('service_features'))
              @php(the_row())
              <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                <div class="flex items-start">
                  <div class="flex-shrink-0 mr-4">
                    <span class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-600 rounded-lg">
                      <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </span>
                  </div>
                  <div class="flex-1">
                    <h3 class="text-xl font-semibold mb-2">{{ get_sub_field('title') }}</h3>
                    <p class="text-gray-600">{{ get_sub_field('description') }}</p>
                    @if(get_sub_field('type'))
                      <span class="inline-block mt-2 px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">
                        {{ get_sub_field('type') }}
                      </span>
                    @endif
                  </div>
                </div>
              </div>
            @endwhile
          </div>
        </section>
      @endif

      {{-- Process Steps --}}
      @if(have_rows('process_steps'))
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-2">
            {{ get_field('process_section_title') ?: 'Our Process' }}
          </h2>
          @if(get_field('process_section_subtitle'))
            <p class="text-xl text-gray-600 mb-6">{{ get_field('process_section_subtitle') }}</p>
          @endif
          
          <div class="space-y-6">
            @php($step_number = 1)
            @while(have_rows('process_steps'))
              @php(the_row())
              <div class="flex items-start bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <div class="flex-shrink-0 mr-4">
                  <span class="inline-flex items-center justify-center w-12 h-12 bg-blue-500 text-white rounded-full font-bold">
                    {{ $step_number++ }}
                  </span>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-semibold mb-2">{{ get_sub_field('step_title') }}</h3>
                  <p class="text-gray-600">{{ get_sub_field('step_description') }}</p>
                  @if(get_sub_field('icon_type') && get_sub_field('icon_type') !== 'default')
                    <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-full">
                      Icon: {{ get_sub_field('icon_type') }}
                    </span>
                  @endif
                </div>
              </div>
            @endwhile
          </div>
        </section>
      @endif

      {{-- Gallery --}}
      @php($gallery = get_field('service_gallery'))
      @if($gallery)
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Gallery</h2>
          <div class="grid md:grid-cols-3 gap-4">
            @foreach($gallery as $image)
              <div class="aspect-square overflow-hidden rounded-lg shadow-md">
                <img 
                  src="{{ $image['url'] }}" 
                  alt="{{ $image['alt'] ?? 'Gallery image' }}"
                  class="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                >
              </div>
            @endforeach
          </div>
        </section>
      @endif

      {{-- Benefits --}}
      @if(have_rows('service_benefits'))
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Benefits</h2>
          <ul class="grid md:grid-cols-2 gap-4">
            @while(have_rows('service_benefits'))
              @php(the_row())
              <li class="flex items-start">
                <svg class="w-6 h-6 text-green-500 mr-2 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-gray-700">{{ get_sub_field('benefit') }}</span>
              </li>
            @endwhile
          </ul>
        </section>
      @endif

      {{-- Related Services --}}
      @php($related_services = get_field('related_services'))
      @if($related_services)
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Related Services</h2>
          <div class="grid md:grid-cols-3 gap-6">
            @foreach($related_services as $related_id)
              @php($related_image = get_field('service_hero_image', $related_id))
              <a href="{{ get_permalink($related_id) }}" class="block bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                @if($related_image)
                  <img 
                    src="{{ $related_image['url'] }}" 
                    alt="{{ get_the_title($related_id) }}"
                    class="w-full h-48 object-cover"
                  >
                @endif
                <div class="p-4">
                  <h3 class="text-lg font-semibold mb-2">{{ get_the_title($related_id) }}</h3>
                  @if(get_field('service_description', $related_id))
                    <p class="text-gray-600 text-sm line-clamp-2">
                      {{ get_field('service_description', $related_id) }}
                    </p>
                  @endif
                </div>
              </a>
            @endforeach
          </div>
        </section>
      @endif

      {{-- Debug Section (Remove in production) --}}
      <section class="mt-12 p-6 bg-gray-100 rounded-lg">
        <h3 class="text-lg font-bold mb-4">ACF Debug Info</h3>
        <div class="space-y-2 text-sm">
          <p><strong>ACF Active:</strong> {{ function_exists('get_field') ? 'Yes ✓' : 'No ✗' }}</p>
          <p><strong>Post ID:</strong> {{ get_the_ID() }}</p>
          <p><strong>Post Type:</strong> {{ get_post_type() }}</p>
          <p><strong>Template:</strong> template-acf-service-test.blade.php</p>
        </div>
      </section>
    </article>
  </div>
@endsection
