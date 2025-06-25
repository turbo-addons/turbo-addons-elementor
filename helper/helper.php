<?php
function get_promotion_widgets_data() {
    $category = 'trad-premium-widgets';
    return [
        [
            'name' => 'trad-timeline-story',
            'title' => __('Timeline', 'turbo-addons-elementor'),
            'icon' => 'eicon-post-list trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'trad-progress-milestone',
            'title' => __('Progress Milestones', 'turbo-addons-elementor'),
            'icon' => 'eicon-skill-bar trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'trad-review-archive',
            'title' => __('Review Archive', 'turbo-addons-elementor'),
            'icon' => 'eicon-post-list trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'visitor-count',
            'title' => __('Live Visitor Counter', 'turbo-addons-elementor'),
            'icon' => 'eicon-person trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'word-count',
            'title' => __('Word Count', 'turbo-addons-elementor'),
            'icon' => 'eicon-number-field trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        // Add additional promotion widgets here
    ];
}

function get_expert_widgets_data() {
    $category = 'trad-premium-widgets';
    return [
        [
            'name' => 'trad_3d_carousel',
            'title' => __('3D Carousel', 'turbo-addons-elementor'),
            'icon' => 'eicon-carousel trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'trad_testimonial_slider',
            'title' => __('Testimonial Slider', 'turbo-addons-elementor'),
            'icon' => 'eicon-post-slider trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'trad-flip-box',
            'title' => __('3D Flip Box', 'turbo-addons-elementor'),
            'icon' => 'eicon-flip-box trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'turbo-date-time',
            'title' => __('Local Date', 'turbo-addons-elementor'),
            'icon' => 'eicon-calendar trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'turbo-post-date',
            'title' => __('Post Date', 'turbo-addons-elementor'),
            'icon' => 'eicon-date trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'category-post-count',
            'title' => __('Post Count', 'turbo-addons-elementor'),
            'icon' => 'eicon-my-account trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'list-icon',
            'title' => __('List Icon', 'turbo-addons-elementor'),
            'icon' => 'eicon-checkbox trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'advance-featured-card',
            'title' => __('Advance Fatured Card', 'turbo-addons-elementor'),
            'icon' => 'eicon-background trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'post-list',
            'title' => __('Post List', 'turbo-addons-elementor'),
            'icon' => 'eicon-posts-masonry trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'category-filter-tab',
            'title' => __('Advance Post Filter', 'turbo-addons-elementor'),
            'icon' => 'eicon-filter trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'image-auto-scrolling',
            'title' => __('Image Auto Scroll', 'turbo-addons-elementor'),
            'icon' => 'eicon-slideshow trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'pricing-table-pro',
            'title' => __('Pricing Table Pro', 'turbo-addons-elementor'),
            'icon' => 'eicon-price-table trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        // 1.6.5
        [
            'name' => 'hero-slider',
            'title' => __('Hero Slider', 'turbo-addons-elementor'),
            'icon' => 'eicon-slider-device trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'tour-guide',
            'title' => __('Tour Guid', 'turbo-addons-elementor'),
            'icon' => 'eicon-notes trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'flip-book',
            'title' => __('Flip Book', 'turbo-addons-elementor'),
            'icon' => 'eicon-library-open trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'text-gradient',
            'title' => __('Text Gradient', 'turbo-addons-elementor'),
            'icon' => 'eicon-notes trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-card',
            'title' => __('Woo Products Card', 'turbo-addons-elementor'),
            'icon' => 'eicon-single-product trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-pagination',
            'title' => __('WOO Product Pagination', 'turbo-addons-elementor'),
            'icon' => 'eicon-number-field trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-category',
            'title' => __('WOO Category', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-categories trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-mini-cart',
            'title' => __('WOO Mini Cart', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-categories trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-breadcrumb',
            'title' => __('WOO Product Breadcrumb', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-breadcrumbs trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-button',
            'title' => __('WOO BuyNow Button', 'turbo-addons-elementor'),
            'icon' => 'eicon-button trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-cart',
            'title' => __('WOO Product Add to Cart', 'turbo-addons-elementor'),
            'icon' => 'eicon-woo-cart trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-description',
            'title' => __('WOO Product Description', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-description trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-image',
            'title' => __('WOO Product Image', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-images trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-meta',
            'title' => __('WOO Product Meta', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-meta trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-navigation',
            'title' => __('WOO Product Navigation', 'turbo-addons-elementor'),
            'icon' => 'eicon-post-navigation trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-price',
            'title' => __('WOO Product Price', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-price trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-rating',
            'title' => __('WOO Product Rating', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-rating trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-related',
            'title' => __('WOO Product Related', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-related trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-short-description',
            'title' => __('WOO Product Short Description', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-description trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-stock',
            'title' => __('WOO Product Stock', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-stock trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-tab',
            'title' => __('WOO Product Tabs', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-tabs trad-icon',
            'categories' => '["' . $category . '"]',
        ],
        [
            'name' => 'woo-product-title',
            'title' => __('WOO Product Title', 'turbo-addons-elementor'),
            'icon' => 'eicon-product-title trad-icon',
            'categories' => '["' . $category . '"]',
        ],
       
        // Add additional expert widgets here
    ];
}

function get_widget_lists() {
    return [
        'advanced-heading'            => 'advanced-heading.php' ,             // advance heading
        'contact-info'                => 'contact-info.php',                  // contact info widget
        'popular-post'                => 'popular-post.php',                  // Popular Post Widget
        'preview-card'                => 'preview-card.php',                  // Preview card widget
        'pricing-table'               => 'pricing-table.php',                 // Pricing Table Widget
        'text-animation'              => 'text-animation.php',                // Animated Text Widget
        'icon-button'                 => 'icon-button.php',                   // icon button
        'shape-divider'               => 'shape-divider.php',                 // Section Shape Divider Widget
        'countdown-timer'             => 'countdown-timer.php',               // Countdown timer Widget
        'social-bar'                  => 'social-bar.php',                    // Social bar Widget
        'review-star'                 => 'review-star.php',                   // Review star Widget
        'most-top-bar'                => 'most-top-bar.php',                  // Most top bar Widget
        'team-slider'                 => 'team-slider.php',                   // Team slider Widget
        'fancy-card'                  => 'fancy-card.php',                    // Fancy card Widget
        'fancy-alert'                 => 'fancy-alert.php',                   // Fancy alert Widget
        'dual-header'                 => 'dual-header.php',                   // Dual header Widget 
        'info-box'                    => 'info-box.php',                      // Info box Widget
        'business-hour'               => 'business-hour.php',                 // Business hour Widget
        'carousel'                    => 'carousel.php',                      // Carousel Widget 
        'call-to-action'              => 'call-to-action.php',                // Call to action Widget
        'accordion'                   => 'accordion.php',                     // Accordion Widget
        'tooltip'                     => 'tooltip.php',                       // Tooltip Widget
        'floating-effect'             => 'floating-effect.php',               // Image floating Widget 
        'image-overlay-effects'       => 'image-overlay-effects.php',         // Image overlay effects widget
        'food-menu'                   => 'food-menu.php',                     // Food Menu widget
        'coupon-code'                 => 'coupon-code.php',                   // Coupon Code widget 
        'single-testimonial'          => 'single-testimonial.php',            // Single testimonial widget
        'data-table'                  => 'data-table.php',                    // Data Table Widget
        'photo-stack'                 => 'photo-stack.php',                   // Photo Stack Widget
        'debit-card'                  => 'debit-card.php',                    // Debit Card Widget
        'icon_card'                   => 'Icon_Card.php',                     // icon card Widget
        'image_icon_card'             => 'image_icon_card.php',               // icon card widget
        'copy-right-footer'           => 'copy-right-footer.php',             // Copy Right Footer Widget
        'read-more'                   => 'read-more.php',                     // Read More Widget
        'google-map'                  => 'google-map.php',                    // Google Map
        'event-calender'              => 'event-calender.php',                // Event Calender
        'image-compare'               => 'image-compare.php',                 // Image Compare
        'advance-search'              => 'advance-search.php',                // Advance Search
        'scroll-to-top'               => 'scroll-to-top.php',                 // Scroll To Top
        'scroll-navigation'           => 'scroll-navigation.php',             // Scroll Navigation
        'vision-card'                 => 'vision-card.php',                   // vision card
        'flipbook-img'                => 'flipbook-img.php',                  // flip box
        'cookie-consent'              => 'cookie-consent.php',                // cookie consent
        'navigation-menu'             => 'navigation-menu.php',               // Navigation Menu
        'contact-form-7'              => 'contact-form-7.php',                // Conatct Form 7
        'logo-carousel'               => 'logo-carousel.php',                 // Logo Carousel
        'counter'                     => 'counter.php',                       // Counter
        'news-ticker'                 => 'news-ticker.php'                    // News Ticker
    ];
}

function trad_enqueue_scripts_styles() {   
    // custom all css style//
    wp_enqueue_style( 'turbo-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/style.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/style.css' ), 'all' );

    // preview card style//
    wp_enqueue_style( 'preview-card-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/preview-card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/preview-card.css' ), 'all' );

    //section-shape-divider css
    wp_enqueue_style( 'section-contact-info-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/contact-info.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/contact-info.css' ), 'all' );

    //section-shape-divider css
    wp_enqueue_style( 'section-divider-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/section-shape-divider.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/section-shape-divider.css' ), 'all' );
  
    // min.js for textanimation widget//
    wp_enqueue_script( 'typed-js', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/typed.min.js', [], '2.0.12', true );
    // Enqueue jquery JS
    wp_enqueue_script( 'animated-text-effect', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/text-animation.js', [ 'jquery', 'typed-js' ], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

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

    // business hour css
    wp_enqueue_style( 'business-hour-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/business-hour.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/business-hour.css' ), 'all' );

    //Enqueue Owl Carousel CSS
    wp_enqueue_style( 'trad-owl-carousel-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/css/owl.carousel.min.css', [], '2.3.4', 'all' );
    wp_enqueue_script( 'trad-owl-carousel-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/js/owl.carousel.min.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );
    wp_enqueue_style( 'owl-carousel-theme', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/owl/css/owl.theme.default.min.css', [''], '2.3.4', 'all' );
            
    // Enqueue custom css & js
    wp_enqueue_style( 'trad-carousel-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/carousel.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/carousel.css' ), 'all' );
    wp_enqueue_script( 'trad-carousel-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/carousel.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

    // call to action css
    wp_enqueue_style( 'call-to-action-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/call-to-action.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/call-to-action.css' ), 'all' );

    // accordion css 
    wp_enqueue_style( 'accordion-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/accordion.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/accordion.css' ), 'all' );
    wp_enqueue_script( 'accordion-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/accordion.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

    // tooltip css 
    wp_enqueue_style( 'tooltip-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/tooltip.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/tooltip.css' ), 'all' );
    // floating image
    wp_enqueue_style( 'floating-image', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/trad-floating-effect.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/trad-floating-effect.css' ), 'all' );
    
    // image overlay effects
    wp_enqueue_style( 'image-overlay-effects-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/image-overlay-effects.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/image-overlay-effects.css' ), 'all' );
    // food menu
    wp_enqueue_style( 'food-menu-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/food-menu.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/food-menu.css' ), 'all' );
    wp_enqueue_style( 'coupon-code-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/coupon-code.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/coupon-code.css' ), 'all' );

    wp_enqueue_script( 'trad-coupon-code-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/coupon-code.js', [ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

    //single testimonial css
    wp_enqueue_style( 'single-testimonial-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/single-testimonial.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/single-testimonial.css' ), 'all' );

    // Data Table
    wp_enqueue_style( 'data-table-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/data-table.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/data-table.css' ), 'all' );

    // Photo Stack
    wp_enqueue_style( 'photo-stack-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/photo-stack.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/photo-stack.css' ), 'all' );
    // Debit Card
    wp_enqueue_style( 'debit-card-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/debit-card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/debit-card.css' ), 'all' );
    
    //icon card
    wp_enqueue_style( 'Icon_Card-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/Icon_Card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/Icon_Card.css' ), 'all' );
    
    //image-icon-card
    wp_enqueue_style( 'image_icon_card_style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/image_icon_card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/image_icon_card.css' ), 'all' );

    // Read More
    wp_enqueue_style( 'trad-read-more_style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/read-more.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/read-more.css' ), 'all' );
    wp_enqueue_script( 'trad-read-more-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/readMore.js',[ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );
    
    // Google Map
    wp_enqueue_style( 'trad-google-map_style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/google-map.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/google-map.css' ), 'all' );

    // Google Event Calender
    wp_enqueue_style( 'trad-event-calender_style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/event-calender.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/event-calender.css' ), 'all' );
    // wp_enqueue_script( 'trad-event-calender-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/event-calender.js',[ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_PATH, true );

    //Event Calendar
    wp_enqueue_script('trad-moment-script',TRAD_TURBO_ADDONS_PLUGIN_URL. 'assets/css/vendor/calendar/moment.min.js', [], '2.29.1', true);
    wp_enqueue_script('trad-fullcalendar-script', TRAD_TURBO_ADDONS_PLUGIN_URL. 'assets/css/vendor/calendar/fullcalendar.min.js', ['jquery', 'moment'], '3.10.2', true);
    wp_enqueue_style('trad-fullcalendar-style',TRAD_TURBO_ADDONS_PLUGIN_URL. 'assets/css/vendor/calendar/fullcalendar.min.css', [], '3.10.2');

    //Image Compare
    wp_enqueue_script( 'trad-image-compare-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/image-compare.js',[ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );
    wp_enqueue_script( 'event-move', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/image-compare/js/jquery.event.move.js', ['jquery'], '1.2.0', true );
    wp_enqueue_script( 'twentytwenty', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/image-compare/js/jquery.twentytwenty.js', ['jquery', 'event-move'], '1.2.0', true );

    wp_enqueue_style( 'twentytwenty', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/image-compare/css/twentytwenty.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/vendor/image-compare/css/twentytwenty.css' ), 'all' );
    wp_enqueue_style( 'trad-image-compare-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/image-compare.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/image-compare.css' ), 'all' );

    // Advance Search
    wp_enqueue_style( 'trad-advance-search-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/advance-search.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/advance-search.css' ), 'all' );
    wp_enqueue_script( 'trad-advance-search-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/advance-search.js',[ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    // Scroll To Top
    wp_enqueue_style( 'trad-scroll-to-top-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/back-to-top.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/back-to-top.css' ), 'all' );

    // Scroll Navigation
    wp_enqueue_style( 'trad-scroll-navigation-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/scroll-navigation.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/scroll-navigation.css' ), 'all' );

    // vision card
    wp_enqueue_style( 'trad-vision-card-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/vision-card.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/vision-card.css' ), 'all' );
    
    //flip book
    wp_enqueue_style( 'trad-flip-book-img-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/flipbook-img.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/flipbook-img.css' ), 'all' );

    wp_enqueue_script( 'trad-flip-book-img-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/flipbook-img.js',[], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );
    //cookieconsent
    wp_enqueue_style( 'trad-cookie-consent-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/cookie-consent.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/cookie-consent.css' ), 'all' );
    wp_enqueue_script( 'trad-cookieconsent-js', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/vendor/cookieconsent/cookieconsent.min.js',[], '3.1.1', true );
    wp_enqueue_script( 'trad-cookie-consent-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/cookie-consent.js',['jquery', 'trad-cookieconsent-js'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    //navigation menu
    wp_enqueue_style( 'trad-navigation-menu-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/navigation-menu.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/navigation-menu.css' ), 'all' );
    wp_enqueue_script( 'trad-navigation-menu-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/navigation-menu.js',[ 'jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    //Contact Form 7
    wp_enqueue_style( 'trad-contact-form-7-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/trad-contact-form-7.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/trad-contact-form-7.css' ), 'all' );

    //pricing table
    wp_enqueue_style( 'pricing-table', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/pricing-table.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/pricing-table.css' ), 'all' );
    
    //logo carousel
    wp_enqueue_style( 'logo-carousel-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/logo-carousel.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/logo-carousel.css' ), 'all' );
    wp_enqueue_script( 'logo-carousel-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/logo-carousel.js',[], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    //Counter
    wp_enqueue_style( 'trad-counter-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/custom-css/counter.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/custom-css/counter.css' ), 'all' );
    wp_enqueue_script( 'trad-counter-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/counter.js',['jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    //News Ticker
    // Load ticker styles
    wp_enqueue_style('trad-ent-style', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/css/ent-style.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/vendor/ticker/css/ent-style.css' ), 'all' );

    wp_enqueue_style( 'trad-ent-admin', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/css/ent-admin.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/vendor/ticker/css/ent-admin.css' ), 'all' );

    wp_enqueue_style( 'trad-ent-style-main', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/css/style.css', [], filemtime( TRAD_TURBO_ADDONS_PLUGIN_PATH . 'assets/css/vendor/ticker/css/style.css' ), 'all' );


    // Prevent WebFont dependency error
    wp_enqueue_script( 'trad-ticker-webfont', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/js/webfont.js', [], TRAD_TURBO_ADDONS_PLUGIN_VERSION, false );

    // Load ticker JS
    wp_enqueue_script( 'trad-ent-script', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/js/ent-script.min.js', ['jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );
    wp_enqueue_script( 'trad-ent-admin-js', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/css/vendor/ticker/js/ent-admin.js', ['jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

    // Your custom ticker init
    wp_enqueue_script( 'trad-news-ticker-init', TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/js/news-ticker.js', ['jquery'], TRAD_TURBO_ADDONS_PLUGIN_VERSION, true );

}


  //----------------------------------------------------------- placeholder image functions--------------------------///
 
  function trad_get_placeholder_image() {
    $placeHolderImg = TRAD_TURBO_ADDONS_PLUGIN_URL . 'assets/images/tard-default-image.png';
    // return '<img decoding="async" src="' . esc_url($placeHolderImg) . '" alt="Placeholder Image">';
    return $placeHolderImg;
}