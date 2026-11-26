<?php
add_action('init', function () {
    register_post_type('writing', array(
        'labels' => array(
            'name' => 'Writing',
            'singular_name' => 'Text',
            'add_new_item' => 'Add New Text',
            'edit_item' => 'Edit Text',
            'all_items' => 'All Texts',
            'menu_name' => 'Writing',
        ),
        'menu_icon' => 'dashicons-edit',
        'public' => true,
        'publicly_queryable' => true,
        'exclude_from_search' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'has_archive' => false,
        'rewrite' => array(
            'slug' => 'writing',
            'with_front' => false,
        ),
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'),
    ));
});
