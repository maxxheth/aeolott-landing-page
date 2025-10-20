<?php

namespace App\Factories;

use App\Contracts\AcfFieldGroupTemplate;

class AcfFieldGroupFactory
{
    /**
     * Array of AcfFieldGroupTemplate instances
     *
     * @var array<AcfFieldGroupTemplate>
     */
    protected $templates = [];

    /**
     * Constructor that accepts templates via dependency injection
     *
     * @param array<AcfFieldGroupTemplate> $templates
     */
    public function __construct(array $templates = [])
    {
        $this->templates = $templates;
    }

    /**
     * Add a template to the factory
     *
     * @param AcfFieldGroupTemplate $template
     * @return $this
     */
    public function addTemplate(AcfFieldGroupTemplate $template): self
    {
        $this->templates[] = $template;
        return $this;
    }

    /**
     * Register all ACF field groups
     *
     * @return void
     */
    public function register(): void
    {
        foreach ($this->templates as $template) {
            $fieldGroup = $template->getFieldGroup();
            
            if (function_exists('acf_add_local_field_group')) {
                \acf_add_local_field_group($fieldGroup);
            }
        }
    }

    /**
     * Static method for backward compatibility and easier usage
     *
     * @return void
     */
    public static function registerAll(): void
    {
        $factory = app(AcfFieldGroupFactory::class);
        $factory->register();
    }
}
