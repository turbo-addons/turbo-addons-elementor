<?php
// Register Custom Post Type for Single Product Templates
add_action('init', function () {
    register_post_type('trad_single_template', [
        'labels' => [
            'name' => __('TA Templates', 'turbo-addons-elementor'),
            'singular_name' => __('Single Product Template', 'turbo-addons-elementor'),
        ],
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => ['title', 'editor', 'elementor'],
        'show_in_rest' => true,
        'rewrite' => false,
        'menu_icon' => plugin_dir_url(dirname(__FILE__)) . '/assets/images/ta-custom-tem-icon.png',
        'menu_position' => 21,
    ]);
});


// Enqueue Elementor styles for single product template
add_action('wp_enqueue_scripts', function () {
    if (is_product()) {
        // Load Elementor frontend styles
        \Elementor\Plugin::instance()->frontend->enqueue_styles();
    }
});

// Make Custom Post Type editable with Elementor
add_action('elementor/init', function () {
    add_post_type_support('trad_single_template', 'elementor');
});

// Add admin submenu to select the template
add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=trad_single_template',
        __('Template Settings', 'turbo-addons-elementor'),
        __('Settings', 'turbo-addons-elementor'),
        'manage_options',
        'trad-template-settings',
        'trad_render_template_settings_page'
    );
});

function trad_render_template_settings_page() {
    // Handle form submission securely
    if (isset($_POST['trad_selected_template'])) {
        // Check for nonce
        if (!isset($_POST['_trad_nonce']) || !wp_verify_nonce($_POST['_trad_nonce'], 'trad_template_settings_nonce')) {
            wp_die('Nonce verification failed. Please try again.');
        }

        // Update the selected template ID
        update_option('trad_selected_single_template_id', intval($_POST['trad_selected_template']));
        echo '<div class="updated"><p>Template saved!</p></div>';
    }

    // Fetch the current selected template ID
    $selected_id = intval(get_option('trad_selected_single_template_id'));
    $templates = get_posts([
        'post_type' => 'trad_single_template',
        'posts_per_page' => -1,
        'post_status' => 'publish'
    ]);

    // Render the settings page
    echo '<div class="wrap"><h1>Select Single Product Template</h1>';
    echo '<form method="post">';
    
    // Add nonce field for security (must be inside the form)
    wp_nonce_field('trad_template_settings_nonce', '_trad_nonce');
    
    echo '<select name="trad_selected_template">';
    echo '<option value="">-- Select Template --</option>';
    foreach ($templates as $template) {
        $selected = selected($selected_id, $template->ID, false);
        echo "<option value='{$template->ID}' $selected>{$template->post_title}</option>";
    }
    echo '</select><br><br>';
    echo '<input type="submit" class="button button-primary" value="Save Template">';
    echo '</form></div>';
}

// Render template on WooCommerce single product pages
add_filter('template_include', function ($template) {
    // Make sure we're on a single product page
    if (is_singular('product') && !is_admin() && class_exists('\Elementor\Plugin')) {
        // Fetch the selected template ID
        $template_id = get_option('trad_selected_single_template_id');
        
        // Only override if a template is selected
        if ($template_id) {
            // Build the full path to the custom template
            $custom_template = plugin_dir_path(__DIR__) . 'includes/single-product-render.php';

            // Debugging line
            error_log("Custom template path: " . $custom_template);

            // Force the template override
            if (file_exists($custom_template)) {
                error_log("Custom template loaded");
                return $custom_template;
            } else {
                error_log("Custom template not found: " . $custom_template);
            }
        } else {
            error_log("No template ID selected");
        }
    }
    
    return $template;
}, 9999);  // Use a high priority to override other hooks
