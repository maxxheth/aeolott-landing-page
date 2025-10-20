<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class ServicesPageFieldGroup implements AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_services_page_options',
            'title' => 'Services Page Options',
            'fields' => [
                // Hero Section
                [
                    'key' => 'field_hero_tab',
                    'label' => 'Hero Section',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_hero_title',
                    'label' => 'Hero Title',
                    'name' => 'hero_title',
                    'type' => 'text',
                    'default_value' => 'Our Landscaping Services',
                ],
                [
                    'key' => 'field_hero_subtitle',
                    'label' => 'Hero Subtitle',
                    'name' => 'hero_subtitle',
                    'type' => 'textarea',
                    'default_value' => 'Professional solutions for your residential and commercial landscaping needs',
                    'rows' => 3,
                ],
                [
                    'key' => 'field_hero_button_text',
                    'label' => 'Hero Button Text',
                    'name' => 'hero_button_text',
                    'type' => 'text',
                    'default_value' => 'Our Services',
                ],
                [
                    'key' => 'field_hero_button_url',
                    'label' => 'Hero Button URL',
                    'name' => 'hero_button_url',
                    'type' => 'url',
                    'default_value' => '#services',
                ],
                [
                    'key' => 'field_hero_background_image',
                    'label' => 'Hero Background Image',
                    'name' => 'hero_background_image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                
                // Introduction Section
                [
                    'key' => 'field_intro_tab',
                    'label' => 'Introduction Section',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_intro_title',
                    'label' => 'Introduction Title',
                    'name' => 'intro_title',
                    'type' => 'text',
                    'default_value' => 'Comprehensive Landscaping Solutions',
                ],
                [
                    'key' => 'field_intro_subtitle',
                    'label' => 'Introduction Subtitle',
                    'name' => 'intro_subtitle',
                    'type' => 'textarea',
                    'default_value' => 'At Sandoval Landscaping, we offer a complete range of services to transform and maintain your outdoor spaces.',
                    'rows' => 3,
                ],
                [
                    'key' => 'field_intro_content',
                    'label' => 'Introduction Content',
                    'name' => 'intro_content',
                    'type' => 'wysiwyg',
                    'tabs' => 'all',
                    'toolbar' => 'full',
                    'media_upload' => 1,
                ],
                [
                    'key' => 'field_intro_image',
                    'label' => 'Introduction Image',
                    'name' => 'intro_image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                
                // Service Categories
                [
                    'key' => 'field_service_category_tab',
                    'label' => 'Service Categories',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_service_category_title',
                    'label' => 'Service Category Title',
                    'name' => 'service_category_title',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_service_category_subtitle',
                    'label' => 'Service Category Subtitle',
                    'name' => 'service_category_subtitle',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_service_category_description',
                    'label' => 'Service Category Description',
                    'name' => 'service_category_description',
                    'type' => 'textarea',
                    'rows' => 4,
                ],
                [
                    'key' => 'field_service_category_url',
                    'label' => 'Service Category Link URL',
                    'name' => 'service_category_url',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_service_category_image',
                    'label' => 'Service Category Image',
                    'name' => 'service_category_image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                
                // Detailed Services
                [
                    'key' => 'field_detailed_service_tab',
                    'label' => 'Detailed Services',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_detailed_service_title',
                    'label' => 'Detailed Service Title',
                    'name' => 'detailed_service_title',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_detailed_service_subtitle',
                    'label' => 'Detailed Service Subtitle',
                    'name' => 'detailed_service_subtitle',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_detailed_service_description',
                    'label' => 'Detailed Service Description',
                    'name' => 'detailed_service_description',
                    'type' => 'textarea',
                    'rows' => 4,
                ],
                [
                    'key' => 'field_detailed_service_url',
                    'label' => 'Detailed Service Link URL',
                    'name' => 'detailed_service_url',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_detailed_service_image',
                    'label' => 'Detailed Service Image',
                    'name' => 'detailed_service_image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                
                // Testimonials
                [
                    'key' => 'field_testimonial_tab',
                    'label' => 'Testimonials',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_testimonial_quote',
                    'label' => 'Testimonial Quote',
                    'name' => 'testimonial_quote',
                    'type' => 'textarea',
                    'rows' => 4,
                ],
                [
                    'key' => 'field_testimonial_author',
                    'label' => 'Testimonial Author',
                    'name' => 'testimonial_author',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_testimonial_position',
                    'label' => 'Testimonial Position',
                    'name' => 'testimonial_position',
                    'type' => 'text',
                ],
                
                // FAQs
                [
                    'key' => 'field_faq_tab',
                    'label' => 'FAQs',
                    'type' => 'tab',
                ],
                [
                    'key' => 'field_faq_question',
                    'label' => 'FAQ Question',
                    'name' => 'faq_question',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_faq_answer',
                    'label' => 'FAQ Answer',
                    'name' => 'faq_answer',
                    'type' => 'textarea',
                    'rows' => 4,
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'page',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
        ];
    }
}
