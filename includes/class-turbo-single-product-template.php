<?php
// Register Custom Post Type for Single Product Templates
add_action('init', function () {
    register_post_type('trad_single_template', [
        'labels' => [
            'name' => __('Single Product Templates', 'turbo-addons-elementor'),
            'singular_name' => __('Single Product Template', 'turbo-addons-elementor'),
        ],
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => ['title', 'editor', 'elementor'],
        'show_in_rest' => true,
        'rewrite' => false,
        'menu_icon' => 'dashicons-products',
    ]);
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
    if (isset($_POST['trad_selected_template'])) {
        update_option('trad_selected_single_template_id', intval($_POST['trad_selected_template']));
        echo '<div class="updated"><p>Template saved!</p></div>';
    }

    $selected_id = get_option('trad_selected_single_template_id');
    $templates = get_posts([
        'post_type' => 'trad_single_template',
        'posts_per_page' => -1,
        'post_status' => 'publish'
    ]);

    echo '<div class="wrap"><h1>Select Single Product Template</h1><form method="post">';
    echo '<select name="trad_selected_template">';
    echo '<option value="">-- Select Template --</option>';
    foreach ($templates as $template) {
        $selected = selected($selected_id, $template->ID, false);
        echo "<option value='{$template->ID}' $selected>{$template->post_title}</option>";
    }
    echo '</select><br><br><input type="submit" class="button button-primary" value="Save Template"></form></div>';
}

// Render template on WooCommerce single product pages
add_action('template_redirect', function () {
    if (!is_product()) return;

    $template_id = get_option('trad_selected_single_template_id');
    if ($template_id && class_exists('\Elementor\Plugin')) {
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id);
        if (!empty($content)) {
            // Remove Woo default output
            remove_all_actions('woocommerce_before_main_content');
            remove_all_actions('woocommerce_after_main_content');
            remove_all_actions('woocommerce_sidebar');
            remove_all_actions('woocommerce_before_single_product');
            remove_all_actions('woocommerce_after_single_product');
            remove_all_actions('woocommerce_single_product_summary');

            // Render our template
            echo $content;
            exit;
        }
    }
});