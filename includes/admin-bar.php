<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add the admin bar buttons
 */
add_action('admin_bar_menu', 'apto_add_admin_bar_buttons', 999);
function apto_add_admin_bar_buttons($wp_admin_bar) {
    if (!is_admin() || !is_admin_bar_showing()) {
        return;
    }

    $enable_toolbar = get_option('apto_enable_toolbar_buttons', 'yes');
    if ($enable_toolbar !== 'yes') {
        return;
    }

    $wp_admin_bar->add_node(array(
        'id'    => 'apto_start_tour',
        'title' => '<span style="margin-top: 2px;" class="ab-icon dashicons dashicons-editor-help"></span> ' . __('Start Tour', 'admin-panel-tour'),
        'href'  => '#',
        'meta'  => array('onclick' => 'wpatStartTour(); return false;')
    ));

    // Reset Tour Button
    /* $wp_admin_bar->add_node(array(
        'id'    => 'apto_clear_storage',
        'title' => '<span class="ab-icon dashicons dashicons-image-rotate"></span> ' . __('Reset Tour', 'admin-panel-tour'),
        'href'  => '#',
        'meta'  => array('onclick' => 'wpatClearTourStorage(); return false;')
    )); */
}

