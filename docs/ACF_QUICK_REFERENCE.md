# ACF Quick Reference Guide

## Quick Start

### Retrieving Field Values

```php
// Basic field retrieval
$value = get_field('field_name', $post_id);

// Current post (in the loop)
$value = get_field('field_name');

// Options page
$value = get_field('field_name', 'option');
```

### Common Field Types

#### Text/Textarea
```php
$text = get_field('field_name');
echo $text; // String
```

#### WYSIWYG
```php
$content = get_field('field_name');
echo $content; // HTML string
```

#### Image
```php
$image = get_field('field_name');
// Returns array: ['id', 'url', 'alt', 'width', 'height', 'sizes']
echo $image['url'];
```

#### Repeater
```php
$rows = get_field('field_name');
if ($rows) {
    foreach ($rows as $row) {
        echo $row['sub_field_name'];
    }
}
```

#### Relationship
```php
$posts = get_field('field_name');
if ($posts) {
    foreach ($posts as $post) {
        echo get_the_title($post->ID);
    }
}
```

#### True/False
```php
$enabled = get_field('field_name');
if ($enabled) {
    // Do something
}
```

---

## Field Groups in This Theme

### 1. ServiceDetailsFieldGroup
**Applied to:** `service` post type

**Available Fields:**
```php
get_field('service_description', $post_id);     // textarea
get_field('service_content', $post_id);         // wysiwyg
get_field('service_hero_image', $post_id);      // image
get_field('service_features', $post_id);        // repeater
get_field('service_benefits', $post_id);        // repeater
get_field('service_process_steps', $post_id);   // repeater
get_field('related_services', $post_id);        // relationship
get_field('service_faqs', $post_id);            // relationship
```

### 2. SectionDisplayFieldGroup
**Applied to:** Multiple post types

**Available Fields:**
```php
get_field('section_display_enabled', $post_id); // true/false
// Plus various section-specific toggle fields
```

### 3. ServicesPageFieldGroup
**Applied to:** `template-services.blade.php` template

**Available Fields:**
```php
get_field('hero_title', $post_id);              // text
get_field('hero_subtitle', $post_id);           // text
get_field('hero_button_text', $post_id);        // text
get_field('hero_button_url', $post_id);         // url
get_field('hero_background_image', $post_id);   // image
get_field('intro_title', $post_id);             // text
get_field('intro_subtitle', $post_id);          // text
get_field('intro_content', $post_id);           // wysiwyg
get_field('service_categories', $post_id);      // repeater
```

### 4. PortfolioProjectFieldGroup
**Applied to:** `portfolio-project` post type

**Available Fields:**
```php
get_field('project_location', $post_id);         // text
get_field('project_client', $post_id);           // text
get_field('project_completion_date', $post_id);  // date
get_field('project_size', $post_id);             // text
get_field('project_description', $post_id);      // wysiwyg
get_field('project_short_description', $post_id);// textarea
get_field('project_services', $post_id);         // repeater
get_field('project_gallery', $post_id);          // gallery
get_field('project_featured', $post_id);         // true/false
```

### 5. FeaturedProjectFieldGroup
**Applied to:** Portfolio page template

**Available Fields:**
```php
get_field('featured_project', $post_id);         // relationship
```

### 6. LocationServiceFieldGroup
**Applied to:** `location-service` post type

**Available Fields:**
```php
get_field('base_service', $post_id);                    // relationship
get_field('related_location', $post_id);                // relationship
get_field('service_description_override', $post_id);    // textarea
get_field('service_content_override', $post_id);        // wysiwyg
get_field('service_hero_image_override', $post_id);     // image
```

---

## Common Patterns

### Check if Field Exists and Has Value
```php
if (function_exists('get_field')) {
    $value = get_field('field_name', $post_id);
    if (!empty($value)) {
        // Use the value
    }
}
```

### With Fallback Value
```php
$value = get_field('field_name', $post_id) ?: 'Default value';
```

### Image Field with Fallback
```php
$image = get_field('field_name', $post_id);
$image_url = !empty($image) && is_array($image) ? $image['url'] : asset('images/default.jpg');
```

### Repeater Loop
```php
$items = get_field('repeater_name', $post_id);
if ($items && is_array($items)) {
    foreach ($items as $item) {
        $title = $item['title'] ?? '';
        $description = $item['description'] ?? '';
        // Process item
    }
}
```

### Relationship Field Loop
```php
$related_posts = get_field('relationship_name', $post_id);
if ($related_posts) {
    foreach ($related_posts as $related_post) {
        $title = get_the_title($related_post->ID);
        $url = get_permalink($related_post->ID);
        // Process related post
    }
}
```

---

## Adding New Fields

### Option 1: Add to Existing Field Group

Edit the appropriate field group class in `app/AcfFieldGroups/`:

```php
public function getFieldGroup(): array
{
    return [
        'key' => 'group_example',
        'title' => 'Example Fields',
        'fields' => [
            // Add new field here
            [
                'key' => 'field_new_field',
                'label' => 'New Field',
                'name' => 'new_field',
                'type' => 'text',
            ],
        ],
        // ... rest of config
    ];
}
```

### Option 2: Create New Field Group

1. Create new class: `app/AcfFieldGroups/MyFieldGroup.php`
2. Implement `AcfFieldGroupTemplate` interface
3. Register in `AcfServiceProvider`

---

## Conditional Logic

```php
[
    'key' => 'field_conditional_field',
    'label' => 'Conditional Field',
    'name' => 'conditional_field',
    'type' => 'text',
    'conditional_logic' => [
        [
            [
                'field' => 'field_toggle',
                'operator' => '==',
                'value' => '1',
            ],
        ],
    ],
]
```

---

## Location Rules

### Post Type
```php
'location' => [
    [
        [
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'service',
        ],
    ],
],
```

### Template
```php
'location' => [
    [
        [
            'param' => 'page_template',
            'operator' => '==',
            'value' => 'template-services.blade.php',
        ],
    ],
],
```

### Multiple Conditions (OR)
```php
'location' => [
    [
        [
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'service',
        ],
    ],
    [
        [
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'portfolio-project',
        ],
    ],
],
```

### Multiple Conditions (AND)
```php
'location' => [
    [
        [
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'page',
        ],
        [
            'param' => 'page_template',
            'operator' => '==',
            'value' => 'template-services.blade.php',
        ],
    ],
],
```

---

## Debugging

### Check if ACF is Active
```php
if (function_exists('get_field')) {
    // ACF is active
}
```

### Get All Fields for a Post
```php
$fields = get_fields($post_id);
var_dump($fields);
```

### Get Field Object (with metadata)
```php
$field = get_field_object('field_name', $post_id);
var_dump($field);
```

### Check Field Group Registration
```php
add_action('acf/init', function() {
    $groups = acf_get_field_groups();
    error_log(print_r($groups, true));
});
```

---

## Best Practices

1. **Always check if ACF exists** before calling `get_field()`
2. **Use null coalescing** for safe default values
3. **Type check arrays** before looping through repeaters/galleries
4. **Use unique field keys** to avoid conflicts
5. **Prefix field names** with feature/component name
6. **Document complex fields** with clear instructions
7. **Test location rules** to ensure fields appear correctly

---

## Common Issues & Solutions

### Fields Not Appearing
- Check location rules match post type/template
- Verify field group is registered in `AcfServiceProvider`
- Clear ACF cache: Settings → Advanced Custom Fields → Tools → Clear Cache

### Fields Not Saving
- Check user permissions
- Verify field name is correct
- Check for PHP errors in debug log

### Incorrect Return Format
- Verify field return format in configuration
- For images: Set to 'array' for most flexibility
- For relationships: Check if returning IDs or post objects

---

## Useful Links

- [ACF Documentation](https://www.advancedcustomfields.com/resources/)
- [ACF Field Types](https://www.advancedcustomfields.com/resources/#field-types)
- [ACF Functions](https://www.advancedcustomfields.com/resources/#functions)
- [Theme Integration](ACF_ARCHITECTURE.md) (this project)

---

**Last Updated:** October 18, 2025
