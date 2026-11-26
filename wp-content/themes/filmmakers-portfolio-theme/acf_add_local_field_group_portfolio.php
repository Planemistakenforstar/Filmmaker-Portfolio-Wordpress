 <?php
    acf_add_local_field_group(array(
        'key' => 'group_portfolio_index_layout',
        'title' => 'Portfolio Layout',
        'fields' => array(
            array(
                'key' => 'field_portfolio_index_layout',
                'label' => 'Project layout',
                'name' => 'portfolio_index_layout',
                'type' => 'radio',
                'choices' => array(
                    'editorial' => 'Editorial list',
                    'grid-2' => 'Two-column grid',
                    'grid-3' => 'Three-column grid',
                ),
                'default_value' => 'editorial',
                'layout' => 'horizontal',
                'instructions' => 'Choose how projects are arranged on this index page.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/film-index.php',
                ),
            ),
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/films.php',
                ),
            ),
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/music-videos.php',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));
    ?>