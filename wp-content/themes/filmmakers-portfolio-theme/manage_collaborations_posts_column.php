<?php
add_action('manage_collaboration_posts_custom_column', function ($column, $post_id) {
    if ('collaboration_thumbnail' !== $column) {
        return;
    }

    $image_url = get_collaboration_thumbnail_url($post_id);

    if ($image_url) {
        printf(
            '<img src="%s" alt="" style="width:120px;height:80px;object-fit:contain;">',
            esc_url($image_url)
        );
    }
}, 10, 2);


function get_collaboration_thumbnail_url(int $post_id)
{
    $still_image = function_exists('get_field') ? get_field('still_image', $post_id) : null;

    if (is_array($still_image) && !empty($still_image['url'])) {
        return $still_image['url'];
    } elseif (is_numeric($still_image)) {
        return wp_get_attachment_image_url((int)$still_image, 'medium') ?: '';
    } elseif (is_string($still_image) && filter_var($still_image, FILTER_VALIDATE_URL)) {
        return $still_image;
    } elseif (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail_url($post_id, 'medium') ?: '';
    }

    return '';
}


add_filter('manage_collaboration_posts_columns', function ($columns) {
    $columns['collaboration_thumbnail'] = 'Featured Image';
    return $columns;
});
