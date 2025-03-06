<?php
if (!defined('ABSPATH')) exit;
// AJAX handler for fetching subcategories
add_action('wp_ajax_fetch_subcategories', 'trad_fetch_subcategories');
add_action('wp_ajax_nopriv_fetch_subcategories', 'trad_fetch_subcategories');
function trad_fetch_subcategories() {
    $category_id = intval($_POST['category_id']);
    $subcategories = get_categories(['parent' => $category_id, 'hide_empty' => false]);
    if (!empty($subcategories)) {
        foreach ($subcategories as $subcategory) {
            echo '<button class="trad-subcategory-btn" data-subcategory-id="' . esc_attr($subcategory->term_id) . '">' . esc_html($subcategory->name) . '</button>';
        }
    }
    wp_die();
}

// AJAX handler for fetching posts
add_action('wp_ajax_fetch_posts', 'trad_fetch_posts');
add_action('wp_ajax_nopriv_fetch_posts', 'trad_fetch_posts');
function trad_fetch_posts() {
    $subcategory_id = intval($_POST['subcategory_id']);
    $posts = get_posts(['category' => $subcategory_id, 'posts_per_page' => -1]);
    if (!empty($posts)) {
        echo '<ul>';
        foreach ($posts as $post) {
            echo '<li><a href="' . get_permalink($post->ID) . '">' . esc_html($post->post_title) . '</a></li>';
        }
        echo '</ul>';
    }
    wp_die();
}