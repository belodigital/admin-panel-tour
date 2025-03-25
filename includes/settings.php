<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add settings page to the Admin Menu.
 */
add_action('admin_menu', 'apto_add_settings_page');
function apto_add_settings_page() {
    add_options_page(
        __('APTO Settings', 'admin-panel-tour'),
        __('APTO Settings', 'admin-panel-tour'),
        'manage_options',
        'wpat-settings',
        'apto_render_settings_page'
    );
}

/**
 * Render the settings page.
 */
function apto_render_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Admin Panel Tour Settings', 'admin-panel-tour'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('apto_settings_group');
            do_settings_sections('wpat-settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * Register settings and fields.
 */
add_action('admin_init', 'apto_register_settings');
function apto_register_settings() {
    register_setting('apto_settings_group', 'apto_allowed_roles');
    register_setting('apto_settings_group', 'apto_enable_toolbar_buttons');
    register_setting('apto_settings_group', 'apto_auto_start_tours');

    add_settings_section('apto_main_settings', __('Permissions & Features', 'admin-panel-tour'), null, 'wpat-settings');

    /* Role selection */
    add_settings_field(
        'apto_allowed_roles_field',
        __('Roles Allowed to Manage Tours', 'admin-panel-tour'),
        'apto_allowed_roles_callback',
        'wpat-settings',
        'apto_main_settings'
    );

    /* Enable admin toolbar buttons */
    add_settings_field(
        'apto_enable_toolbar_buttons_field',
        __('Enable Admin Toolbar Buttons', 'admin-panel-tour'),
        'apto_enable_toolbar_buttons_callback',
        'wpat-settings',
        'apto_main_settings'
    );

    /* Enable auto-start for first-time users */
    add_settings_field(
        'apto_auto_start_tours_field',
        __('Automatically Start Tours for New Users', 'admin-panel-tour'),
        'apto_auto_start_tours_callback',
        'wpat-settings',
        'apto_main_settings'
    );
}

/**
 * Role selection field callback.
 */
function apto_allowed_roles_callback() {
    $roles = wp_roles()->roles;
    $selected_roles = get_option('apto_allowed_roles', array('administrator'));

    foreach ($roles as $role => $details) {
        $checked = in_array($role, $selected_roles) ? 'checked' : '';
        echo "<input type='checkbox' name='apto_allowed_roles[]' value='$role' $checked> $details[name] <br>";
    }
}

/**
 * Enable admin toolbar buttons callback.
 */
function apto_enable_toolbar_buttons_callback() {
    $enabled = get_option('apto_enable_toolbar_buttons', 'yes');
    ?>
    <input type="checkbox" name="apto_enable_toolbar_buttons" value="yes" <?php checked($enabled, 'yes'); ?>>
    <label><?php _e('Show "Start Tour" and "Reset Tour" buttons in the admin toolbar.', 'admin-panel-tour'); ?></label>
    <?php
}

/**
 * Enable auto-start for first-time users callback.
 */
function apto_auto_start_tours_callback() {
    $enabled = get_option('apto_auto_start_tours', 'yes');
    ?>
    <input type="checkbox" name="apto_auto_start_tours" value="yes" <?php checked($enabled, 'yes'); ?>>
    <label><?php _e('Automatically start tours for users who haven’t completed them.', 'admin-panel-tour'); ?></label>
    <?php
}

/**
 * Update roles permissions when settings are saved.
 */
add_action('update_option_apto_allowed_roles', 'apto_update_roles_permissions');
function apto_update_roles_permissions() {
    apto_remove_roles_permissions();
    apto_set_roles_permissions();
}
