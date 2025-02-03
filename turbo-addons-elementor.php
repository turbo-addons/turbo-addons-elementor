<?php
/**
 * Plugin Name: Turbo Addons Elementor
 * Plugin URI: https://turbo-addons.com/turbo-addons
 * Description: Turbo-Addons is towards limitless Elementor Addons with 60+ Elementor Free & Pro Widgets Coming for easy Customization.
 * Version: 1.6.6
 * Author: Turbo Addons
 * Author URI: https://turbo-addons.com/
 * License: GPLv3
 * License URI: https://opensource.org/licenses/GPL-3.0
 * Text Domain: turbo-addons-elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define the free version's constant
if ( ! defined( 'TURBO_ADDONS_VERSION' ) ) {
    define( 'TURBO_ADDONS_VERSION', '1.0.0' ); // Update the version as necessary
}

/**
 * Main Plugin Class
 * @since 1.0.0
 */
final class TRAD_Turbo_Addons {

    const TRAD_TURBO_ADDONS_PLUGIN_VERSION = '1.0.0';
    const TRAD_TURBO_ADDONS_MIN_ELEMENTOR_VERSION = '3.0.0';
    const TRAD_TURBO_ADDONS_MIN_PHP_VERSION = '7.4';
    
    private static $_instance = null;

    /**
     * Singleton Instance Method
     * @since 1.0.0
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     * @since 1.0.0
     */
    public function __construct() {
        $this->define_constants();
        // Include the helper file
        include_once plugin_dir_path(__FILE__) . 'helper/helper.php';
        require_once plugin_dir_path(__FILE__) . 'helper/classes/helperClass.php';
        add_action( 'wp_enqueue_scripts', 'trad_enqueue_scripts_styles' );
        add_action( 'init', [ $this, 'trad_load_textdomain' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );
        add_action( 'elementor/editor/wp_head', [ $this, 'trad_editor_icon_enqueue_scripts' ] );
        // add_action( 'elementor/frontend/before_enqueue_styles', [$this, 'trad_add_turbo_icon'], 1 );
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'trad_enqueue_panel_scripts' ], 999 );

        // Hook into plugin update process
        add_action( 'upgrader_process_complete', [ $this, 'trad_update_json_files_on_plugin_update' ], 10, 2 );
        // Register activation and deactivation hooks for tracking
        register_activation_hook(__FILE__, [$this, 'trad_turbo_on_activation']);
        register_deactivation_hook(__FILE__, [$this, 'trad_turbo_on_deactivation']);

        // Hook into plugin upgrade process for tracking
        add_action('upgrader_process_complete', [$this, 'trad_turbo_on_upgrade'], 11, 2);
        // Check if Elementor is active
        if ( did_action( 'elementor/loaded' ) ) {
            register_activation_hook( __FILE__, [ $this, 'turbo_addons_elementor_activate' ] );
            add_action( 'admin_init', [ $this, 'handle_activation_redirect' ] );
        } else {
            add_action( 'admin_notices', [ $this, 'trad_admin_notice_missing_main_plugin' ] );
        }      
    }

    /**
     * Define Plugin Constants
     * @since 1.0.0
     */
    private function define_constants() {
        define( 'TRAD_TURBO_ADDONS_PLUGIN_URL', trailingslashit( plugins_url( '/', __FILE__ ) ) );
        define( 'TRAD_TURBO_ADDONS_PLUGIN_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
        define( 'TRAD_TURBO_ADDONS_PLUGIN_VERSION', '1.5.5' );

        // Include the necessary plugin management functions if not already included
        if ( ! function_exists( 'get_plugins' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        if ( ! function_exists( 'is_plugin_active' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $active_plugins = get_option( 'active_plugins' );
        $all_plugins = get_plugins();
        $pro_plugin_found = false; // Default to false

        foreach ( $active_plugins as $plugin_file ) {
            if ( isset( $all_plugins[ $plugin_file ] ) ) {
                $plugin = $all_plugins[ $plugin_file ];
                if ( $plugin['Name'] === 'Turbo Addons Elementor Pro' ) {
                    $pro_plugin_found = true;
                    break; // Exit the loop as soon as the plugin is found
                }
            }
        }

        define( 'TRAD_TURBO_ADDONS_PRO_PLUGIN_IS_ACTIVE', $pro_plugin_found );
    }

    // Register activation hook to redirect after plugin activation
    public function turbo_addons_elementor_activate() {
        // Set a transient to show the redirect
        set_transient( 'turbo_addons_activation_redirect', true, 30 ); // 30 seconds
    }

    public function handle_activation_redirect() {
        if ( get_transient( 'turbo_addons_activation_redirect' ) ) {
            delete_transient( 'turbo_addons_activation_redirect' ); // Clean up the transient
            wp_redirect( admin_url( 'admin.php?page=turbo_addons' ) ); // Redirect to the admin homepage
            exit; // Always exit after redirecting
        }
    }

    public function trad_editor_icon_enqueue_scripts() {
        wp_enqueue_style( 'trad-widget-icons', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/trad-icons/style.css', [], '1.0', '' );
    }


    /**
     * Enqueue Scripts & Styles
     * @since 1.0.0
     */

    public function trad_enqueue_panel_scripts() {
		wp_enqueue_script(
			'turbo-premium-promotion-script',
			TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/admin/editor.min.js',
			[ 'jquery'],
			TRAD_TURBO_ADDONS_PLUGIN_PATH,
			true
		);  

        // Enqueue the editor.js script for Elementor Editor
        wp_enqueue_script(
            'trad-add-template-script',
            TRAD_TURBO_ADDONS_PLUGIN_URL . 'library/assets/editor.js',
            [ 'jquery', 'elementor-editor' ], // Dependencies
            TURBO_ADDONS_VERSION, // Version for cache busting
            true // Load in footer
        );

        // Localize the script to pass PHP variables to JavaScript
        if( TRAD_TURBO_ADDONS_PRO_PLUGIN_IS_ACTIVE == true ) {
            wp_localize_script(
                'trad-add-template-script',
                'tradAddonsData',
                [
                    'pluginURL'         => TRAD_TURBO_ADDONS_PLUGIN_URL, // Base URL of your plugin
                    'iconURL'           => TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/images/icon.png',
                    'isProActive'      => 'pro',
                ]
            );
        }else{
            wp_localize_script(
                'trad-add-template-script',
                'tradAddonsData',
                [
                    'pluginURL'         => TRAD_TURBO_ADDONS_PLUGIN_URL, // Base URL of your plugin
                    'iconURL'           => TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/images/icon.png',
                    'isProActive'      => 'free',
                ]
            );
        }

        // Enqueue the custom CSS file for styling

        wp_enqueue_style(
            'trad-add-template-style',
            TRAD_TURBO_ADDONS_PLUGIN_URL . 'library/assets/editor.css', // CSS file path
            [],
            TURBO_ADDONS_VERSION // Version for cache busting
        );
	}

    /**
     * Update JSON file on plugin update
     * @since 1.0.0
     */
    public function trad_update_json_files_on_plugin_update( $upgrader_object, $options ) {
        if ( $options['action'] === 'update' && $options['type'] === 'plugin' ) {
            if ( isset( $options['plugins'] ) && in_array( plugin_basename( __FILE__ ), $options['plugins'] ) ) {
                // Define URLs for JSON files
                $blocks_json_url = TRAD_TURBO_ADDONS_PLUGIN_URL . 'library/templates/blocks/index.json';
                $pages_json_url = TRAD_TURBO_ADDONS_PLUGIN_URL . 'library/templates/pages/index.json';

                // Call the JSON URLs to update cache
                $this->fetch_json_data($blocks_json_url);
                $this->fetch_json_data($pages_json_url);
            }
        }
    }

    /**
     * Fetch JSON data and bypass cache by adding a query string.
     *
     * @param string $url The URL to fetch.
     */
    private function fetch_json_data( $url ) {
        // Add a cache-busting query string
        $url_with_cache_buster = $url . '?v=' . time();

        // Perform the GET request
        $response = wp_remote_get( $url_with_cache_buster );

        // Log errors if any
        if ( is_wp_error( $response ) ) {
            // error_log( 'Failed to fetch JSON from: ' . $url_with_cache_buster );
            return;
        }

        // Log the success for debugging (Optional)
        // error_log( 'Successfully fetched JSON from: ' . $url_with_cache_buster );
    }

    /**
     * Load Text Domain for Translations
     * @since 1.0.0
     */
    public function trad_load_textdomain() {
        load_plugin_textdomain( 'turbo-addons', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    /**
     * Initialize the plugin
     * @since 1.0.0
     */
    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'trad_admin_notice_missing_main_plugin' ] );
            return;
        }

        if ( ! version_compare( ELEMENTOR_VERSION, self::TRAD_TURBO_ADDONS_MIN_ELEMENTOR_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'trad_admin_notice_minimum_elementor_version' ] );
            return;
        }

        if ( ! version_compare( PHP_VERSION, self::TRAD_TURBO_ADDONS_MIN_PHP_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'trad_admin_notice_minimum_php_version' ] );
            return;
        }

        add_action( 'elementor/init', [ $this, 'trad_init_category' ] );
        add_action( 'elementor/widgets/widgets_registered', [ $this, 'trad_init_widgets' ] );

        if (is_admin()) {
            include_once ABSPATH . 'wp-admin/includes/plugin.php';
            if(did_action( 'elementor/loaded' )) {
                // Ensure the plugin.php file is included to use is_plugin_active
                if ( ! $this->is_turbo_addons_elementor_pro_active() ) {
                    $this->custom_actions();
                    require_once plugin_dir_path(__FILE__) . 'admin/admin-page.php';
                }
            }else{
                add_action( 'admin_notices', [ $this, 'trad_admin_notice_missing_main_plugin' ] );
                return;
            }
            
        }
    }
    
    /**
     * Check if Turbo Addons Elementor Pro is active
     * @return bool
     */
    private function is_turbo_addons_elementor_pro_active() {
        return is_plugin_active( 'turbo-addons-elementor-pro/turbo-addons-elementor-pro.php' );
    }

    /**
     * Initialize Widgets
     * @since 1.0.0
     */
    public function trad_init_widgets() {
        // Retrieve the widget settings from the database
        $widgets = get_option('turbo_addons_widgets', []);
    
        // Define an array to map widget keys to their corresponding file paths
        $widget_files = get_widget_lists();

        if (empty($widgets)) {
            $widgets = [
                'advanced-heading',
                'contact-info',                                  
                'popular-post',            
                'preview-card',            
                'pricing-table',          
                'animated_text_effects', 
                'icon-button',              
                'section-shape-divider', 
                'countdown-timer',      
                'social-bar',                 
                'review-star',               
                'most-top-bar',             
                'team-slider',              
                'fancy-card',                
                'fancy-alert',             
                'dual-header',               
                'info-box',                     
                'business-hour',           
                'carousel',                     
                'call-to-action',       
                'accordion',                 
                'tooltip',                      
                'floating-effect',       
                'image-overlay-effects', 
                'food-menu', 
                'coupon-code',
                'single-testimonial',
                'data-table',
                'photo-stack',
                'debit-card',
                'icon_card',
                'image_icon_card',
                'copy-right-footer',
                'read-more',
                'google-map',
                'google-event-calender',
                'image-compare',
                'advance-search',
                'scroll-to-top',
                'scroll-navigation',
                'nav-menu',
                'vision-card',
                'flipbook-img',
                'cookie-consent',
                
            ];
        }

        // Include each widget based on the stored settings
        foreach ($widget_files as $widget_key => $file) {
            if (in_array($widget_key, $widgets)) {
                require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/' . $file;
            }
        }
    }
    
    // Premium Promotions

    /**
     * Initialize Category Section
     * @since 1.0.0
     */
    public function trad_init_category() {
        Elementor\Plugin::instance()->elements_manager->add_category(
            'turbo-addons',
            [
                'title' => esc_html__( 'Turbo Addons', 'turbo-addons-elementor' )
            ]
        );

        // Add Premium Widgets category in panel
        \Elementor\Plugin::instance()->elements_manager->add_category(
            'trad-premium-widgets',
            [
                'title' => esc_html__( 'Turbo Premium Widgets', 'turbo-addons-elementor' ),
                'icon' => 'font',
            ]
        );
    }

    public function trad_promote_premium_widgets($config) {

        $config['promotionWidgets'] = [];

        // Get promotion widgets data from the helper function
        $promotion_widgets_data = get_promotion_widgets_data();
        $config['promotionWidgets'] = array_merge($config['promotionWidgets'], $promotion_widgets_data);

        // Additional expert widgets
        $expert_widgets_data = get_expert_widgets_data();
        $config['promotionWidgets'] = array_merge($config['promotionWidgets'], $expert_widgets_data);

        return $config;
    }

    protected function custom_actions() {
        // Promote Premium Widgets
        if ( current_user_can('administrator') ) {
            add_filter('elementor/editor/localize_settings', [$this, 'trad_promote_premium_widgets']);
        }
    }
    
    /**
     * Admin Notice for Missing Elementor
     * @since 1.0.0
     */
    public function trad_admin_notice_missing_main_plugin() {
        if ( isset( $_GET['activate'] ) && isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'turbo_addons_activate_nonce' ) ) {
            return; // Nonce verification failed
        }

        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        printf(
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
            wp_kses_post( sprintf(
                /* translators: 1: Plugin name (Turbo Addons), 2: Dependency name (Elementor) */
                esc_html__( '"%1$s" requires %2$s to be installed and activated. Please install and activate %2$s to use all features of %1$s.', 'turbo-addons-elementor' ),
                '<strong>' . esc_html__( 'Turbo Addons', 'turbo-addons-elementor' ) . '</strong>',
                '<strong>' . esc_html__( 'Elementor', 'turbo-addons-elementor' ) . '</strong>'
            ) )
        );
     }

    /**
     * Admin Notice for Minimum Elementor Version
     * @since 1.0.0
     */
    public function trad_admin_notice_minimum_elementor_version() {
        if ( isset( $_GET['activate'] ) && isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'activate_plugin' ) ) {
            return; // Nonce verification failed
        }

        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        printf(
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
            wp_kses_post( sprintf(
                /* translators: 1: Plugin name (Turbo Addons), 2: Dependency name (Elementor), 3: Minimum required Elementor version */
                esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'turbo-addons-elementor' ),
                '<strong>' . esc_html__( 'Turbo Addons', 'turbo-addons-elementor' ) . '</strong>',
                '<strong>' . esc_html__( 'Elementor', 'turbo-addons-elementor' ) . '</strong>',
                esc_html( self::TRAD_TURBO_ADDONS_MIN_ELEMENTOR_VERSION )
            ) )
        );
    }

    /**
     * Send tracking data on plugin activation
     */
    public function trad_turbo_on_activation() {
        $this->trad_turbo_send_tracking_data_to_server('activated');
    }

    /**
     * Send tracking data on plugin deactivation
     */
    public function trad_turbo_on_deactivation() {
        $this->trad_turbo_send_tracking_data_to_server('deactivated');
    }

    /**
     * Send tracking data on plugin upgrade
     *
     * @param WP_Upgrader $upgrader_object Upgrader object.
     * @param array $options Upgrade options.
     */
    public function trad_turbo_on_upgrade($upgrader_object, $options) {
        if ($options['action'] === 'update' && $options['type'] === 'plugin') {
            // Get the list of plugins being updated
            if (isset($options['plugins']) && in_array(plugin_basename(__FILE__), $options['plugins'])) {
                $this->trad_turbo_send_tracking_data_to_server('updated');
            }
        }
    }

    /**
     * Send tracking data to Turbo Addons Usage Tracker
     *
     * @param string $status Tracking status (e.g., activated, deactivated, updated).
     */
    public function trad_turbo_send_tracking_data_to_server($status) {
        $secret_key = 'u_o_i_3_lZXl_czV'; // Change this to your unique key
        $data = array(
            'domain' => home_url(),
            'email' => get_option('admin_email'),
            'plugin_version' => self::TRAD_TURBO_ADDONS_PLUGIN_VERSION,
            'status' => $status,
        );

        // Send a POST request to the Turbo Addons Usage Tracker
        $response = wp_remote_post('https://turbo-addons.com/wp-json/turbo-addons/v1/track?secret_key=' . $secret_key, array(
            'body' => json_encode($data),
            'headers' => array(
                'Content-Type' => 'application/json',
            ),
        ));
    }

    /**
     * Admin Notice for Minimum PHP Version
     * @since 1.0.0
     */
    public function trad_admin_notice_minimum_php_version() {
        if ( isset( $_GET['activate'] ) && isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'activate_plugin' ) ) {
            return; // Nonce verification failed
        }

        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        printf(
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
            wp_kses_post( sprintf(
                /* translators: 1: Plugin name (Turbo Addons), 2: Software name (PHP), 3: Minimum required PHP version */
                esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'turbo-addons-elementor' ),
                '<strong>' . esc_html__( 'Turbo Addons', 'turbo-addons-elementor' ) . '</strong>',
                '<strong>' . esc_html__( 'PHP', 'turbo-addons-elementor' ) . '</strong>',
                esc_html( self::TRAD_TURBO_ADDONS_MIN_PHP_VERSION )
            ) )
        );

    }
}

/**
 * Initializes the Plugin
 * @since 1.0.0
 */
function trad_turbo_addons() {
    return TRAD_Turbo_Addons::instance();
}

trad_turbo_addons();