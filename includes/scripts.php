<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue scripts and styles for the admin area.
 */
add_action('admin_enqueue_scripts', 'apto_admin_enqueue_scripts');
function apto_admin_enqueue_scripts($hook) {
    /* Load Intro.js library */
    wp_enqueue_script(
        'introjs', 
        'https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js', 
        array('jquery'), 
        null, 
        true
    );
    
    wp_enqueue_style(
        'introjs-css', 
        'https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css'
    );

    /* Load custom admin script */
    wp_enqueue_script(
        'admin-panel-tour', 
        plugins_url('/assets/js/admin-panel-tour.js', dirname(__FILE__)), 
        array('jquery', 'introjs'), 
        null, 
        true
    );

    /* Fetch all saved published tours */
    $tours = new WP_Query(array(
        'post_type'      => 'apto_tours',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'orderby'        => 'date',
        'order'          => 'ASC',
    ));

    $tours_with_meta = array();
    foreach ($tours->posts as $post_id) {
        $tour_config = get_post_meta($post_id, 'apto_tour_config', true);

        if (!empty($tour_config)) {
            $tours_with_meta[] = json_decode($tour_config, true);
        }
    }

    $auto_start_tours = (get_option('apto_auto_start_tours', 'yes') === 'yes') ? true : false;

    $target_page = $hook;
    $current_cpt = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';

    global $post;
    $post_id = isset($post) && is_object($post) ? $post->ID : null;

    if ($post_id) {
        $post_type = get_post_type($post_id);
        $target_page = $post_id . $target_page . "?post_type=" . $post_type . "&action=edit";
    } elseif ($current_cpt) {
        $target_page = $target_page . "?post_type=" . $current_cpt;
    }

    /* global $post;
    $post_id = isset($post) && is_object($post) ? $post->ID : null;
    $current_screen = get_current_screen();

    if ($post_id && $current_screen && $current_screen->base === 'post') {
        $post_type = get_post_type($post_id);
        $target_page = "post.php?post=" . $post_id . "&action=edit&post_type=" . $post_type;
    } elseif ($current_screen && $current_screen->base === 'edit') {
        $current_cpt = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';
        $target_page = "edit.php?post_type=" . $current_cpt;
    } */


    wp_localize_script('admin-panel-tour', 'apto_data', array(
        'target_page'      => $target_page,
        'tours'            => $tours_with_meta,
        'auto_start_tours' => $auto_start_tours,
    ));
}
