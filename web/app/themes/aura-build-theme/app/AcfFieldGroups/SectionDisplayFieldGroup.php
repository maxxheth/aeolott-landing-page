<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class SectionDisplayFieldGroup implements AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_section_display_options',
            'title' => 'Section Display Options',
            'fields' => [
                [
                    'key' => 'field_section_title',
                    'label' => 'Section Title',
                    'name' => 'section_title',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_section_content',
                    'label' => 'Section Content',
                    'name' => 'section_content',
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
