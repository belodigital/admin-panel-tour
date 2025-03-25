<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * On plugin activation.
 */
function apto_plugin_activate() {
    if (!get_option('apto_allowed_roles')) {
        add_option('apto_allowed_roles', array('administrator'));
    }

    if (!get_option('apto_enable_toolbar_buttons')) {
        add_option('apto_enable_toolbar_buttons', 'yes');
    }

    if (!get_option('apto_auto_start_tours')) {
        add_option('apto_auto_start_tours', 'yes');
    }

    apto_set_roles_permissions();

    flush_rewrite_rules();
}

/**
 * On plugin deactivation.
 */
function apto_plugin_deactivate() {
    apto_remove_roles_permissions();

    flush_rewrite_rules();
}
