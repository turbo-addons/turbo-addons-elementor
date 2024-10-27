<?php
// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue necessary styles
function turbo_addons_admin_enqueue_styles() {
    wp_enqueue_style('turbo-addons-admin-style', plugin_dir_url(__FILE__) . 'assets/css/admin-style.css');
}
add_action('admin_enqueue_scripts', 'turbo_addons_admin_enqueue_styles');

// Function to render the admin page
function turbo_addons_admin_page() {
    ?>
    <div class="wrap turbo-addons-dashboard">
        <div class="turbo-addons-sidebar">
            <ul class="menu-list">
                <li class="active"><a href="#"><?php esc_html_e('General', 'turbo-addons'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Elements', 'turbo-addons'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Extensions', 'turbo-addons'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Tools', 'turbo-addons'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Integrations', 'turbo-addons'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Go Premium', 'turbo-addons'); ?></a></li>
            </ul>
        </div>
        <div class="turbo-addons-content">
            <div class="header-section">
                <h1><?php esc_html_e('What New in Turbo Addons?', 'turbo-addons'); ?></h1>
                <p>New features, improvements, and updates for Turbo Addons.</p>
                <a href="#" class="view-changelog"><?php esc_html_e('View Changelog', 'turbo-addons'); ?></a>
            </div>

            <div class="widgets-section">
                <h2><?php esc_html_e('Manage Widgets', 'turbo-addons'); ?></h2>
                <form method="post" action="">
                    <?php
                    // Check if the form was submitted
                    if (isset($_POST['save_changes'])) {
                        // Update the options
                        $widgets = isset($_POST['widgets']) ? $_POST['widgets'] : [];
                        update_option('turbo_addons_widgets', $widgets);
                        echo '<div class="updated"><p>' . esc_html__('Settings saved.', 'turbo-addons') . '</p></div>';
                    }

                    // Retrieve the current widget settings
                    $widgets = get_option('turbo_addons_widgets', []);

                    // List of widgets
                    $all_widgets = [
                        'TRAD_Testimonial_Slider' => 'Testimonial Slider',
                        'flip-box' => 'Flip Box',
                        'progress-milestone' => 'Progress Milestone',
                        'review-template' => 'Review Template',
                        'testimonial' => 'Testimonial',
                        'timeline-story' => 'Timeline Story',
                        'polygon3Dcarousel' => '3D Carousel',
                    ];

                    // Display the widgets in a grid
                    echo '<div class="widgets-grid">';
                    foreach ($all_widgets as $widget_key => $widget_name) {
                        $is_active = in_array($widget_key, $widgets);
                        ?>
                        <div class="widget-card">
                            <label>
                                <input type="checkbox" name="widgets[]" value="<?php echo esc_attr($widget_key); ?>" <?php checked($is_active); ?> />
                                <span><?php echo esc_html($widget_name); ?></span>
                            </label>
                        </div>
                        <?php
                    }
                    echo '</div>';
                    ?>
                    <p>
                        <input type="submit" name="save_changes" class="button button-primary" value="<?php esc_attr_e('Save Changes', 'turbo-addons'); ?>" />
                    </p>
                </form>
            </div>
        </div>
    </div>
    <?php
}
// Function to safely construct the URL for the icon
function safe_url($url) {
    return esc_url($url); // Use WordPress's esc_url() to sanitize the URL
}
// Register the admin menu
function turbo_addons_add_admin_menu() {
    $icon_url = safe_url(plugin_dir_url(__FILE__) . 'assets/images/turbo-icon.png');
    add_menu_page(
        'Turbo Addons',
        'Turbo Addons',
        'manage_options',
        'turbo_addons',
        'turbo_addons_admin_page',
        $icon_url,
        20
    );
}
add_action('admin_menu', 'turbo_addons_add_admin_menu');

