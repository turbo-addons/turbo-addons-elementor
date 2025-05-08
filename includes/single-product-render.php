<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
// Load the main site header
get_header();

// Fetch the selected template ID

$template_id = intval(get_option('trad_selected_single_template_id'));

    if ($template_id && class_exists('\Elementor\Plugin') && get_post_type($template_id) === 'trad_single_template') {
    // Fetch the Elementor template content
    $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id);
    // Sanitize the content
    $sanitized_content = wp_kses_post($content);
    $sanitized_content = wp_kses($content, array(
        'a' => array(
            'href' => array(),
            'title' => array(),
            'target' => array(),
            'rel' => array(),
            'data-*' => array(),
        ),
        'img' => array(
            'src' => array(),
            'alt' => array(),
            'title' => array(),
            'width' => array(),
            'height' => array(),
            'class' => array(),
            'id' => array(),
            'data-*' => array(),
        ),
        'p' => array(),
        'br' => array(),
        'em' => array(),
        'strong' => array(),
        'ul' => array(),
        'li' => array(),
        'ol' => array(),
        'h1' => array(),
        'h2' => array(),
        'h3' => array(),
        'h4' => array(),
        'h5' => array(),
        'h6' => array(),
        'div' => array(
            'class' => array(),
            'id' => array(),
            'style' => array(),
            'data-*' => array(),
        ),
        'span' => array(
            'class' => array(),
            'id' => array(),
            'style' => array(),
            'data-*' => array(),
        ),
        'blockquote' => array(),
        'code' => array(),
        'pre' => array(),
        'table' => array(
            'class' => array(),
            'id' => array(),
            'style' => array(),
        ),
        'thead' => array(),
        'tbody' => array(),
        'tfoot' => array(),
        'tr' => array(),
        'th' => array(
            'scope' => array(),
        ),
        'td' => array(),
        'iframe' => array(
            'src' => array(),
            'width' => array(),
            'height' => array(),
            'frameborder' => array(),
            'allowfullscreen' => array(),
        ),
        'form' => array(
            'action' => array(),
            'method' => array(),
            'class' => array(),
            'id' => array(),
        ),
        'input' => array(
            'type' => array(),
            'name' => array(),
            'value' => array(),
            'placeholder' => array(),
            'class' => array(),
            'id' => array(),
        ),
        'button' => array(
            'type' => array(),
            'name' => array(),
            'value' => array(),
            'class' => array(),
            'id' => array(),
        ),
        'textarea' => array(
            'name' => array(),
            'placeholder' => array(),
            'rows' => array(),
            'cols' => array(),
            'class' => array(),
            'id' => array(),
        ),
        'select' => array(
            'name' => array(),
            'class' => array(),
            'id' => array(),
        ),
        'option' => array(
            'value' => array(),
        ),
        'iframe' => array(
            'src' => array(),
            'width' => array(),
            'height' => array(),
            'frameborder' => array(),
            'allowfullscreen' => array(),
        ),
        'hr' => array(),
        'sup' => array(),
        'sub' => array(),
        'small' => array(),
        'del' => array(),
        'ins' => array(),
        'mark' => array(),
        'abbr' => array(),
        'cite' => array(),
        'dl' => array(),
        'dt' => array(),
        'dd' => array(),
        'figure' => array(),
        'figcaption' => array(),
    ));


    // Check if the template has Elementor content
    if (!empty($sanitized_content)) {
        // WooCommerce hooks before main content (breadcrumbs, notices, etc.)
        do_action('woocommerce_before_main_content');
        
         // Output the sanitized Elementor content
         echo $sanitized_content;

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
