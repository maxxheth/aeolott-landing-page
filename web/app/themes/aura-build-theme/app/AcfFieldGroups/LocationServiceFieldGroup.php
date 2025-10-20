<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class LocationServiceFieldGroup implements AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_location_service_details',
            'title' => 'Location Service Details',
            'fields' => [
                [
                    'key' => 'field_base_service',
                    'label' => 'Base Service',
                    'name' => 'base_service',
                    'type' => 'relationship',
                    'instructions' => 'Select the base service to inherit data from. Fields below will override the base service data.',
                    'required' => 1,
                    'post_type' => ['service'],
                    'filters' => ['search'],
                    'return_format' => 'id',
                    'max' => 1,
                ],
                [
                    'key' => 'field_related_location',
                    'label' => 'Related Location',
                    'name' => 'related_location',
                    'type' => 'relationship',
                    'instructions' => 'Select the location for this service page.',
                    'required' => 1,
                    'post_type' => ['location'],
                    'filters' => ['search'],
                    'return_format' => 'id',
                    'max' => 1,
                ],
                [
                    'key' => 'field_location_specific_heading',
                    'label' => 'Location-Specific Details',
                    'type' => 'message',
                    'message' => 'The fields below will override the data from the selected Base Service.',
                ],
                [
                    'key' => 'field_service_description_override',
                    'label' => 'Description Override',
                    'name' => 'service_description_override',
                    'type' => 'textarea',
                    'instructions' => 'Optional. Overrides the hero description from the base service.',
                    'rows' => 4,
                ],
                [
                    'key' => 'field_service_content_override',
                    'label' => 'Content Override',
                    'name' => 'service_content_override',
                    'type' => 'wysiwyg',
                    'instructions' => 'Optional. Overrides the main content from the base service.',
                    'tabs' => 'all',
                    'toolbar' => 'full',
                    'media_upload' => 1,
                ],
                [
                    'key' => 'field_service_hero_image_override',
                    'label' => 'Hero Image Override',
                    'name' => 'service_hero_image_override',
                    'type' => 'image',
                    'instructions' => 'Optional. Overrides the hero image from the base service.',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'library' => 'all',
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'location_service',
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
