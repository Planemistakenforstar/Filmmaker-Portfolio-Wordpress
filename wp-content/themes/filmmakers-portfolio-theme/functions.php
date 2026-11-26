<?php

// Use the template_directory filter to point to the custom theme directory
add_filter('template_directory', function () {
    return get_stylesheet_directory();
});


function filmmakers_portfolio_enqueue_child_styles()
{
    // Enqueue the child theme stylesheet
    wp_enqueue_style(
        'filmmakers_portfolio-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        file_exists(get_stylesheet_directory() . '/style.css') ? filemtime(get_stylesheet_directory() . '/style.css') : wp_get_theme()->get('Version')
    );

    // Enqueue Tailwind CSS if it exists
    wp_enqueue_style(
        'filmmakers_portfolio-tailwind',
        get_stylesheet_directory_uri() . '/dist/style.css',
        array('filmmakers_portfolio-child-style'), // Load after child style
        file_exists(get_stylesheet_directory() . '/dist/style.css') ? filemtime(get_stylesheet_directory() . '/dist/style.css') : wp_get_theme()->get('Version')
    );

    // Enqueue JavaScript for docs toggle functionality
    wp_enqueue_script(
        'filmmakers_portfolio-docs-toggle',
        get_stylesheet_directory_uri() . '/assets/js/docs-toggle.js',
        array(),
        file_exists(get_stylesheet_directory() . '/assets/js/docs-toggle.js') ? filemtime(get_stylesheet_directory() . '/assets/js/docs-toggle.js') : wp_get_theme()->get('Version'),
        true
    );

    // Enqueue JavaScript for navigation submenu functionality
    wp_enqueue_script(
        'filmmakers_portfolio-navigation-submenu',
        get_stylesheet_directory_uri() . '/assets/js/navigation-submenu.js',
        array(),
        file_exists(get_stylesheet_directory() . '/assets/js/navigation-submenu.js') ? filemtime(get_stylesheet_directory() . '/assets/js/navigation-submenu.js') : wp_get_theme()->get('Version'),
        true
    );
}

// Hook the function into the 'wp_enqueue_scripts' action
add_action('wp_enqueue_scripts', 'filmmakers_portfolio_enqueue_child_styles', 999);

add_filter('render_block_data', function ($parsed_block) {
    if ('core/navigation' !== ($parsed_block['blockName'] ?? '')) {
        return $parsed_block;
    }
    $class_name = $parsed_block['attrs']['className'] ?? '';
    if (is_string($class_name) && preg_match('/(?:^|\s)label(?:\s|$)/', $class_name)) {
        $parsed_block['attrs']['submenuVisibility'] = 'click';
    }
    return $parsed_block;
});

require_once get_template_directory() . '/body_class_filter.php';
require_once get_template_directory() . '/admin_menu_collaborations.php';
require_once get_template_directory() . '/init_register_post_type_writings.php';
//require_once get_template_directory() . '/manage_collaboration_posts_column.php';

// Advanced Custom Fields (ACF) local field groups
require_once get_template_directory() . '/acf_add_local_field_groups.php';

require_once get_template_directory() . '/init_select_page_layout_type.php';

// Advanced Custom Fields (ACF) admin footer script
require_once get_template_directory() . '/acf_admin_footer.php';

add_filter('acf/load_field/name=about_full_text', function ($field) {
    $field['type']         = 'wysiwyg';
    $field['tabs']         = 'all';
    $field['toolbar']      = 'full';
    $field['media_upload'] = 1;
    return $field;
});

require_once get_template_directory() . '/init_register_film_section.php';

add_action('init', function () {
    if (function_exists('wp_clean_theme_json_cache')) {
        wp_clean_theme_json_cache();
    }
});
