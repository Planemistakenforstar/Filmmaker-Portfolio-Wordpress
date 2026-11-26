<?php

add_action('init', function () {
    $layout_meta = array(
        'portfolio_index_layout' => array('editorial', 'grid-2', 'grid-3'),
        'film_detail_layout' => array('standard', 'image-first'),
        'collaboration_detail_layout' => array('standard', 'image-first'),
    );

    foreach ($layout_meta as $meta_key => $valid_values) {
        register_post_meta('page', $meta_key, array(
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => function ($value) use ($valid_values) {
                return in_array($value, $valid_values, true) ? $value : '';
            },
            'auth_callback' => function ($allowed, $key, $post_id) {
                return current_user_can('edit_post', $post_id);
            },
        ));
    }
});
