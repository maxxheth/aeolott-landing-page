<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class PortfolioProjectFieldGroup implements AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_portfolio_project_details',
            'title' => 'Portfolio Project Details',
            'fields' => [
                [
                    'key' => 'field_project_description',
                    'label' => 'Project Description',
                    'name' => 'project_description',
                    'type' => 'wysiwyg',
                    'instructions' => 'Enter a detailed description of the project',
                    'required' => 0,
                    'tabs' => 'all',
                    'toolbar' => 'full',
                    'media_upload' => 1,
                ],
                [
                    'key' => 'field_project_short_description',
                    'label' => 'Short Description',
                    'name' => 'project_short_description',
                    'type' => 'textarea',
                    'instructions' => 'Brief summary for use in project listings (150 characters max)',
                    'required' => 0,
                    'rows' => 3,
                    'maxlength' => 150,
                ],
                [
                    'key' => 'field_project_location',
                    'label' => 'Location',
                    'name' => 'project_location',
                    'type' => 'text',
                    'instructions' => 'City, State format (e.g., Dallas, TX)',
                ],
                [
                    'key' => 'field_project_services',
                    'label' => 'Services Provided',
                    'name' => 'project_services',
                    'type' => 'repeater',
                    'instructions' => 'List the services provided for this project',
                    'layout' => 'table',
                    'button_label' => 'Add Service',
                    'sub_fields' => [
                        [
                            'key' => 'field_project_service',
                            'label' => 'Service',
                            'name' => 'service',
                            'type' => 'text',
                        ],
                    ],
                ],
                [
                    'key' => 'field_project_gallery',
                    'label' => 'Project Gallery',
                    'name' => 'project_gallery',
                    'type' => 'gallery',
                    'instructions' => 'Upload images for the project gallery',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'library' => 'all',
                ],
                [
                    'key' => 'field_is_featured',
                    'label' => 'Featured Project',
                    'name' => 'is_featured',
                    'type' => 'true_false',
                    'instructions' => 'Set this project as featured on the portfolio page',
                    'ui' => 1,
                ],
                [
                    'key' => 'field_project_completion_date',
                    'label' => 'Project Completion Date',
                    'name' => 'project_completion_date',
                    'type' => 'date_picker',
                    'instructions' => 'When was this project completed?',
                    'display_format' => 'F j, Y',
                    'return_format' => 'Y-m-d',
                ],
                [
                    'key' => 'field_project_client',
                    'label' => 'Client Name',
                    'name' => 'project_client',
                    'type' => 'text',
                    'instructions' => 'Name of the client (optional)',
                ],
                [
                    'key' => 'field_project_size',
                    'label' => 'Project Size/Scope',
                    'name' => 'project_size',
                    'type' => 'text',
                    'instructions' => 'Size or scope of the project (e.g., "5 acres", "15,000 sq ft")',
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'portfolio-project',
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
