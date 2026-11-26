<?php

/**
 * Template Name: Film Page
 * Description: A custom template for the film landing page.
 */

// Render the block header BEFORE wp_head() so its CSS registers
$header_part = get_block_template(get_stylesheet() . '//header', 'wp_template_part');
$header_html = ($header_part && ! empty($header_part->content))
    ? do_blocks($header_part->content)
    : '';
$footer_part = get_block_template(get_stylesheet() . '//footer', 'wp_template_part');
$footer_html = ($footer_part && ! empty($footer_part->content))
    ? do_blocks($footer_part->content)
    : '';
$film_detail_layout = function_exists('get_field')
    ? get_field('film_detail_layout', get_queried_object_id())
    : 'standard';
$film_detail_layout = in_array($film_detail_layout, array('standard', 'image-first'), true)
    ? $film_detail_layout
    : 'standard';

$still_image = get_field('still_image');
$fallback    = get_stylesheet_directory() . '/assets/still.png';
if ($still_image) {
    $src = $still_image['url'];
    $alt = $still_image['alt'] ?: 'Still from On Lavender';
} elseif (file_exists($fallback)) {
    $src = get_stylesheet_directory_uri() . '/assets/still.png';
    $alt = 'Still from On Lavender';
} else {
    $src = null;
    $alt = '';
}

$render_still_image = function () use ($src, $alt) {
    if (! $src) {
        return;
    }
    ?>
    <figure class="fade-in mx-auto max-w-[1600px] px-0 md:px-10">
        <img src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($alt); ?>" class="aspect-[2.35/1] w-full object-cover" />
        <figcaption class="label mx-auto max-w-6xl px-6 pt-3 md:px-0">Still</figcaption>
    </figure>
    <?php
};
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
        <?php if ('image-first' === $film_detail_layout) {
            $render_still_image();
        } ?>

        <!-- Hero Section -->
        <section class="mx-auto max-w-6xl px-6 md:px-10">
            <div class="fade-in pt-10 pb-12 md:pt-20">
                <?php
                $year     = get_field('year');
                $duration = get_field('duration');
                $genre    = get_field('genre');

                if ($duration) {
                    $duration = $duration . '′';
                }

                $parts = array_filter([$year, $duration, $genre]);
                if ($parts) : ?>
                    <p class="label mb-6"><?php echo esc_html(implode(' — ', $parts)); ?></p>
                <?php endif; ?>

                <h1 class="font-display text-[3.25rem] leading-[1.02] md:text-[4.5rem] uppercase">
                    <?php
                    $title_parts = explode(' ', get_the_title(), 2);
                    echo esc_html($title_parts[0]);
                    if (isset($title_parts[1])) {
                        echo ' <span class="text-primary">' . esc_html($title_parts[1]) . '</span>';
                    }
                    ?>
                </h1>
            </div>
        </section>

        <?php if ('standard' === $film_detail_layout) {
            $render_still_image();
        } ?>

        <main class="mx-auto max-w-6xl space-y-28 px-6 py-24 md:px-10 md:py-32">

            <!-- Synopsis -->
            <?php
            $synopsis = get_field('synopsis');
            if ($synopsis) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Synopsis</h2>
                    </div>
                    <div class="font-display-2 synopsis text-2xl leading-snug md:col-span-9 md:text-3xl">
                        <?php echo wp_kses_post($synopsis); ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Festivals -->
            <?php if (have_rows('festivals')) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Festivals</h2>
                    </div>
                    <ul class="md:col-span-9 divide-y divide-border border-y border-border">
                        <?php $i = 0;
                        while (have_rows('festivals')) : the_row();
                            $award         = get_sub_field('award');
                            $festival_name = get_sub_field('festival_name');
                        ?>
                            <li class="flex flex-col gap-1 py-4 md:flex-row md:justify-between">
                                <span class="<?php echo $i === 0 ? 'text-primary' : 'text-muted-foreground'; ?>"><?php echo esc_html($award); ?></span>
                                <span class="md:text-right"><?php echo esc_html($festival_name); ?></span>
                            </li>
                        <?php $i++;
                        endwhile; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <!-- Embedded Vimeo trailer -->
            <?php
            $videoUrl = get_field('trailer');
            if ($videoUrl) :
                if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $videoUrl, $m)) {
                    $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                } else {
                    $embedUrl = $videoUrl;
                }
            ?>
                <section class="grid gap-3 md:grid-cols-12">
                    <div style="grid-column: 1 / -1; width: 100%; max-width: 100%;">
                        <div style="position: relative; width: 100%; aspect-ratio: 16 / 9; max-width: 100%;">
                            <iframe
                                title="vimeo-player"
                                src="<?php echo esc_url($embedUrl); ?>"
                                frameborder="0"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share"
                                allowfullscreen
                                style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block;"></iframe>
                        </div>
                    </div>
                </section>
            <?php endif ?>
            <!-- Press -->
            <?php if (have_rows('press_links')) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Press</h2>
                    </div>
                    <div class="md:col-span-9 grid gap-px bg-border sm:grid-cols-2">
                        <?php while (have_rows('press_links')) : the_row();
                            $outlet = get_sub_field('outlet');
                            $kind   = get_sub_field('type');
                            $title  = get_sub_field('title');
                            $url    = get_sub_field('url');
                        ?>
                            <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noreferrer" class="group bg-background p-6 transition-colors hover:bg-card">
                                <p class="label mb-4"><?php echo esc_html($outlet); ?> · <?php echo esc_html($kind); ?></p>
                                <p class="font-display text-xl leading-snug text-white"><?php echo esc_html($title); ?></p>
                                <p class="label mt-6 group-hover:text-primary transition-colors">Read →</p>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Credits -->
            <?php if (have_rows('credits')) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Credits</h2>
                    </div>
                    <dl class="md:col-span-9 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                        <?php while (have_rows('credits')) : the_row();
                            $role = get_sub_field('role');
                            $name = get_sub_field('name');
                        ?>
                            <div class="<?php echo $role === 'With' ? 'sm:col-span-2' : ''; ?>">
                                <dt class="label mb-1"><?php echo esc_html($role); ?></dt>
                                <dd class="text-sm leading-relaxed"><?php echo esc_html($name); ?></dd>
                            </div>
                        <?php endwhile; ?>
                    </dl>
                </section>
            <?php endif; ?>

            <!-- Links -->
            <?php if (have_rows('external_links')) : ?>
                <section class="grid gap-10 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <h2 class="label mb-8">Links</h2>
                    </div>
                    <div class="md:col-span-9 flex flex-wrap gap-8 film-links">
                        <?php while (have_rows('external_links')) : the_row();
                            $name = get_sub_field('name');
                            $url  = get_sub_field('url');
                        ?>
                            <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noreferrer" class="font-display text-3xl text-white italic hover:text-primary transition-colors">
                                <?php echo esc_html($name); ?> ↗</a>
                        <?php endwhile; ?>
                    </div>
                </section>
            <?php endif; ?>

        </main>

        <!-- Footer -->
        <?php
        $footer_text = get_field('footer_text') ?: '';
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