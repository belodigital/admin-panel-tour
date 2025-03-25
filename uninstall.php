<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/* Plugin options */
$plugin_options = array(
    'apto_allowed_roles',
    'apto_enable_toolbar_buttons',
    'apto_auto_start_tours',
);

/**
 * Delete all APTO Tours posts
 */
function apto_delete_tours() {
    $apto_tours = get_posts(array(
        'post_type'      => 'apto_tours',
        'posts_per_page' => -1,
        'fields'         => 'ids' 
    ));

    foreach ($apto_tours as $post_id) {
        wp_delete_post($post_id, true);
    }
}

array_map('delete_option', $plugin_options);
apto_remove_roles_permissions();
apto_delete_tours();
