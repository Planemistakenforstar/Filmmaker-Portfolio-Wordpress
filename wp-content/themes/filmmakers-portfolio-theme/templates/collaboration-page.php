<?php

/**
 * Template Name: Collaboration Page
 * Description: A detail page for an individual collaboration.
 */

$page_id     = get_queried_object_id();
$detail_layout = function_exists('get_field')
    ? get_field('collaboration_detail_layout', $page_id)
    : 'standard';
$detail_layout = in_array($detail_layout, array('standard', 'image-first'), true)
    ? $detail_layout
    : 'standard';

$header_part = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';

$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';

$year         = function_exists('get_field') ? get_field('collaboration_year', $page_id) : '';
$project_type = function_exists('get_field')
    ? (get_field('collaboration_project_type', $page_id) ?: get_field('collaboration_type', $page_id))
    : '';
$credit       = function_exists('get_field') ? get_field('collaboration_credit', $page_id) : '';
$role         = function_exists('get_field') ? get_field('collaboration_role', $page_id) : '';
$roles        = function_exists('get_field') ? get_field('roles', $page_id) : array();
$synopsis     = function_exists('get_field') ? get_field('collaboration_synopsis', $page_id) : '';
$festivals    = function_exists('get_field') ? get_field('festivals', $page_id) : array();
$duration     = function_exists('get_field') ? get_field('collaboration_duration', $page_id) : '';
$project_url  = function_exists('get_field') ? get_field('collaboration_link', $page_id) : '';
$title        = get_the_title($page_id);
$title_parts  = preg_split('/\s+/', trim($title), 2);
$image_id     = get_post_thumbnail_id($page_id);
$image_data   = $image_id ? wp_get_attachment_image_src($image_id, 'full') : false;
$image_url    = $image_data ? $image_data[0] : '';
$image_width  = $image_data ? (int) $image_data[1] : 0;
$image_height = $image_data ? (int) $image_data[2] : 0;
$image_alt    = $title;

if (! $image_url && function_exists('get_field')) {
    $still = get_field('still_image', $page_id);
    if (is_array($still) && ! empty($still['url'])) {
        $image_url = $still['url'];
        $image_width = ! empty($still['width']) ? (int) $still['width'] : 0;
        $image_height = ! empty($still['height']) ? (int) $still['height'] : 0;
        $image_alt = ! empty($still['alt']) ? $still['alt'] : $title;
    } elseif (is_numeric($still)) {
        $image_data = wp_get_attachment_image_src((int) $still, 'full');
        if ($image_data) {
            $image_url = $image_data[0];
            $image_width = (int) $image_data[1];
            $image_height = (int) $image_data[2];
        }
        $image_alt = get_post_meta((int) $still, '_wp_attachment_image_alt', true) ?: $title;
    } elseif (is_string($still) && filter_var($still, FILTER_VALIDATE_URL)) {
        $image_url = $still;
        $still_id = attachment_url_to_postid($still);
        if ($still_id) {
            $image_data = wp_get_attachment_image_src($still_id, 'full');
            if ($image_data) {
                $image_width = (int) $image_data[1];
                $image_height = (int) $image_data[2];
            }
        }
    }
}

$portrait_image = $image_height > $image_width;
$figure_classes = 'fade-in mx-auto grid max-w-6xl grid-cols-10 px-6 md:gap-6 md:px-10';
$image_classes = $portrait_image
    ? 'col-span-8 col-start-2 mx-auto max-h-[45vh] h-auto w-full object-contain md:col-span-4 md:col-start-4'
    : 'col-span-10 col-start-1 h-auto w-full object-contain md:col-span-8 md:col-start-2';
$render_collaboration_image = function () use ($image_url, $image_alt, $figure_classes, $image_classes) {
    if (! $image_url) {
        return;
    }
    ?>
    <figure class="<?php echo esc_attr($figure_classes); ?>">
        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" class="<?php echo esc_attr($image_classes); ?>" />
    </figure>
    <?php
};

$metadata = array_filter(array($year, $project_type, $duration ? $duration . '′' : ''));
$content  = apply_filters('the_content', get_post_field('post_content', $page_id));
$synopsis_content = $synopsis ? wp_kses_post($synopsis) : $content;

$collaboration_nav = array();
// Build navigation for collaboration categories (Films & Docs, Music Videos)
// iterating over films and music videos templates to find the corresponding pages
// and their permalinks. This allows for dynamic navigation based on existing pages.
foreach (
    array(
        'templates/films.php'        => 'Films & Docs',
        'templates/music-videos.php' => 'Music Videos',
    ) as $template_file => $label
) {

    if (file_exists($template_file)) {
        $total_pages = get_post_meta($page_id, '_wp_page_template', true);
        if ($total_pages) {
            $section_pages = get_pages(array(
                'meta_key' => '_wp_page_template',
                'meta_value' => $template_file,
                'number' => 1,
            ));
        } else {
            $section_pages = array();
        }
        if ($section_pages) {
            $collaboration_nav[] = array(
                'label' => $label,
                'url' => get_permalink($section_pages[0]->ID),
            );
        }
    }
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
        <?php if ('image-first' === $detail_layout) {
            $render_collaboration_image();
        } ?>

        <section class="mx-auto max-w-6xl px-6 md:px-10">
            <div class="fade-in pb-12 pt-10 md:pb-16 md:pt-20">
                <?php if ($metadata) : ?>
                    <p class="label mb-6"><?php echo esc_html(implode(' — ', $metadata)); ?></p>
                <?php else : ?>
                    <p class="label mb-6">Collaboration</p>
                <?php endif; ?>
                <h1 class="collaboration-title font-display text-[3.25rem] leading-[1.02] md:text-[5.5rem]">
                    <?php
                    echo esc_html($title_parts[0]);
                    if (isset($title_parts[1])) {
                        echo ' <span class="text-primary">' . esc_html($title_parts[1]) . '</span>';
                    }
                    ?>
                </h1>
                <?php if ($credit) : ?>
                    <p class="label mt-8"><?php echo esc_html($credit); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <?php if ('standard' === $detail_layout) {
            $render_collaboration_image();
        } ?>

        <?php if ($collaboration_nav) : ?>
            <nav class="mx-auto mt-12 max-w-6xl px-6 md:px-10" aria-label="Collaboration categories">
                <ul class="flex flex-wrap gap-x-8 gap-y-3 border-y border-border py-5">
                    <?php foreach ($collaboration_nav as $item) : ?>
                        <li>
                            <a class="label transition-colors hover:text-primary" href="<?php echo esc_url($item['url']); ?>">
                                <?php echo esc_html($item['label']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>

        <main class="mx-auto max-w-6xl space-y-20 px-6 py-24 md:space-y-28 md:px-10 md:py-32">
            <?php if ($synopsis_content) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Synopsis</h2>
                    </div>
                    <div class="collaboration-copy leading-relaxed md:col-span-9">
                        <?php echo $synopsis_content; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (is_array($festivals) && $festivals) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Festivals</h2>
                    </div>
                    <ul class="md:col-span-9 divide-y divide-border border-y border-border">
                        <?php foreach ($festivals as $i => $festival) :
                            $award = function_exists('g10der_get_sub_field')
                                ? g10der_get_sub_field($festival, 'award')
                                : ($festival['award'] ?? '');
                            $festival_name = function_exists('g10der_get_sub_field')
                                ? g10der_get_sub_field($festival, 'festival_name')
                                : ($festival['festival_name'] ?? '');
                        ?>
                            <li class="flex flex-col gap-1 py-4 md:flex-row md:justify-between">
                                <span class="<?php echo $i === 0 ? 'text-primary' : 'text-muted-foreground'; ?>"><?php echo esc_html($award); ?></span>
                                <span class="md:text-right"><?php echo esc_html($festival_name); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>


            <?php if (is_array($roles) && $roles) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Credits</h2>
                    </div>
                    <dl class="md:col-span-9 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                        <?php foreach ($roles as $role_row) :
                            $credit_role = function_exists('g10der_get_sub_field')
                                ? g10der_get_sub_field($role_row, 'role')
                                : ($role_row['role'] ?? '');
                            $credit_name = function_exists('g10der_get_sub_field')
                                ? g10der_get_sub_field($role_row, 'name')
                                : ($role_row['name'] ?? '');
                            if (! $credit_role && ! $credit_name) {
                                continue;
                            }
                        ?>
                            <div>
                                <?php if ($credit_role) : ?>
                                    <dt class="label mb-1"><?php echo esc_html($credit_role); ?></dt>
                                <?php endif; ?>
                                <?php if ($credit_name) : ?>
                                    <dd class="text-sm leading-relaxed"><?php echo esc_html($credit_name); ?></dd>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </section>
            <?php elseif ($role) : ?>
                <section class="grid gap-10 border-t border-border pt-8 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label">Contribution</h2>
                    </div>
                    <div class="md:col-span-9">
                        <p class="label text-muted-foreground"><?php echo esc_html($role); ?></p>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ($synopsis && $content) : ?>
                <section class="grid gap-10 border-t border-border pt-8 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label">Project Details</h2>
                    </div>
                    <div class="collaboration-copy leading-relaxed md:col-span-9"><?php echo $content; ?></div>
                </section>
            <?php endif; ?>

            <?php if ($project_url) : ?>
                <section class="grid gap-3 md:grid-cols-12">
                    <div style="grid-column: 1 / -1; width: 100%; max-width: 100%;">
                        <div style="position: relative; width: 100%; aspect-ratio: 16 / 9; max-width: 100%;">
                            <iframe
                                title="vimeo-player" src="<?php echo esc_url($project_url); ?>" frameborder="0" referrerpolicy="strict-origin-when-cross-origin"
                                allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" allowfullscreen style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block;"></iframe>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </main>

        <?php
        $footer_text = function_exists('get_field') ? get_field('footer_text', $page_id) : '';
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