<?php
add_action('acf/init', function () {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }
    require_once get_template_directory() . '/acf_add_local_field_group_collab.php';
    require_once get_template_directory() . '/acf_add_local_field_group_detail_layout.php';
    require_once get_template_directory() . '/acf_add_local_field_group_writing.php';
    require_once get_template_directory() . '/acf_add_local_field_group_portfolio.php';
    require_once get_template_directory() . '/acf_add_local_field_group_film_detail.php';
});
