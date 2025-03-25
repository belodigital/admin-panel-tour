<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get APTO Capabilities
 */
function apto_get_capabilities() {
    return array(
        'edit_apto_tour',
        'edit_apto_tours',
        'edit_others_apto_tours',
        'publish_apto_tours',
        'read_apto_tour',
        'read_private_apto_tours',
        'delete_apto_tour',
    );
}

/**
 * Assign Capabilities to Allowed Roles
 */
function apto_set_roles_permissions() {
    $allowed_roles = get_option('apto_allowed_roles', array('administrator'));
    $capabilities = apto_get_capabilities();

    foreach ($allowed_roles as $role) {
        $role_object = get_role($role);
        if ($role_object) {
            array_map([$role_object, 'add_cap'], $capabilities);
        }
    }
}

/**
 * Remove Capabilities from All Roles
 */
function apto_remove_roles_permissions() {
    $capabilities = apto_get_capabilities();

    foreach (wp_roles()->roles as $role => $details) {
        $role_object = get_role($role);
        if ($role_object) {
            array_map([$role_object, 'remove_cap'], $capabilities);
        }
    }
}
