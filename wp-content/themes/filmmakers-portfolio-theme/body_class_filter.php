<?php
// body_class_filter.php
add_filter('body_class', function ($classes) {
    $page_templates = array(
        'templates/film-page.php' => 'film-template',
        'templates/film-index.php' => 'film-index-template',
        'templates/collaboration-page.php' => 'collaboration-template',
        'templates/short-films-page.php' => 'short-films-template',
        'templates/writings-page.php' => 'writings-template',
        'templates/about-page.php' => 'about-template',
    );

    foreach ($page_templates as $template => $class) {
        if (is_page_template($template)) {
            $classes[] = $class;
        }
    }

    return $classes;
});
