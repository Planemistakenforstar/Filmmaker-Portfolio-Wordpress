<?php

add_action('init', function () {
    register_taxonomy('film_section', array('page', 'collaboration'), array(
        'labels' => array(
            'name' => 'Film Sections',
            'singular_name' => 'Film Section',
            'menu_name' => 'Film Sections',
            'all_items' => 'All Film Sections',
            'edit_item' => 'Edit Film Section',
            'add_new_item' => 'Add New Film Section',
        ),
        'public' => false,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => false,
    ));
});
