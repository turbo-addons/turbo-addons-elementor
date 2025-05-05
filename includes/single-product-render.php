<?php
get_header();

$template_id = get_option('trad_selected_single_template_id');
if ($template_id && class_exists('\Elementor\Plugin')) {
    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id);
}

get_footer();
