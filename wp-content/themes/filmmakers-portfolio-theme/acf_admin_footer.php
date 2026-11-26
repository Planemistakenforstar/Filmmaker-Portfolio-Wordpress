<?php

add_action('acf/input/admin_footer', function () {
    $screen = get_current_screen();
    if (! $screen || 'page' !== $screen->post_type) {
        return;
    }
?>
    <script>
        (function() {
            if (!window.wp || !wp.data) {
                return;
            }
            var fieldMeta = {
                field_portfolio_index_layout: 'portfolio_index_layout',
                field_film_detail_layout: 'film_detail_layout',
                field_collaboration_detail_layout: 'collaboration_detail_layout'
            };
            document.addEventListener('change', function(event) {
                var field = event.target;
                if (!field || !field.name) {
                    return;
                }
                var match = field.name.match(/^acf\[(field_[^\]]+)\]$/);
                if (!match || !fieldMeta[match[1]]) {
                    return;
                }
                var editor = wp.data.select('core/editor');
                var currentMeta = editor.getEditedPostAttribute('meta') || {};
                var nextMeta = Object.assign({}, currentMeta);
                nextMeta[fieldMeta[match[1]]] = field.value;
                wp.data.dispatch('core/editor').editPost({
                    meta: nextMeta
                });
            });
        })();
    </script>
<?php
});
?>