<?php
/**
 * Plugin Name: Turbo Addons Elementor
 * Plugin URI: https://turbo-addons.com/turbo-addons
 * Description: Turbo-Addons is towards limitless Elementor Addons with 30+ Elementor Free & Pro Widgets Coming for easy Customization.
 * Version: 1.5.0
 * Author: Turbo Addons
 * Author URI: https://turbo-addons.com/
 * License: GPLv3
 * License URI: https://opensource.org/licenses/GPL-3.0
 * Text Domain: turbo-addons-elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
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
        add_action( 'wp_enqueue_scripts', [ $this, 'trad_enqueue_scripts_styles' ] );
        add_action( 'init', [ $this, 'trad_load_textdomain' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );

        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'trad_enqueue_panel_scripts' ] );
        register_activation_hook( __FILE__, [ $this, 'turbo_addons_elementor_activate' ] );
        // Handle redirect after activation
        add_action( 'admin_init', [ $this, 'handle_activation_redirect' ] );
    }

    /**
     * Define Plugin Constants
     * @since 1.0.0
     */
    private function define_constants() {
        define( 'TRAD_TURBO_ADDONS_PLUGIN_URL', trailingslashit( plugins_url( '/', __FILE__ ) ) );
        define( 'TRAD_TURBO_ADDONS_PLUGIN_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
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


    /**
     * Enqueue Scripts & Styles
     * @since 1.0.0
     */
    public function trad_enqueue_scripts_styles() {   
        // custom all css style//
        wp_enqueue_style( 'turbo-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/style.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/style.css' ), 'all' );

        //section-shape-divider css
        wp_enqueue_style( 'section-divider-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/section-shape-divider.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/section-shape-divider.css' ), 'all' );
      
        // min.js for textanimation widget//
        wp_enqueue_script( 'typed-js', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/typed.min.js', [], '2.0.12', true );
        // Enqueue jquery JS
        wp_enqueue_script( 'animated-text-effect', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/animated_text_effects.js', [ 'jquery', 'typed-js' ], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // countdown-timer css
        wp_enqueue_style( 'countdown-timer-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/countdown-timer.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/countdown-timer.css' ), 'all' );
        // countdown-timer JS
        wp_enqueue_script( 'countdown-timer-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/countdown-timer.js', [], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // social bar css
        wp_enqueue_style( 'social-bar-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/social-bar.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/social-bar.css' ), 'all' );

        // review star css
        wp_enqueue_style( 'review-star-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/review-star.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/review-star.css' ), 'all' );

        // team slider css
        wp_enqueue_style( 'team-slider-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/team-slider.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/team-slider.css' ), 'all' );

        // team slider js 
        wp_enqueue_script( 'team-slider-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/team-slider.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // fancy card css
        wp_enqueue_style( 'fancy-card-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/fancy-card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/fancy-card.css' ), 'all' );

        // fancy alert css
        wp_enqueue_style( 'fancy-alert-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/fancy-alert.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/fancy-alert.css' ), 'all' );

        // fancy alert js 
        wp_enqueue_script( 'fancy-alert-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/fancy-alert.js', [], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // fancy text css
        wp_enqueue_style( 'dual-header-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/dual-header.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/dual-header.css' ), 'all' );

        // info box css
        wp_enqueue_style( 'info-box-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/info-box.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/info-box.css' ), 'all' );

        // progress milestone css
        wp_enqueue_style( 'progress-milestone-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/progress-milestone.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/progress-milestone.css' ), 'all' );

        // progress milestone js
        wp_enqueue_script( 'progress-milestone-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/progress-milestone.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // business hour css
        wp_enqueue_style( 'business-hour-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/business-hour.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/business-hour.css' ), 'all' );


        wp_enqueue_style( 'owl-carousel', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/css/owl.carousel.min.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/vendor/owl/owl.carousel.min.css' ), 'all' );
        wp_enqueue_style( 'owl-carousel-theme', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/css/owl.theme.default.min.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/vendor/owl/owl.theme.default.min.css' ), 'all' );
        wp_enqueue_style( 'custom-carousel-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/carousel.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/carousel.css' ), 'all' );

        // Enqueue jQuery and Owl Carousel script
        wp_enqueue_script('jquery');
        wp_enqueue_script( 'owl-carousel', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/js/owl.carousel.min.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );
                
        // Enqueue custom JS
        wp_enqueue_script( 'custom-carousel-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/carousel.js', [ 'jquery', 'owl-carousel'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );
 
        // call to action css
        wp_enqueue_style( 'call-to-action-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/call-to-action.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/call-to-action.css' ), 'all' );

        // accordion css 
        wp_enqueue_style( 'accordion-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/accordion.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/accordion.css' ), 'all' );
        wp_enqueue_script( 'accordion-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/accordion.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // tooltip css 
        wp_enqueue_style( 'tooltip-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/tooltip.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/tooltip.css' ), 'all' );
        wp_enqueue_style( 'flip-box-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/flip-box.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/flip-box.css' ), 'all' );
        // floating image
        wp_enqueue_style( 'floating-image', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/trad-floating-effect.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/trad-floating-effect.css' ), 'all' );
        
        // review template
        wp_enqueue_style( 'review-template-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/review-template.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/review-template.css' ), 'all' );
        wp_enqueue_script( 'review-template-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/review-template.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

        // testimonial template
        wp_enqueue_style( 'testimonial-template-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/testimonial.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/testimonial.css' ), 'all' );
        wp_enqueue_script( 'testimonial-template-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/testimonial/testimonial.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );
        
        // testimonial template
        wp_enqueue_style( 'three-d-carousel', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/polygon3Dcarousel.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/polygon3Dcarousel.css' ), 'all' );
        

        // timeline story
        wp_enqueue_style( 'timeline-story-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/timeline-story.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/timeline-story.css' ), 'all' );

        // image overlay effects
        wp_enqueue_style( 'image-overlay-effects-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/image-overlay-effects.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/image-overlay-effects.css' ), 'all' );
        
    }
    
    public function trad_enqueue_panel_scripts() {
		wp_enqueue_script(
			'turbo-premium-promotion-script',
			TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/admin/editor.min.js',
			[ 'jquery'],
			TRAD_TURBO_ADDONS_PLUGIN_PATH,
			true
		);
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
        $this->custom_actions();

        if (is_admin()) {
            require_once plugin_dir_path(__FILE__) . 'admin/admin-page.php';
        }
    }

    /**
     * Initialize Widgets
     * @since 1.0.0
     */
    public function trad_init_widgets() {
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/contact-info.php';            // contact info widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/Heading.php';                 // Heading Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/popular-post.php';            // Popular Post Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/preview-card.php';            // Preview card widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/pricing-table.php';           // Pricing Table Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/animated_text_effects.php';   // Animated Text Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/icon-button.php';             // Section shape divider
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/section-shape-divider.php';   // section Shap Divider Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/countdown-timer.php';         // countdown timer Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/social-bar.php';              // social bar Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/review-star.php';             // review star Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/most-top-bar.php';            // section Shap Divider Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/team-slider.php';             // team slider Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/fancy-card.php';              // fancy card Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/fancy-alert.php';             // fancy alert Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/dual-header.php';              // fancy text Widget 
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/info-box.php';                // info box Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/business-hour.php';           // business hour Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/carousel.php';                // carousel Widget 
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/call-to-action.php';          // call to action Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/accordion.php';               // accordion Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/tooltip.php';                 // tooltip Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/floating-effect.php';         // image floating Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/image-overlay-effects.php';   // image overlay effects widget 

        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/flip-box.php';                // flip box Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/progress-milestone.php';      // progress milestone Widget 
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/review-template.php';         // review template Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/testimonial.php';             // testimonial Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/timeline-story.php';          // timeline story Widget
        require_once TRAD_TURBO_ADDONS_PLUGIN_PATH . 'widgets/polygon3Dcarousel.php';       // 3d carousel widget 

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
        $category = 'trad-premium-widgets';

        $promotion_widgets_data = [
            [
                'name' => 'trad-timeline-story',
                'title' => __('Turbo Timeline', 'turbo-addons-elementor'),
                'icon' => 'eicon-post-list',
                'categories' => '["' . $category . '"]',
            ],
            [
                'name' => 'trad-progress-milestone',
                'title' => __('Progress Milestones', 'turbo-addons-elementor'),
                'icon' => 'eicon-skill-bar',
                'categories' => '["' . $category . '"]',
            ],
            [
                'name' => 'trad-review-archive',
                'title' => __('Turbo Review Archive', 'turbo-addons-elementor'),
                'icon' => 'eicon-post-list',
                'categories' => '["' . $category . '"]',
            ],
            // Add additional promotion widgets here
        ];

        $config['promotionWidgets'] = array_merge($config['promotionWidgets'], $promotion_widgets_data);

        // Additional expert widgets
        $expert_widgets_data = [
            [
                'name' => 'trad_3d_carousel',
                'title' => __('3D Carousel', 'turbo-addons-elementor'),
                'icon' => 'eicon-carousel',
                'categories' => '["' . $category . '"]',
            ],
            [
                'name' => 'trad_testimonial_slider',
                'title' => __('Turbo Testimonial Slider', 'turbo-addons-elementor'),
                'icon' => 'eicon-post-slider',
                'categories' => '["' . $category . '"]',
            ],
            [
                'name' => 'trad-flip-box',
                'title' => __('3D Flip Box', 'turbo-addons-elementor'),
                'icon' => 'eicon-flip-box',
                'categories' => '["' . $category . '"]',
            ],
            // Add additional expert widgets here
        ];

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
