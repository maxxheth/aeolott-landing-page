<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class FeaturedProjectFieldGroup implements AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_featured_project_details',
            'title' => 'Featured Project Details',
            'fields' => [
                [
                    'key' => 'field_featured_project_category',
                    'label' => 'Project Category',
                    'name' => 'featured_project_category',
                    'type' => 'text',
                    'instructions' => 'Category label shown on the card (e.g., Corporate, Retail).',
                    'placeholder' => 'e.g., Corporate',
                ],
                [
                    'key' => 'field_featured_project_description',
                    'label' => 'Project Description',
                    'name' => 'featured_project_description',
                    'type' => 'textarea',
                    'instructions' => 'Short description displayed on the project card.',
                    'rows' => 4,
                ],
                [
                    'key' => 'field_featured_project_link',
                    'label' => 'Project Link',
                    'name' => 'featured_project_link',
                    'type' => 'relationship',
                    'instructions' => 'Link for the "View Project Details" button. Select the full portfolio project or relevant page.',
                    'post_type' => ['portfolio-project', 'page'],
                    'filters' => ['search', 'post_type'],
                    'return_format' => 'id',
                    'max' => 1,
                ],
                [
                    'key' => 'field_featured_project_order',
                    'label' => 'Display Order',
                    'name' => 'featured_project_order',
                    'type' => 'number',
                    'instructions' => 'Set the display order on the homepage (lower numbers appear first).',
                    'default_value' => 0,
                    'min' => 0,
                    'step' => 1,
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'featured-project',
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
