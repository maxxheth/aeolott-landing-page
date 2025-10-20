# ACF Architecture Documentation

## Overview

This theme uses **Advanced Custom Fields (ACF)** with a **factory pattern** for managing custom field groups. The architecture provides a clean, maintainable, and scalable way to define and register ACF field groups using object-oriented programming principles.

---

## Directory Structure

```
app/
├── AcfFieldGroups/              # ACF Field Group Templates
│   ├── FeaturedProjectFieldGroup.php
│   ├── LocationServiceFieldGroup.php
│   ├── PortfolioProjectFieldGroup.php
│   ├── SectionDisplayFieldGroup.php
│   ├── ServiceDetailsFieldGroup.php
│   └── ServicesPageFieldGroup.php
├── Contracts/
│   └── AcfFieldGroupTemplate.php  # Interface for field groups
├── Factories/
│   └── AcfFieldGroupFactory.php   # Factory for registering field groups
└── Providers/
    └── AcfServiceProvider.php     # Service provider for ACF integration
```

---

## Core Components

### 1. **AcfFieldGroupTemplate Interface**
**Location:** `app/Contracts/AcfFieldGroupTemplate.php`

Defines the contract that all ACF field group templates must implement.

```php
interface AcfFieldGroupTemplate
{
    /**
     * Get the ACF field group configuration
     * 
     * @return array
     */
    public function getFieldGroup(): array;
}
```

---

### 2. **AcfFieldGroupFactory**
**Location:** `app/Factories/AcfFieldGroupFactory.php`

The factory class manages and registers all ACF field groups.

**Key Methods:**
- `__construct(array $templates = [])` - Accepts templates via dependency injection
- `addTemplate(AcfFieldGroupTemplate $template)` - Adds a field group template
- `register()` - Registers all field groups with ACF
- `registerAll()` - Static method for convenience

**Usage Example:**
```php
$factory = new AcfFieldGroupFactory();
$factory->addTemplate(new ServiceDetailsFieldGroup())
        ->addTemplate(new PortfolioProjectFieldGroup())
        ->register();
```

---

### 3. **AcfServiceProvider**
**Location:** `app/Providers/AcfServiceProvider.php`

Handles the registration and bootstrapping of ACF field groups.

**What it does:**
- Registers the `AcfFieldGroupFactory` as a singleton
- Adds all field group templates to the factory
- Hooks into ACF's initialization to register field groups

**Registered Field Groups:**
1. ServiceDetailsFieldGroup
2. SectionDisplayFieldGroup
3. ServicesPageFieldGroup
4. PortfolioProjectFieldGroup
5. FeaturedProjectFieldGroup
6. LocationServiceFieldGroup

---

## Field Group Templates

### 1. **ServiceDetailsFieldGroup**
**Purpose:** Manages service-specific custom fields

**Fields:**
- `service_description` - Short description (textarea)
- `service_content` - Main content (WYSIWYG)
- `service_hero_image` - Hero image (image)
- `service_features` - Service features (repeater)
- `service_benefits` - Benefits list (repeater)
- `service_process_steps` - Process steps (repeater)
- `related_services` - Related services (relationship)
- `service_faqs` - FAQs (relationship)

**Applied to:** Custom post type `service`

---

### 2. **SectionDisplayFieldGroup**
**Purpose:** Controls section visibility on pages

**Fields:**
- `section_display_enabled` - Enable/disable section (true/false)
- Various section-specific toggle fields

**Applied to:** Multiple post types and templates

---

### 3. **ServicesPageFieldGroup**
**Purpose:** Custom fields for the Services archive page

**Fields:**
- `hero_title` - Hero section title
- `hero_subtitle` - Hero section subtitle
- `hero_button_text` - CTA button text
- `hero_button_url` - CTA button URL
- `hero_background_image` - Hero background image
- `intro_title` - Introduction title
- `intro_subtitle` - Introduction subtitle
- `intro_content` - Introduction content
- `service_categories` - Service categories (repeater)

**Applied to:** Page template `template-services.blade.php`

---

### 4. **PortfolioProjectFieldGroup**
**Purpose:** Custom fields for portfolio projects

**Fields:**
- `project_location` - Project location
- `project_client` - Client name
- `project_completion_date` - Completion date
- `project_size` - Project size
- `project_description` - Full description
- `project_short_description` - Short description
- `project_services` - Services provided (repeater)
- `project_gallery` - Image gallery (gallery)
- `project_featured` - Featured flag (true/false)

**Applied to:** Custom post type `portfolio-project`

---

### 5. **FeaturedProjectFieldGroup**
**Purpose:** Designates featured portfolio projects

**Fields:**
- `featured_project` - Select featured project (relationship)

**Applied to:** Portfolio page template

---

### 6. **LocationServiceFieldGroup**
**Purpose:** Location-specific service overrides

**Fields:**
- `base_service` - Base service reference (relationship)
- `related_location` - Related location (relationship)
- `service_description_override` - Description override
- `service_content_override` - Content override
- `service_hero_image_override` - Hero image override

**Applied to:** Custom post type `location-service`

---

## Integration

### Bootstrap Process

The ACF system is integrated into the theme through the following steps:

1. **Service Provider Registration** (`functions.php`)
```php
Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
        App\Providers\AcfServiceProvider::class, // ← ACF Provider
    ])
    ->boot();
```

2. **Field Group Registration** (Automatic)
   - ACF's `acf/init` action triggers field group registration
   - Factory iterates through all templates
   - Each template's `getFieldGroup()` method returns configuration
   - Configuration is passed to `acf_add_local_field_group()`

---

## Usage in View Composers

View composers retrieve ACF field values using `get_field()`:

```php
// Example from Service.php composer
protected function getServiceDetailsData()
{
    $post = get_post();
    
    if ($post && function_exists('get_field')) {
        $data['enabled'] = get_field('service_details_enabled', $post->ID);
        $data['heading'] = get_field('service_details_heading', $post->ID);
        $data['content'] = get_field('service_details_content', $post->ID);
        $image = get_field('service_details_image', $post->ID);
        
        if (!empty($image) && is_array($image)) {
            $data['image'] = $image['url'];
        }
    }
    
    return $data;
}
```

---

## Adding New Field Groups

To add a new ACF field group:

### Step 1: Create Field Group Class
```php
<?php

namespace App\AcfFieldGroups;

use App\Contracts\AcfFieldGroupTemplate;

class MyNewFieldGroup implements AcfFieldGroupTemplate
{
    public function getFieldGroup(): array
    {
        return [
            'key' => 'group_my_new_fields',
            'title' => 'My New Fields',
            'fields' => [
                [
                    'key' => 'field_my_field',
                    'label' => 'My Field',
                    'name' => 'my_field',
                    'type' => 'text',
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'post',
                    ],
                ],
            ],
        ];
    }
}
```

### Step 2: Register in AcfServiceProvider
```php
public function register()
{
    $this->app->singleton(AcfFieldGroupFactory::class, function () {
        $factory = new AcfFieldGroupFactory();

        $factory->addTemplate(new ServiceDetailsFieldGroup())
                ->addTemplate(new MyNewFieldGroup()) // ← Add here
                // ... other templates

        return $factory;
    });
}
```

---

## Advantages of This Architecture

### ✅ **Type Safety**
- Interface ensures all field groups implement required methods
- IDE autocompletion and type hints

### ✅ **Maintainability**
- Each field group is isolated in its own class
- Easy to find and modify specific field configurations

### ✅ **Testability**
- Factory pattern allows easy mocking in tests
- Field group classes can be unit tested independently

### ✅ **Scalability**
- Adding new field groups is straightforward
- No manual hook management required

### ✅ **Version Control Friendly**
- Field groups are defined in PHP code
- Can be tracked, reviewed, and versioned
- No database exports needed

### ✅ **Reusability**
- Templates can be extended or composed
- Factory can be reused across projects

---

## Migration from Meta Box

All Meta Box implementations have been replaced with ACF:

| **Meta Box Component** | **ACF Equivalent** | **Status** |
|------------------------|-------------------|-----------|
| `MetaBoxTemplate` interface | `AcfFieldGroupTemplate` interface | ✅ Replaced |
| `MetaBoxFactory` | `AcfFieldGroupFactory` | ✅ Replaced |
| `MetaBoxServiceProvider` | `AcfServiceProvider` | ✅ Replaced |
| `rwmb_meta()` function calls | `get_field()` function calls | ✅ Replaced |
| Meta Box field groups | ACF field groups | ✅ Replaced |

---

## Troubleshooting

### Field Groups Not Appearing
1. Ensure ACF Pro plugin is installed and activated
2. Check that `AcfServiceProvider` is registered in `functions.php`
3. Verify field group `key` is unique
4. Check `location` rules are correct

### Field Values Not Saving
1. Verify field `name` matches `get_field()` calls
2. Check post type/template matches `location` rules
3. Ensure user has permission to edit custom fields

### Factory Not Loading Templates
1. Check template class implements `AcfFieldGroupTemplate`
2. Verify template is added to factory in `AcfServiceProvider`
3. Ensure template file is in correct namespace

---

## Best Practices

1. **Prefix field keys** - Use unique prefixes to avoid conflicts
2. **Document fields** - Add clear instructions for editors
3. **Use return formats** - Specify appropriate return formats for images, relationships, etc.
4. **Group related fields** - Keep related fields in the same field group
5. **Test thoroughly** - Verify fields appear and save correctly on all applicable post types

---

## Resources

- [ACF Documentation](https://www.advancedcustomfields.com/resources/)
- [ACF Field Types](https://www.advancedcustomfields.com/resources/#field-types)
- [ACF Location Rules](https://www.advancedcustomfields.com/resources/custom-location-rules/)
- [Registering Field Groups via PHP](https://www.advancedcustomfields.com/resources/register-fields-via-php/)

---

**Last Updated:** October 18, 2025
