<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
error_log("Turbo Addons Single Product Template Loaded");
// Load the main site header
get_header();

// Fetch the selected template ID
$template_id = get_option('trad_selected_single_template_id');

if ($template_id && class_exists('\Elementor\Plugin')) {
    // Fetch the Elementor template content
    $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id);

    // Check if the template has Elementor content
    if (!empty($content)) {
        // WooCommerce hooks before main content (breadcrumbs, notices, etc.)
        do_action('woocommerce_before_main_content');
        
        // Display the Elementor content
        echo $content;

        // WooCommerce hooks after main content (related products, etc.)
        do_action('woocommerce_after_main_content');
    } else {
        // Fallback if the template is empty
        echo '<p>No template selected or the selected template is empty.</p>';
    }
} else {
    // Fallback if no template selected
    echo '<p>No single product template selected. Please select a template in the settings.</p>';
}

// Load the main site footer
get_footer();
?>
