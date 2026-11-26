<?php

$writing_id = get_queried_object_id();
$header_part = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';
$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';

$publication = get_post_meta($writing_id, 'writing_publication', true);
$publication_details = get_post_meta($writing_id, 'writing_publication_details', true);
$year = get_post_meta($writing_id, 'writing_year', true);
$language = get_post_meta($writing_id, 'writing_language', true);
$issue_url = get_post_meta($writing_id, 'writing_issue_url', true);
$bibliography = get_post_meta($writing_id, 'writing_bibliography', true);
$full_text_value = get_post_meta($writing_id, 'writing_full_text', true);
if (! $full_text_value) {
    $full_text_value = get_post_meta($writing_id, 'writing_full_text_url', true);
}
$full_text_url = is_string($full_text_value) && filter_var($full_text_value, FILTER_VALIDATE_URL)
    ? $full_text_value
    : '';
$metadata = array_filter(array($publication, $publication_details, $year, $language));
$title = get_the_title($writing_id);
$content = apply_filters('the_content', get_post_field('post_content', $writing_id));
if (! $content && $full_text_value && ! $full_text_url) {
    $content = wpautop(esc_html($full_text_value));
}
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
        <header class="mx-auto max-w-6xl px-6 pb-12 pt-10 md:px-10 md:pb-16 md:pt-20">
            <?php if ($metadata) : ?>
                <p class="label mb-6"><?php echo esc_html(implode(' — ', $metadata)); ?></p>
            <?php endif; ?>
            <h1 class="font-display text-[3.25rem] leading-[1.02] md:text-[5.5rem]">
                <?php echo esc_html($title); ?>
            </h1>
        </header>

        <?php if (has_post_thumbnail($writing_id)) : ?>
            <figure class="mx-auto max-w-6xl px-6 md:px-10">
                <?php echo get_the_post_thumbnail($writing_id, 'full', array(
                    'class' => 'mx-auto h-auto max-h-[70vh] w-full object-contain',
                    'alt'   => esc_attr($title),
                )); ?>
            </figure>
        <?php endif; ?>

        <main class="mx-auto max-w-4xl space-y-8 px-6 py-16 md:px-10 md:py-24">
            <?php if ($content) : ?>
                <article class="writing-content collaboration-copy prose prose-invert max-w-none">
                    <?php echo $content; ?>
                </article>
            <?php endif; ?>

            <?php if ($bibliography) : ?>
                <section class="writing-content prose prose-invert max-w-none">
                    <h2 class="font-display text-2xl md:text-3xl">Bibliography</h2>
                    <?php echo make_clickable(wpautop(esc_html($bibliography))); ?>
                </section>
            <?php endif; ?>

            <?php if ($issue_url || $full_text_url) : ?>
                <nav class="flex flex-wrap gap-x-8 gap-y-3 border-y border-border py-5" aria-label="Writing links">
                    <?php if ($full_text_url) : ?>
                        <a class="label transition-colors hover:text-primary" href="<?php echo esc_url($full_text_url); ?>" target="_blank" rel="noopener noreferrer">Full text ↗</a>
                    <?php endif; ?>
                    <?php if ($issue_url) : ?>
                        <a class="label transition-colors hover:text-primary" href="<?php echo esc_url($issue_url); ?>" target="_blank" rel="noopener noreferrer">Publication ↗</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </main>
    </div>

    <?php echo $footer_html; ?>
    <?php wp_footer(); ?>
</body>

</html>
