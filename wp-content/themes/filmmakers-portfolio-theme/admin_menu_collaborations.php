<?php

add_action('init', function () {
    $collaboration_label = get_option('collaboration_admin_label', 'Collaborations');
    register_post_type('collaboration', array(
        'labels' => array(
            'name'          => $collaboration_label,
            'menu_name'     => $collaboration_label,
            'singular_name' => 'Collaboration',
            'add_new_item'  => 'Add New Collaboration',
            'edit_item'     => 'Edit Collaboration',
            'all_items'     => sprintf('All %s', $collaboration_label),
        ),
        'menu_icon'           => 'dashicons-images-alt2',
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_rest'        => false,
        'has_archive'         => false,
        'rewrite'             => false,
        'supports'            => array('title', 'editor', 'thumbnail', 'page-attributes'),
    ));
});

add_action('admin_init', function () {
    register_setting('collaboration_settings', 'collaboration_admin_label', array(
        'type'              => 'string',
        'sanitize_callback' => function ($label) {
            $label = sanitize_text_field($label);

            return '' !== $label ? $label : 'Collaborations';
        },
        'default'           => 'Collaborations',
    ));
});

add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=collaboration',
        'Collaboration Settings',
        'Label Settings',
        'manage_options',
        'collaboration-label-settings',
        function () {
?>
        <div class="wrap">
            <h1>Collaboration Settings</h1>
            <form action="options.php" method="post">
                <?php settings_fields('collaboration_settings'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="collaboration_admin_label">Admin menu label</label></th>
                        <td>
                            <input
                                type="text"
                                id="collaboration_admin_label"
                                name="collaboration_admin_label"
                                value="<?php echo esc_attr(get_option('collaboration_admin_label', 'Collaborations')); ?>"
                                class="regular-text">
                            <p class="description">This label appears in the admin menu and collaboration list.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
<?php
        }
    );
});
