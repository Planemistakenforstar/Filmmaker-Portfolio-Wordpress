<?php

/**
 * Template Name: Docs Page
 * Description: A detail page for an individual doc entry.
 */
$docs = isset($args['docs']) && is_array($args['docs']) ? $args['docs'] : array();
$layout = isset($args['layout']) && in_array($args['layout'], array('editorial', 'grid-2', 'grid-3'), true)
    ? $args['layout']
    : 'editorial';

if (! $docs) {
    return;
}

$list_classes = 'border-y border-border';
if ('editorial' !== $layout) {
    $list_classes = 'docs-list docs-list--' . $layout;
}
?>
<section>
    <ul class="<?php echo esc_attr($list_classes); ?>">
        <?php foreach ($docs as $doc_index => $doc) :
            $year = function_exists('get_field') ? get_field('collaboration_year', $doc->ID) : '';
            $duration = function_exists('get_field') ? get_field('collaboration_duration', $doc->ID) : '';
            $type = function_exists('get_field')
                ? (get_field('collaboration_project_type', $doc->ID) ?: get_field('collaboration_type', $doc->ID))
                : '';
            $credit = function_exists('get_field') ? get_field('collaboration_credit', $doc->ID) : '';
            $text = function_exists('get_field') ? get_field('collaboration_synopsis', $doc->ID) : '';
            $festivals = function_exists('get_field') ? get_field('festivals', $doc->ID) : array();
            $roles = function_exists('get_field') ? get_field('roles', $doc->ID) : array();
            $still_image = function_exists('get_field') ? get_field('still_image', $doc->ID) : null;
            $fallback    = get_stylesheet_directory() . '/assets/still.png';
            $project_link = function_exists('get_field') ? get_field('collaboration_link', $doc->ID) : '';
            $project_embed_url = $project_link;
            $youtube_id = '';
            if ($project_link) {
                $project_url_parts = wp_parse_url($project_link);
                if (is_array($project_url_parts)) {
                    $project_host = strtolower($project_url_parts['host'] ?? '');
                    $project_path = $project_url_parts['path'] ?? '';
                    $project_query = array();
                    parse_str($project_url_parts['query'] ?? '', $project_query);

                    if (in_array($project_host, array('youtube.com', 'www.youtube.com', 'm.youtube.com'), true)) {
                        if ($project_path === '/watch') {
                            $youtube_id = $project_query['v'] ?? '';
                        } elseif (preg_match('~^/(?:embed|shorts|live)/([^/]+)~', $project_path, $matches)) {
                            $youtube_id = $matches[1];
                        }
                    } elseif ($project_host === 'youtu.be') {
                        $youtube_id = trim($project_path, '/');
                    }

                    if ($youtube_id !== '') {
                        $project_embed_url = 'https://www.youtube.com/embed/' . rawurlencode($youtube_id);
                        if (! empty($project_query['si'])) {
                            $project_embed_url .= '?si=' . rawurlencode($project_query['si']);
                        }
                    }
                }
            }
            if ($youtube_id !== '' && ! preg_match('/^[A-Za-z0-9_-]{11}$/', $youtube_id)) {
                $youtube_id = '';
            }

            $src = null;
            $title = get_the_title($doc->ID);
            $alt = $title;
            if (is_array($still_image) && ! empty($still_image['url'])) :
                $src = $still_image['url'];
                $alt = ! empty($still_image['alt']) ? $still_image['alt'] : $alt;
            elseif (has_post_thumbnail($doc->ID)) :
                $src = get_the_post_thumbnail_url($doc->ID, 'large');
                $alt = get_post_meta(get_post_thumbnail_id($doc->ID), '_wp_attachment_image_alt', true) ?: $alt;
            elseif ($youtube_id !== '') :
                $src = 'https://img.youtube.com/vi/' . rawurlencode($youtube_id) . '/hqdefault.jpg';
                $alt = 'Video thumbnail for ' . $title;
            elseif (file_exists($fallback)) :
                $src = get_stylesheet_directory_uri() . '/assets/still.png';
                $alt = 'Still from ' . $title;
            endif;
            $title_parts = preg_split('/\s+/', trim($title), 2);
        ?>

            <li class="border-b border-border py-8 last:border-b-0 md:py-8">
                <article class="docs-entry<?php echo $src ? ' has-poster' : ' no-poster'; ?> group grid items-center">
                    <?php if ($src) : ?>
                        <div class="docs-poster-details">
                            <img src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy" class="h-auto max-w-full justify-self-center object-contain opacity-75 grayscale-[35%] transition-all duration-[1600ms] ease-out group-hover:opacity-100 group-hover:grayscale-0">
                            <?php if ($credit || $text || (is_array($festivals) && $festivals) || (is_array($roles) && $roles) || $project_link) : ?>
                                <div id="doc-info-<?php echo esc_attr($doc->ID); ?>" class="docs-info-panel" aria-hidden="true" hidden>
                                    <div class="docs-info-content pt-10 px-12 md:pt-2 md:px-4">
                                        <?php if ($credit) : ?>
                                            <p class="label mb-4"><?php echo esc_html($credit); ?></p>
                                        <?php endif; ?>
                                        <?php if ($text) : ?>
                                            <div class="prose prose-invert max-w-none text-white">
                                                <?php echo wp_kses_post($text); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (is_array($festivals) && $festivals) : ?>
                                            <section class="mt-8">
                                                <h4 class="label mb-4">Festivals</h4>
                                                <ul class="divide-y divide-border border-y border-border">
                                                    <?php foreach ($festivals as $festival) :
                                                        $award = function_exists('g10der_get_sub_field')
                                                            ? g10der_get_sub_field($festival, 'award')
                                                            : ($festival['award'] ?? '');
                                                        $festival_name = function_exists('g10der_get_sub_field')
                                                            ? g10der_get_sub_field($festival, 'festival_name')
                                                            : ($festival['festival_name'] ?? '');
                                                        if (! $award && ! $festival_name) {
                                                            continue;
                                                        }
                                                    ?>
                                                        <li class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                                            <?php if ($award) : ?>
                                                                <span class="text-primary text-sm"><?php echo esc_html($award); ?></span>
                                                            <?php endif; ?>
                                                            <?php if ($festival_name) : ?>
                                                                <span class="sm:text-right text-sm"><?php echo esc_html($festival_name); ?></span>
                                                            <?php endif; ?>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </section>
                                        <?php endif; ?>
                                        <?php if (is_array($roles) && $roles) : ?>
                                            <dl class="mt-8 grid gap-x-8 gap-y-5 sm:grid-cols-2">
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
                                        <?php endif; ?>
                                        <?php if ($project_link) : ?>
                                            <div class="mt-8" style="position: relative; width: 100%; aspect-ratio: 16 / 9;">
                                                <iframe
                                                    title="<?php echo esc_attr($title . ' video player'); ?>"
                                                    src="<?php echo esc_url($project_embed_url); ?>"
                                                    loading="lazy"
                                                    referrerpolicy="strict-origin-when-cross-origin"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block;"></iframe>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <div class="docs-entry-meta md:px-0">
                        <p class="label mb-6"><?php echo esc_html(str_pad((string) ($doc_index + 1), 2, '0', STR_PAD_LEFT)); ?></p>
                        <h3 class="font-display text-4xl leading-[1.05] uppercase md:text-5xl">
                            <?php
                            echo esc_html($title_parts[0]);
                            if (isset($title_parts[1])) {
                                echo ' ' . '<span class="text-primary">' . esc_html($title_parts[1]) . '</span>';
                            }
                            ?>
                        </h3>
                        <?php if ($year) : ?>
                            <p class="label mt-6"><?php echo esc_html($year); ?></p>
                        <?php endif; ?>
                        <?php if ($duration) : ?>
                            <p class="label mt-2"><?php echo esc_html($duration); ?>′</p>
                        <?php endif; ?>
                        <?php if ($type) : ?>
                            <p class="label mt-2"><?php echo esc_html($type); ?></p>
                        <?php endif; ?>
                        <?php if ($src && ($credit || $text || (is_array($festivals) && $festivals) || (is_array($roles) && $roles) || $project_link)) : ?>
                            <button
                                type="button"
                                data-info-toggle
                                aria-expanded="false"
                                aria-controls="doc-info-<?php echo esc_attr($doc->ID); ?>"
                                class="label mt-8 inline-block border-b border-border pb-1 transition-colors hover:border-primary hover:text-primary">
                                Show details ↓
                            </button>
                        <?php endif; ?>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
</section>