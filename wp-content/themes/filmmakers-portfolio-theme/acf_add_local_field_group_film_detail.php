   <?php
    acf_add_local_field_group(array(
        'key' => 'group_film_detail_layout',
        'title' => 'Film Page Layout',
        'fields' => array(
            array(
                'key' => 'field_film_detail_layout',
                'label' => 'Featured image position',
                'name' => 'film_detail_layout',
                'type' => 'radio',
                'choices' => array(
                    'standard' => 'After the title',
                    'image-first' => 'Before the title',
                ),
                'default_value' => 'standard',
                'layout' => 'horizontal',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/film-page.php',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));

    ?>