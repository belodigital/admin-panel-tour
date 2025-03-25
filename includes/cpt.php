<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the APTO Tours custom post type.
 */
add_action('init', 'apto_register_tours_cpt');
function apto_register_tours_cpt()
{
    $labels = array(
        'name' => __('APTO Tours', 'admin-panel-tour'),
        'singular_name' => __('APTO Tour', 'admin-panel-tour'),
        'menu_name' => __('Tours', 'admin-panel-tour'),
        'name_admin_bar' => __('APTO Tour', 'admin-panel-tour'),
        'add_new' => __('Add New Tour', 'admin-panel-tour'),
        'add_new_item' => __('Add New Tour', 'admin-panel-tour'),
        'edit_item' => __('Edit Tour', 'admin-panel-tour'),
        'new_item' => __('New Tour', 'admin-panel-tour'),
        'view_item' => __('View Tour', 'admin-panel-tour'),
        'search_items' => __('Search Tours', 'admin-panel-tour'),
        'not_found' => __('No tours found', 'admin-panel-tour'),
        'not_found_in_trash' => __('No tours found in Trash', 'admin-panel-tour'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-editor-help',
        'capability_type' => 'post',
        'capabilities' => array(
            'edit_post' => 'edit_apto_tour',
            'edit_posts' => 'edit_apto_tours',
            'edit_others_posts' => 'edit_others_apto_tours',
            'publish_posts' => 'publish_apto_tours',
            'read_post' => 'read_apto_tour',
            'read_private_posts' => 'read_private_apto_tours',
            'delete_post' => 'delete_apto_tour',
            'create_posts' => 'edit_apto_tours',
        ),
        'supports' => array('title'),
        'rewrite' => false,
        'query_var' => false,
        'show_in_rest' => false,
    );

    register_post_type('apto_tours', $args);
}

/**
 * Remove permalink from edit screen for APTO Tours.
 */
add_filter('get_sample_permalink_html', 'apto_remove_permalink_for_tours', 10, 5);
function apto_remove_permalink_for_tours($return, $post_id, $new_title, $new_slug, $post)
{
    if ($post->post_type === 'apto_tours') {
        return '';
    }
    return $return;
}

/**
 * Add custom columns to APTO Tours table.
 */
add_filter('manage_apto_tours_posts_columns', 'apto_tours_admin_columns');
function apto_tours_admin_columns($columns)
{
    $new_columns = array(
        'cb' => $columns['cb'],
        'title' => __('Tour Name', 'admin-panel-tour'),
        'apto_target_page' => __('Target Page', 'admin-panel-tour'),
        'date' => $columns['date'],
    );
    return $new_columns;
}

/**
 * Populate APTO Tours table columns.
 */
add_action('manage_apto_tours_posts_custom_column', 'apto_tours_admin_column_content', 10, 2);
function apto_tours_admin_column_content($column, $post_id)
{
    if ($column === 'apto_target_page') {
        $tour_config = get_post_meta($post_id, 'apto_tour_config', true);
        $tour_data = json_decode($tour_config, true);
        $target_page = $tour_data['apto_target_page'] ?? '';
        echo esc_html($target_page);
    }
}

/**
 * Add custom meta box for APTO Tours.
 */
add_action('add_meta_boxes', 'apto_add_tour_metabox');
function apto_add_tour_metabox()
{
    add_meta_box(
        'apto_tour_settings',
        __('Tour Configuration', 'admin-panel-tour'),
        'apto_tour_metabox_callback',
        'apto_tours',
        'normal',
        'high'
    );
}

/**
 * APTO Tours custom meta box callback.
 */
function apto_tour_metabox_callback($post)
{
    wp_nonce_field('apto_save_tour_meta', 'apto_tour_meta_nonce');

    $tour_config = get_post_meta($post->ID, 'apto_tour_config', true);
    $tour_config = $tour_config ? json_decode($tour_config, true) : array();

    $target_page = $tour_config['apto_target_page'] ?? '';
    $steps = $tour_config['apto_steps'] ?? array();
    $show_progress = $tour_config['apto_show_progress'] ?? false;
    $show_bullets = $tour_config['apto_show_bullets'] ?? false;
    $exit_on_overlay = $tour_config['apto_exit_on_overlay'] ?? false;
    $exit_on_esc = $tour_config['apto_exit_on_esc'] ?? false;
    $next_label = $tour_config['apto_next_label'] ?? 'Next';
    $prev_label = $tour_config['apto_prev_label'] ?? 'Back';
    $done_label = $tour_config['apto_done_label'] ?? 'Finish';
    ?>

    <div>
        <label for="apto_target_page"><?php _e('Target Page', 'admin-panel-tour'); ?></label>
        <input type="text" id="apto_target_page" name="apto_target_page" value="<?php echo esc_attr($target_page); ?>"
            style="width:100%;" />
        <small>
            <span>Examples:</span>
            <ul style="margin: 0; margin-top: 5px; margin-left: 10px;">
                <li>Dashboard - <code style="font-size: 12px;">index.php</code></li>
                <li>Posts Page - <code style="font-size: 12px;">edit.php</code></li>
                <li>Custom Post Type - <code style="font-size: 12px;">edit.php?post_type=custom_cpt</code></li>
                <li>Post Page - <code style="font-size: 12px;">post.php?post_type=custom_cpt&action=edit</code></li>
            </ul>
        </small>
    </div>

    <hr style="margin: 15px 0;">

    <div style="display: flex; flex-direction: column; gap: 10px;">
        <span style="font-size: 16px; font-weight: 700;"><?php _e('Steps Configuration', 'admin-panel-tour'); ?></span>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div id="apto-tour-steps-container" style="display: flex; flex-direction: column; gap: 10px;">
                <?php
                if (!empty($steps)) {
                    foreach ($steps as $index => $step) {
                        ?>
                        <div class="apto-tour-step"
                            style="padding: 10px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                            <div style="width: 100%; display: flex; justify-content: end;">
                                <button type="button" class="apto-remove-tour-step"
                                    style="text-align: right;"><?php _e('Remove Step', 'admin-panel-tour'); ?></button>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <div>
                                    <label><?php _e('Target Element Selector', 'admin-panel-tour'); ?></label>
                                    <input type="text" name="apto_steps[<?php echo $index; ?>][element]"
                                        value="<?php echo esc_attr($step['element'] ?? ''); ?>" style="width: 100%;" />
                                    <small><?php _e('Target element CSS selector. Leave empty to show a centered modal.', 'admin-panel-tour'); ?></small>
                                </div>
                                <div style="display: flex; flex-direction: column;">
                                    <label><?php _e('Position', 'admin-panel-tour'); ?></label>
                                    <select name="apto_steps[<?php echo $index; ?>][position]">
                                        <option value="top" <?php selected($step['position'] ?? '', 'top'); ?>>Top</option>
                                        <option value="bottom" <?php selected($step['position'] ?? '', 'bottom'); ?>>Bottom</option>
                                        <option value="left" <?php selected($step['position'] ?? '', 'left'); ?>>Left</option>
                                        <option value="right" <?php selected($step['position'] ?? '', 'right'); ?>>Right</option>
                                    </select>
                                </div>
                                <div>
                                    <label><?php _e('Text', 'admin-panel-tour'); ?></label>
                                    <textarea name="apto_steps[<?php echo $index; ?>][intro]"
                                        style="width:100%;"><?php echo esc_textarea($step['intro'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>


            <!-- Hidden template for adding new steps -->
            <div id="apto-tour-step-template" style="display: none;">
                <div class="apto-tour-step"
                    style="padding: 10px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
                    <div style="width: 100%; display: flex; justify-content: end;">
                        <button type="button" class="apto-remove-tour-step"
                            style="text-align: right;"><?php _e('Remove Step', 'admin-panel-tour'); ?></button>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div>
                            <label><?php _e('Target Element Selector', 'admin-panel-tour'); ?></label>
                            <input type="text" name="apto_steps[TEMPLATE_INDEX][element]" value="" style="width: 100%;" />
                            <small><?php _e('Target element CSS selector. Leave empty to show a centered modal.', 'admin-panel-tour'); ?></small>
                        </div>
                        <div style="display: flex; flex-direction: column;">
                            <label><?php _e('Position', 'admin-panel-tour'); ?></label>
                            <select name="apto_steps[TEMPLATE_INDEX][position]">
                                <option value="top">Top</option>
                                <option value="bottom">Bottom</option>
                                <option value="left">Left</option>
                                <option value="right">Right</option>
                            </select>
                        </div>
                        <div>
                            <label><?php _e('Text', 'admin-panel-tour'); ?></label>
                            <textarea name="apto_steps[TEMPLATE_INDEX][intro]" style="width:100%;"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of hidden template -->

            <div>
                <button type="button" id="apto-add-tour-step"><?php _e('Add Step', 'admin-panel-tour'); ?></button>
            </div>
        </div>
    </div>

    <hr style="margin: 15px 0;">

    <div style="display: flex; flex-direction: column; gap: 10px;">
        <span style="font-size: 16px; font-weight: 700;"><?php _e('Tour Settings', 'admin-panel-tour'); ?></span>
        <div style="display: flex; flex-direction: column; gap: 6px;">
            <div>
                <input type="checkbox" name="apto_show_progress" value="1" <?php checked($show_progress, true); ?>>
                <label for="apto_show_progress"><?php _e('Show Progress', 'admin-panel-tour'); ?></label>
            </div>
            <div>
                <input type="checkbox" name="apto_show_bullets" value="1" <?php checked($show_bullets, true); ?>>
                <label for="apto_show_bullets"><?php _e('Show Bullets', 'admin-panel-tour'); ?></label>
            </div>
            <div>
                <input type="checkbox" name="apto_exit_on_overlay" value="1" <?php checked($exit_on_overlay, true); ?>>
                <label for="apto_exit_on_overlay"><?php _e('Exit on Overlay Click', 'admin-panel-tour'); ?></label>
            </div>
            <div>
                <input type="checkbox" name="apto_exit_on_esc" value="1" <?php checked($exit_on_esc, true); ?>>
                <label for="apto_exit_on_esc"><?php _e('Exit on Esc', 'admin-panel-tour'); ?></label>
            </div>
        </div>
    </div>

    <hr style="margin: 15px 0;">

    <div style="display: flex; flex-direction: column; gap: 10px;">
        <span style="font-size: 16px; font-weight: 700;"><?php _e('Button Labels', 'admin-panel-tour'); ?></span>
        <div style="display: flex; flex-direction: column; gap: 6px;">
            <div>
                <label for="apto_next_label"><?php _e('Next Button Label', 'admin-panel-tour'); ?></label>
                <input type="text" id="apto_next_label" name="apto_next_label" value="<?php echo esc_attr($next_label); ?>"
                    style="width:100%;" />
            </div>
            <div>
                <label for="apto_prev_label"><?php _e('Previous Button Label', 'admin-panel-tour'); ?></label>
                <input type="text" id="apto_prev_label" name="apto_prev_label" value="<?php echo esc_attr($prev_label); ?>"
                    style="width:100%;" />
            </div>
            <div>
                <label for="apto_done_label"><?php _e('Done Button Label', 'admin-panel-tour'); ?></label>
                <input type="text" id="apto_done_label" name="apto_done_label" value="<?php echo esc_attr($done_label); ?>"
                    style="width:100%;" />
            </div>
        </div>
    </div>
    <?php
}

/**
 * Save APTO Tours meta data.
 */
add_action('save_post', 'apto_save_tour_meta');
function apto_save_tour_meta($post_id)
{
    if (!isset($_POST['apto_tour_meta_nonce']) || !wp_verify_nonce($_POST['apto_tour_meta_nonce'], 'apto_save_tour_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    /* Ensure steps are properly formatted and remove empty ones */
    $steps = isset($_POST['apto_steps']) ? array_filter($_POST['apto_steps'], function ($step) {
        return isset($step['element'], $step['intro'], $step['position']) && (!empty($step['intro']));
    }) : array();

    /* Prepare the tour configuration array */
    $tour_config = array(
        'apto_target_page' => sanitize_text_field($_POST['apto_target_page'] ?? ''),
        'apto_steps' => array_map(function ($step) {
            return array(
                'element' => isset($step['element']) && $step['element'] !== '' ? sanitize_text_field($step['element']) : null,
                'intro' => sanitize_textarea_field($step['intro'] ?? ''),
                'position' => sanitize_text_field($step['position'] ?? '')
            );
        }, $steps),
        'apto_show_progress' => isset($_POST['apto_show_progress']) ? true : false,
        'apto_show_bullets' => isset($_POST['apto_show_bullets']) ? true : false,
        'apto_exit_on_overlay' => isset($_POST['apto_exit_on_overlay']) ? true : false,
        'apto_exit_on_esc' => isset($_POST['apto_exit_on_esc']) ? true : false,
        'apto_next_label' => sanitize_text_field($_POST['apto_next_label'] ?? 'Next'),
        'apto_prev_label' => sanitize_text_field($_POST['apto_prev_label'] ?? 'Back'),
        'apto_done_label' => sanitize_text_field($_POST['apto_done_label'] ?? 'Finish')
    );

    update_post_meta($post_id, 'apto_tour_config', json_encode($tour_config));
}

/**
 * Enqueue scripts for APTO Tours admin page.
 */
add_action('admin_enqueue_scripts', 'apto_enqueue_admin_scripts');
function apto_enqueue_admin_scripts($hook)
{
    if ('post.php' === $hook || 'post-new.php' === $hook) {
        global $post;
        if ($post->post_type === 'apto_tours') {
            wp_enqueue_script(
                'wpat-admin-js',
                plugins_url('/assets/js/apto-admin.js', dirname(__FILE__)),
                array('jquery'),
                null,
                true
            );
        }
    }
}