<?php

/**
 * Template Name: Film Index
 * Description: An editorial index of film pages and custom page sections.
 */
$index_page_id = get_queried_object_id();
$film_index_layout = function_exists('get_field')
    ? get_field('portfolio_index_layout', $index_page_id)
    : 'editorial';
$film_index_layout = in_array($film_index_layout, array('editorial', 'grid-2', 'grid-3'), true)
    ? $film_index_layout
    : 'editorial';

$header_part   = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html   = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';

$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';

$films = new WP_Query(array(
    'post_type'      => 'page',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'meta_key'       => '_wp_page_template',
    'meta_value'     => 'templates/film-page.php',
    'orderby'        => array(
        'menu_order' => 'ASC',
        'title'      => 'ASC',
    ),
));

usort($films->posts, function ($left, $right) {
    $left_year  = (int) get_post_meta($left->ID, 'year', true);
    $right_year = (int) get_post_meta($right->ID, 'year', true);

    if ($left_year !== $right_year) {
        return $right_year <=> $left_year;
    }

    if ($left->menu_order !== $right->menu_order) {
        return $left->menu_order <=> $right->menu_order;
    }

    return strcasecmp($left->post_title, $right->post_title);
});

$film_sections = array();
foreach ($films->posts as $film_post) {
    $terms = wp_get_post_terms($film_post->ID, 'film_section');
    if (is_wp_error($terms)) {
        $terms = array();
    }

    $section_term = ! empty($terms) ? $terms[0] : null;
    $section_key  = $section_term ? 'term_' . $section_term->term_id : 'selected-work';

    if (! isset($film_sections[$section_key])) {
        $film_sections[$section_key] = array(
            'label'    => $section_term ? $section_term->name : 'Selected Work',
            'term_id'  => $section_term ? (int) $section_term->term_id : 0,
            'posts'    => array(),
        );
    }

    $film_sections[$section_key]['posts'][] = $film_post;
}

uasort($film_sections, function ($left, $right) {
    return $left['term_id'] <=> $right['term_id'];
});

wp_reset_postdata();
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
        <main class="mx-auto max-w-[1600px] space-y-28 px-0 pb-32 pt-16 md:space-y-44 md:px-10 md:pt-24">
            <?php if ($film_sections) : ?>
                <?php $film_number = 0; ?>
                <?php foreach ($film_sections as $section) : ?>
                    <section>
                        <div class="mx-auto mb-6 max-w-6xl px-6 md:px-10">
                            <h2 class="label"><?php echo esc_html($section['label']); ?></h2>
                        </div>
                        <div class="<?php
                            echo 'editorial' === $film_index_layout
                                ? 'space-y-28 md:space-y-44'
                                : 'film-index-grid film-index-grid--' . $film_index_layout;
                        ?>">
                            <?php foreach ($section['posts'] as $film_post) :
                                $film_id = $film_post->ID;
                                $title   = get_the_title($film_id);
                                $still   = function_exists('get_field') ? get_field('still_image', $film_id) : null;
                                $year    = function_exists('get_field') ? get_field('year', $film_id) : '';
                                $duration = function_exists('get_field') ? get_field('duration', $film_id) : '';
                                $genre   = function_exists('get_field') ? get_field('genre', $film_id) : '';
                                $image_url = '';
                                $image_alt = $title;
                                $flip       = ($film_number % 2) === 1;

                                if (is_array($still) && ! empty($still['url'])) {
                                    $image_url = $still['url'];
                                    $image_alt = ! empty($still['alt']) ? $still['alt'] : $image_alt;
                                } elseif (is_numeric($still)) {
                                    $image_url = wp_get_attachment_image_url((int) $still, 'large');
                                    $image_alt = get_post_meta((int) $still, '_wp_attachment_image_alt', true) ?: $image_alt;
                                } elseif (is_string($still) && filter_var($still, FILTER_VALIDATE_URL)) {
                                    $image_url = $still;
                                } elseif (has_post_thumbnail($film_id)) {
                                    $image_url = get_the_post_thumbnail_url($film_id, 'large');
                                    $image_alt = get_post_meta(get_post_thumbnail_id($film_id), '_wp_attachment_image_alt', true) ?: $image_alt;
                                }

                                $details = array_filter(array($year, $duration ? $duration . '′' : ''));
                                $terms   = wp_get_post_terms($film_id, 'film_section');
                                $kind    = (! is_wp_error($terms) && ! empty($terms)) ? $terms[0]->name : $genre;
                                $title_parts = preg_split('/\s+/', trim($title), 2);
                                $image_classes = 'aspect-[16/9] w-full object-cover opacity-75 grayscale-[35%] transition-all duration-[1600ms] ease-out group-hover:scale-[1.04] group-hover:opacity-100 group-hover:grayscale-0';
                                $is_grid = 'editorial' !== $film_index_layout;
                                $article_classes = $is_grid
                                    ? 'film-index-grid__card group'
                                    : 'group grid items-end gap-8 md:grid-cols-12 md:gap-10';
                                $image_link_classes = $is_grid
                                    ? 'film-index-grid__image'
                                    : 'block overflow-hidden bg-card md:col-span-8 ' . ($flip ? 'md:order-2 md:col-start-5' : '');
                                $details_classes = $is_grid
                                    ? 'film-index-grid__details'
                                    : 'px-6 md:col-span-4 md:px-0 ' . ($flip ? 'md:order-1 md:text-right' : '');
                                $title_classes = $is_grid
                                    ? 'film-index-title film-index-grid__title'
                                    : 'film-index-title font-display text-4xl leading-[1.05] md:text-5xl uppercase';
                            ?>
                                <article class="<?php echo esc_attr($article_classes); ?>">
                                    <a href="<?php echo esc_url(get_permalink($film_id)); ?>" class="<?php echo esc_attr($image_link_classes); ?>">
                                        <?php if ($image_url) : ?>
                                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="<?php echo $film_number === 0 ? 'eager' : 'lazy'; ?>" class="<?php echo esc_attr($image_classes); ?>" />
                                        <?php else : ?>
                                            <div class="aspect-[16/9] w-full bg-card" aria-hidden="true"></div>
                                        <?php endif; ?>
                                    </a>
                                    <div class="<?php echo esc_attr($details_classes); ?>">
                                        <p class="label mb-6"><?php echo esc_html(str_pad((string) ($film_number + 1), 2, '0', STR_PAD_LEFT)); ?></p>
                                        <h3 class="<?php echo esc_attr($title_classes); ?>">
                                            <a href="<?php echo esc_url(get_permalink($film_id)); ?>">
                                                <?php
                                                echo esc_html($title_parts[0]);
                                                if (isset($title_parts[1])) {
                                                    echo ' ' . '<span class="text-primary">' . esc_html($title_parts[1]) . '</span>';
                                                }
                                                ?>
                                            </a>
                                        </h3>
                                        <?php if ($details) : ?>
                                            <p class="label mt-6"><?php echo esc_html(implode(' — ', $details)); ?></p>
                                        <?php endif; ?>
                                        <?php if ($kind) : ?>
                                            <p class="label mt-2"><?php echo esc_html($kind); ?></p>
                                        <?php endif; ?>
                                        <a href="<?php echo esc_url(get_permalink($film_id)); ?>"
                                            class="label mt-8 inline-block border-b border-border pb-1 transition-colors group-hover:border-primary group-hover:text-primary">
                                            About →
                                        </a>
                                    </div>
                                </article>
                            <?php $film_number++;
                            endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="mx-auto max-w-6xl border-y border-border px-6 py-6 text-muted-foreground md:px-0">No films have been added yet.</p>
            <?php endif; ?>

            <?php if (trim((string) get_post_field('post_content', $index_page_id))) : ?>
                <section class="mx-auto max-w-6xl border-t border-border px-6 pt-12 md:px-10">
                    <?php echo apply_filters('the_content', get_post_field('post_content', $index_page_id)); ?>
                </section>
            <?php endif; ?>
        </main>

        <?php
        $footer_text = function_exists('get_field') ? get_field('footer_text', $index_page_id) : '';
        if ($footer_text) : ?>
            <footer class="mx-auto max-w-6xl border-t border-border px-6 py-10 md:px-10">
                <p class="text-xs text-muted-foreground"><?php echo esc_html($footer_text); ?></p>
            </footer>
        <?php endif; ?>
    </div>
    <?php echo $footer_html; ?>
    <?php wp_footer(); ?>
</body>

</html>