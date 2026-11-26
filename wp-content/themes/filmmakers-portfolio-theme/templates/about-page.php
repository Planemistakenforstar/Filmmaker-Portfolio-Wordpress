<?php

/**
 * Template Name: About Page
 * Description: An about page.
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
$about_text = function_exists('get_field') ? get_field('about_full_text', $page_id) : '';
$email_address = function_exists('get_field') ? get_field('email_address', $page_id) : '';
$about_content = $about_text ? apply_filters('the_content', $about_text) : '';
if ($about_content) {
    $about_content = preg_replace_callback('/<img\b[^>]*>/i', function ($matches) {
        if (! preg_match('/\bclass=(["\'])[^"\']*\bwp-image-(\d+)\b[^"\']*\1/i', $matches[0], $image_match)) {
            return $matches[0];
        }

        $image = wp_get_attachment_image_src((int) $image_match[2], 'full');
        if (! $image) {
            return $matches[0];
        }

        $image_tag = preg_replace('/\s(?:srcset|sizes|width|height)=(["\']).*?\1/i', '', $matches[0]);
        $image_tag = preg_replace(
            '/\bsrc=(["\']).*?\1/i',
            'src="' . esc_url($image[0]) . '" width="' . (int) $image[1] . '" height="' . (int) $image[2] . '"',
            $image_tag,
            1
        );

        return $image_tag;
    }, $about_content);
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
        <main class="mx-auto max-w-[1600px] px-0 pb-32 pt-16 md:px-10 md:pt-24">
            <header class="mx-auto max-w-6xl px-6 md:px-10">
                <p class="label mb-6"><?php echo esc_html(get_the_title($page_id)); ?></p>
            </header>
            <?php if ($about_content) : ?>
                <article class="about-copy prose max-w-none grid grid-cols-1 text-lg px-6 md:px-0
                 text-foreground/80 md:grid-cols-8 md:text-xl border-y border-border py-10">
                    <?php echo wp_kses_post($about_content); ?>
                </article>
            <?php endif; ?>
            <?php if ($email_address) : ?>
                <div class="mt-6 text-lg text-foreground/80 md:text-xl px-6 md:px-0">
                    <a href="mailto:<?php echo esc_attr($email_address); ?>" class="text-link hover:text-link-hover">
                        <?php echo esc_html($email_address); ?>
                    </a>
                </div>
            <?php endif; ?>
        </main>
        <?php echo $footer_html; ?>
    </div>
    <?php wp_footer(); ?>
</body>