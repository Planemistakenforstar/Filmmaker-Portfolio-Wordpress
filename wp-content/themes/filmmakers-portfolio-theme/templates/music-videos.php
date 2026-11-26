<?php

/**
 * Template Name: Music Videos
 * Description: An index of music video collaborations.
 */

$page_id     = get_queried_object_id();
$portfolio_layout = function_exists('get_field')
    ? get_field('portfolio_index_layout', $page_id)
    : 'editorial';
$portfolio_layout = in_array($portfolio_layout, array('editorial', 'grid-2', 'grid-3'), true)
    ? $portfolio_layout
    : 'editorial';

$header_part = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';
$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';

$collaborations = get_posts(array(
    'post_type'      => 'collaboration',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => array(
        'menu_order' => 'ASC',
        'title'      => 'ASC',
    ),
));

$music_videos = array();
foreach ($collaborations as $collaboration) {
    $type = function_exists('get_field')
        ? (string) (get_field('collaboration_project_type', $collaboration->ID) ?: get_field('collaboration_type', $collaboration->ID))
        : '';
    $type_key = strtolower(trim($type));

    if (strpos($type_key, 'music video') !== false || strpos($type_key, 'music-video') !== false) {
        $music_videos[] = $collaboration;
    }
}

$year_value = function ($post_id) {
    return (int) (
        function_exists('get_field')
            ? get_field('collaboration_year', $post_id)
            : get_post_meta($post_id, 'collaboration_year', true)
    );
};

usort($music_videos, function ($left, $right) use ($year_value) {
    $left_year = $year_value($left->ID);
    $right_year = $year_value($right->ID);

    if ($left_year !== $right_year) {
        return $right_year <=> $left_year;
    }

    if ($left->menu_order !== $right->menu_order) {
        return $left->menu_order <=> $right->menu_order;
    }

    return strcasecmp($left->post_title, $right->post_title);
});

$page_content = apply_filters('the_content', get_post_field('post_content', $page_id));
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php echo $header_html; ?>

    <div class="min-h-screen bg-background text-foreground">
        <main class="mx-auto max-w-[1600px] px-0 pb-32 pt-16 md:px-10 md:pt-24">
            <header class="mx-auto max-w-6xl px-6 md:px-10">
                <p class="label mb-6">Selected Collaborations</p>
                <?php if ($page_content) : ?>
                    <div class="collaboration-copy mt-8 leading-relaxed"><?php echo $page_content; ?></div>
                <?php endif; ?>
            </header>

            <?php if ($music_videos) : ?>
                <?php
                get_template_part('templates/docs', null, array(
                    'docs'   => $music_videos,
                    'layout' => $portfolio_layout,
                ));
                ?>
            <?php else : ?>
                <p class="border-y border-border py-6 text-muted-foreground">No music videos have been added yet.</p>
            <?php endif; ?>
        </main>
    </div>

    <?php echo $footer_html; ?>
    <?php wp_footer(); ?>
</body>

</html>
