{{--
  Template Name: ACF Portfolio Project Test
  Template Post Type: portfolio-project
--}}

@extends('layouts.app')

@section('content')
  <div class="container mx-auto px-4 py-8">
    <article class="max-w-6xl mx-auto">
      {{-- Project Header --}}
      <header class="mb-8">
        <div class="flex items-center gap-4 mb-4">
          @php($categories = get_the_category())
          @if($categories)
            <span class="px-4 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
              {{ $categories[0]->name }}
            </span>
          @endif
          
          @if(get_field('is_featured'))
            <span class="px-4 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
              ⭐ Featured
            </span>
          @endif
        </div>

        <h1 class="text-5xl font-bold mb-4">{{ get_the_title() }}</h1>
        
        {{-- Project Meta --}}
        <div class="flex flex-wrap gap-6 text-gray-600 mb-6">
          @if(get_field('project_location'))
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
              </svg>
              {{ get_field('project_location') }}
            </div>
          @endif
          
          @if(get_field('project_completion_date'))
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
              </svg>
              {{ date('F Y', strtotime(get_field('project_completion_date'))) }}
            </div>
          @endif
          
          @if(get_field('project_size'))
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
              </svg>
              {{ get_field('project_size') }}
            </div>
          @endif
        </div>

        {{-- Short Description --}}
        @if(get_field('project_short_description'))
          <p class="text-xl text-gray-600 leading-relaxed">
            {{ get_field('project_short_description') }}
          </p>
        @endif
      </header>

      {{-- Featured Image --}}
      @if(has_post_thumbnail())
        <div class="mb-12">
          <img 
            src="{{ get_the_post_thumbnail_url(get_the_ID(), 'large') }}" 
            alt="{{ get_the_title() }}"
            class="w-full h-96 object-cover rounded-lg shadow-xl"
          >
        </div>
      @endif

      {{-- Project Description --}}
      @if(get_field('project_description'))
        <section class="mb-12">
          <div class="prose prose-lg max-w-none">
            {!! get_field('project_description') !!}
          </div>
        </section>
      @endif

      {{-- Services Provided --}}
      @if(have_rows('project_services'))
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Services Provided</h2>
          <div class="flex flex-wrap gap-3">
            @while(have_rows('project_services'))
              @php(the_row())
              <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg font-semibold">
                {{ get_sub_field('service') }}
              </span>
            @endwhile
          </div>
        </section>
      @endif

      {{-- Project Gallery --}}
      @php($gallery = get_field('project_gallery'))
      @if($gallery && count($gallery) > 0)
        <section class="mb-12">
          <h2 class="text-3xl font-bold mb-6">Project Gallery</h2>
          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($gallery as $image)
              <div class="aspect-video overflow-hidden rounded-lg shadow-lg group cursor-pointer">
                <img 
                  src="{{ $image['sizes']['large'] ?? $image['url'] }}" 
                  alt="{{ $image['alt'] ?? 'Project image' }}"
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                >
              </div>
            @endforeach
          </div>
        </section>
      @endif

      {{-- Project Details Grid --}}
      <div class="grid md:grid-cols-2 gap-8 mb-12">
        @if(get_field('project_client'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Client</h3>
            <p class="text-gray-600">{{ get_field('project_client') }}</p>
          </div>
        @endif

        @if(get_field('project_challenges'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Challenges</h3>
            <p class="text-gray-600">{{ get_field('project_challenges') }}</p>
          </div>
        @endif

        @if(get_field('project_solutions'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Solutions</h3>
            <p class="text-gray-600">{{ get_field('project_solutions') }}</p>
          </div>
        @endif

        @if(get_field('project_design_approach'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Design Approach</h3>
            <p class="text-gray-600">{{ get_field('project_design_approach') }}</p>
          </div>
        @endif

        @if(get_field('project_materials'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Materials Used</h3>
            <p class="text-gray-600">{{ get_field('project_materials') }}</p>
          </div>
        @endif

        @if(get_field('project_results'))
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-bold mb-2 text-gray-800">Results</h3>
            <p class="text-gray-600">{{ get_field('project_results') }}</p>
          </div>
        @endif
      </div>

      {{-- Client Testimonial --}}
      @if(get_field('project_testimonial'))
        <section class="mb-12 bg-blue-50 p-8 rounded-lg">
          <h2 class="text-2xl font-bold mb-6">Client Testimonial</h2>
          <blockquote class="relative">
            <svg class="absolute top-0 left-0 w-8 h-8 text-blue-200 -mt-4 -ml-4" fill="currentColor" viewBox="0 0 32 32">
              <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"/>
            </svg>
            <p class="text-xl text-gray-700 italic ml-4 mb-4">
              "{{ get_field('project_testimonial') }}"
            </p>
            @if(get_field('project_testimonial_author'))
              <footer class="ml-4">
                <cite class="font-semibold text-gray-900 not-italic">
                  {{ get_field('project_testimonial_author') }}
                </cite>
                @if(get_field('project_testimonial_position'))
                  <span class="text-gray-600"> — {{ get_field('project_testimonial_position') }}</span>
                @endif
              </footer>
            @endif
          </blockquote>
        </section>
      @endif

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
            <p><strong>Featured:</strong> {{ get_field('is_featured') ? 'Yes' : 'No' }}</p>
            <p><strong>Gallery Images:</strong> {{ $gallery ? count($gallery) : 0 }}</p>
            <p><strong>Template:</strong> template-acf-portfolio-test.blade.php</p>
          </div>
        </div>
      </section>
    </article>
  </div>
@endsection
