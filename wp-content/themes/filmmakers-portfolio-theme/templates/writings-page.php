<?php

/**
 * Template Name: Writing Index
 * Description: A list of published writing entries.
 */

$page_id     = get_queried_object_id();
$header_part = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';
$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';

$writings = get_posts(array(
    'post_type'      => 'writing',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => array(
        'menu_order' => 'ASC',
        'title'      => 'ASC',
    ),
));

usort($writings, function ($left, $right) {
    $left_year = (int) get_post_meta($left->ID, 'writing_year', true);
    $right_year = (int) get_post_meta($right->ID, 'writing_year', true);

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
            <header class="mx-auto grid max-w-6xl gap-10 px-6 md:grid-cols-12 md:px-10">
                <p class="label mb-6 md:col-span-3">Selected Writing</p>
                <?php if ($page_content) : ?>
                    <div class="collaboration-copy leading-relaxed md:col-start-4 md:col-span-9"><?php echo $page_content; ?></div>
                <?php endif; ?>
            </header>

            <?php if ($writings) : ?>
                <div class="border-y border-border">
                    <ul class="mx-auto max-w-6xl divide-y divide-border px-6 md:px-10">
                    <?php foreach ($writings as $writing) :
                        $publication = get_post_meta($writing->ID, 'writing_publication', true);
                        $publication_details = get_post_meta($writing->ID, 'writing_publication_details', true);
                        $year = get_post_meta($writing->ID, 'writing_year', true);
                        $language = get_post_meta($writing->ID, 'writing_language', true);
                        $issue_url = get_post_meta($writing->ID, 'writing_issue_url', true);
                        $bibliography = get_post_meta($writing->ID, 'writing_bibliography', true);
                        $full_text_value = get_post_meta($writing->ID, 'writing_full_text', true);
                        if (! $full_text_value) {
                            $full_text_value = get_post_meta($writing->ID, 'writing_full_text_url', true);
                        }
                        $full_text_url = is_string($full_text_value) && filter_var($full_text_value, FILTER_VALIDATE_URL)
                            ? $full_text_value
                            : '';
                        $writing_content = apply_filters('the_content', get_post_field('post_content', $writing->ID));
                        if (! $writing_content && $full_text_value && ! $full_text_url) {
                            $writing_content = wpautop(esc_html($full_text_value));
                        }
                        $details = array_filter(array($publication, $publication_details, $year, $language));
                    ?>
                        <li class="py-8 md:py-10">
                            <article class="docs-entry no-poster writing-entry group grid items-start">
                                <div class="writing-entry-summary">
                                    <?php if (has_post_thumbnail($writing->ID)) : ?>
                                        <div class="writing-entry-image">
                                            <?php echo get_the_post_thumbnail($writing->ID, 'medium', array(
                                                'class' => 'h-auto w-full object-contain',
                                                'alt'   => esc_attr(get_the_title($writing->ID)),
                                            )); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="writing-entry-details">
                                        <h2 class="font-display text-2xl leading-tight md:text-3xl">
                                            <?php echo esc_html(get_the_title($writing->ID)); ?>
                                        </h2>
                                        <?php if ($details) : ?>
                                            <p class="label text-muted-foreground mt-2"><?php echo esc_html(implode(' · ', $details)); ?></p>
                                        <?php endif; ?>
                                        <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 mt-2">
                                            <?php if ($writing_content || $full_text_url || $bibliography) : ?>
                                                <button
                                                    type="button"
                                                    data-info-toggle
                                                    data-open-label="Close details ↑"
                                                    data-closed-label="<?php echo esc_attr($writing_content || $full_text_url ? 'Read text ↓' : 'View bibliography ↓'); ?>"
                                                    aria-expanded="false"
                                                    aria-controls="writing-info-<?php echo esc_attr($writing->ID); ?>"
                                                    class="label border-b border-border pb-1 transition-colors hover:border-primary hover:text-primary">
                                                    <?php echo esc_html($writing_content || $full_text_url ? 'Read text ↓' : 'View bibliography ↓'); ?>
                                                </button>
                                            <?php endif; ?>

                                        </div>
                                        <div>
                                            <?php if ($issue_url) : ?>
                                                <a class="label border-b border-border pb-1 transition-colors hover:border-primary hover:text-primary" href="<?php echo esc_url($issue_url); ?>" target="_blank" rel="noopener noreferrer">Publication ↗</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($writing_content || $full_text_url || $bibliography) : ?>
                                    <div id="writing-info-<?php echo esc_attr($writing->ID); ?>" class="docs-info-panel" aria-hidden="true" hidden>
                                        <div class="docs-info-content writing-content py-6 md:py-8">
                                            <div class="writing-entry-details">
                                                <?php if ($writing_content) : ?>
                                                    <div class="prose prose-invert max-w-none">
                                                        <?php echo $writing_content; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($full_text_url) : ?>
                                                    <a class="label mt-8 inline-block border-b border-border pb-1 transition-colors hover:border-primary hover:text-primary" href="<?php echo esc_url($full_text_url); ?>" target="_blank" rel="noopener noreferrer">Read the full text externally ↗</a>
                                                <?php endif; ?>
                                                <?php if ($bibliography) : ?>
                                                    <section class="mt-8">
                                                        <h3 class="label mb-3">Bibliography</h3>
                                                        <div class="prose prose-invert max-w-none"><?php echo make_clickable(wpautop(esc_html($bibliography))); ?></div>
                                                        <div>
                                                            <?php if (have_rows('writing_bibliography_links', $writing->ID)) : ?>
                                                                <ul class="list-disc pl-5">
                                                                    <?php while (have_rows('writing_bibliography_links', $writing->ID)) : the_row(); ?>
                                                                        <li>
                                                                            <a class="label border-b border-border pb-1 transition-colors hover:border-primary hover:text-primary" href="<?php echo esc_url(get_sub_field('writing_bibliography_link')); ?>" target="_blank" rel="noopener noreferrer">
                                                                                <?php echo esc_html(get_sub_field('writing_bibliography_link_label')); ?>
                                                                            </a>
                                                                        </li>
                                                                    <?php endwhile; ?>
                                                                </ul>
                                                            <?php endif; ?>
                                                        </div>
                                                    </section>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </article>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php else : ?>
                <div class="border-y border-border">
                    <p class="mx-auto max-w-6xl px-6 py-6 text-muted-foreground md:px-10">No writing entries have been added yet.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <?php echo $footer_html; ?>
    <?php wp_footer(); ?>
</body>

</html>