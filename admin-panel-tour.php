<?php
/**
 * Plugin Name: Admin Panel Tour
 * Description: Create a custom guided tour for WordPress Admin Panel.
 * Version:     1.0
 * Author:      Belo Digital
 * Author URI:  https://www.belodigital.com/
 * License:     GPL2
 * Text Domain: admin-panel-tour
 */

if (!defined('ABSPATH')) {
    exit;
}

/* Load plugin files */
require_once plugin_dir_path(__FILE__) . 'includes/cpt.php';         // Custom Post Type
require_once plugin_dir_path(__FILE__) . 'includes/settings.php';    // Settings Page
require_once plugin_dir_path(__FILE__) . 'includes/permissions.php'; // User Permissions
require_once plugin_dir_path(__FILE__) . 'includes/scripts.php';     // Enqueue Scripts
require_once plugin_dir_path(__FILE__) . 'includes/admin-bar.php';   // Admin Toolbar Buttons
require_once plugin_dir_path(__FILE__) . 'includes/activation.php';  // Activation and Deactivation

/* Register activation and deactivation hooks */
register_activation_hook(__FILE__, 'apto_plugin_activate');
register_deactivation_hook(__FILE__, 'apto_plugin_deactivate');
