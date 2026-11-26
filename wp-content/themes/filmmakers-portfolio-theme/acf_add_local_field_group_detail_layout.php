   <?php
    acf_add_local_field_group(array(
        'key' => 'group_collaboration_detail_layout',
        'title' => 'Collaboration Page Layout',
        'fields' => array(
            array(
                'key' => 'field_collaboration_detail_layout',
                'label' => 'Featured image position',
                'name' => 'collaboration_detail_layout',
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
                    'value' => 'templates/collaboration-page.php',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));

    ?>