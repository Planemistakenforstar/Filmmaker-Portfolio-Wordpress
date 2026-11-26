   <?php
    acf_add_local_field_group(array(
        'key' => 'group_writing_details',
        'title' => 'Publication Details',
        'fields' => array(
            array(
                'key' => 'field_writing_publication',
                'label' => 'Publication',
                'name' => 'writing_publication',
                'type' => 'text',
            ),
            array(
                'key' => 'field_writing_publication_details',
                'label' => 'Publication Details',
                'name' => 'writing_publication_details',
                'type' => 'text',
                'instructions' => 'For example: Issue 18, 2023 or MSc Thesis.',
            ),
            array(
                'key' => 'field_writing_year',
                'label' => 'Year',
                'name' => 'writing_year',
                'type' => 'text',
            ),
            array(
                'key' => 'field_writing_language',
                'label' => 'Language',
                'name' => 'writing_language',
                'type' => 'text',
            ),
            array(
                'key' => 'field_writing_issue_url',
                'label' => 'Publication / Issue URL',
                'name' => 'writing_issue_url',
                'type' => 'url',
                'return_format' => 'url',
            ),
            array(
                'key' => 'field_writing_full_text',
                'label' => 'External Full Text',
                'name' => 'writing_full_text',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_writing_bibliography',
                'label' => 'Bibliography',
                'name' => 'writing_bibliography',
                'type' => 'textarea',
            )
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'writing',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));
    ?>