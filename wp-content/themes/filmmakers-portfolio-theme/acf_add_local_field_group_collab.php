  <?php
    // Collaboration Page Details
    acf_add_local_field_group(array(
        'key' => 'group_collaboration_page_details',
        'title' => 'Collaboration Details',
        'fields' => array(
            array(
                'key' => 'field_collaboration_year',
                'label' => 'Year',
                'name' => 'collaboration_year',
                'type' => 'text',
            ),
            array(
                'key' => 'field_collaboration_type',
                'label' => 'Project Type',
                'name' => 'collaboration_project_type',
                'type' => 'text',
            ),
            array(
                'key' => 'field_collaboration_credit',
                'label' => 'Project Credit',
                'name' => 'collaboration_credit',
                'type' => 'text',
            ),
            array(
                'key' => 'field_collaboration_role',
                'label' => 'Role',
                'name' => 'collaboration_role',
                'type' => 'text',
            ),
            array(
                'key' => 'field_collaboration_synopsis',
                'label' => 'Synopsis',
                'name' => 'collaboration_synopsis',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_collaboration_festivals',
                'label' => 'Festivals',
                'name' => 'festivals',
                'type' => 'g10der_repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_collaboration_festival_award',
                        'label' => 'Award / Selection',
                        'name' => 'award',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_collaboration_festival_name',
                        'label' => 'Festival Name',
                        'name' => 'festival_name',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_collaboration_duration',
                'label' => 'Duration',
                'name' => 'collaboration_duration',
                'type' => 'text',
            ),
            array(
                'key' => 'field_collaboration_link',
                'label' => 'Project Link',
                'name' => 'collaboration_link',
                'type' => 'url',
                'return_format' => 'url',
            ),
            array(
                'key' => 'field_collaboration_link_label',
                'label' => 'Link Label',
                'name' => 'collaboration_link_label',
                'type' => 'text',
                'default_value' => 'Watch',
            ),
            array(
                'key' => 'field_collaboration_roles',
                'label' => 'Credits',
                'name' => 'roles',
                'type' => 'g10der_repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_collaboration_credit_role',
                        'label' => 'Role',
                        'name' => 'role',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_collaboration_credit_name',
                        'label' => 'Name',
                        'name' => 'name',
                        'type' => 'text',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'collaboration',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ));

    ?>