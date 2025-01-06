<?php
namespace Turbo_Addons;

if ( !defined( 'ABSPATH' ) ) {
    exit;
}

class Helper {
    public static function get_the_widget_lists() {
        
        // Retrieve the current widget settings
        $widgets = get_option('turbo_addons_widgets', []);

        // Default widget list if not set in options
        if (empty($widgets)) {
            $widgets = [
                'contact-info',
                'Heading',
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
                'event-calender',
                'image-compare',
                'advance-search',
                'scroll-to-top',
                'scroll-navigation',
                'nav-menu',
            ];
        }

        // Define all available widgets
        $all_widgets = [
            'contact-info'             => 'Contact Info',
            'Heading'                  => 'Heading',
            'popular-post'             => 'Popular Posts',
            'preview-card'             => 'Preview Card',
            'pricing-table'            => 'Pricing Table',
            'animated_text_effects'    => 'Text Animation',
            'icon-button'              => 'Icon Button',
            'section-shape-divider'    => 'Shape Divider',
            'countdown-timer'          => 'Count Down',
            'social-bar'               => 'Social Bar',
            'review-star'              => 'Review Star',
            'most-top-bar'             => 'Top Bar',
            'team-slider'              => 'Team Slider',
            'fancy-card'               => 'Fancy Card',
            'fancy-alert'              => 'Fancy Alert',
            'dual-header'              => 'Dual Header',
            'info-box'                 => 'Info Box',
            'business-hour'            => 'Business Hour',
            'carousel'                 => 'Carousel',
            'call-to-action'           => 'Call To Action',
            'accordion'                => 'Accordion',
            'tooltip'                  => 'Turbo Tooltip',
            'floating-effect'          => 'Floating Effect',
            'image-overlay-effects'    => 'Hover Overlay',
            'food-menu'                => 'Food Menu List',
            'coupon-code'              => 'Coupon Code',
            'single-testimonial'       => 'Single Testimonial',
            'data-table'               => 'Data Table',
            'photo-stack'              => 'Photo Stack',
            'debit-card'               => 'Banking Card',
            'icon_card'                => 'Icon Card',
            'image_icon_card'          => 'Image Icon Card',
            'copy-right-footer'        => 'Copy Right',
            'read-more'                => 'Read More',
            'google-map'               => 'Google Map',
            'event-calender'           => 'Event Calender',
            'image-compare'            => 'Image Compare',
            'advance-search'           => 'Advance Search',
            'scroll-to-top'            => 'Scroll To Top',
            'scroll-navigation'        => 'Scroll Navigation',
            'nav-menu'                 => 'Nav Menu',
        ];

        $widget_categories = [
            'Contact' => ['contact-info', 'Heading', 'business-hour'],
            'Post & Content' => ['popular-post', 'preview-card', 'fancy-card', 'single-testimonial'],
            'UI & Effects' => ['animated_text_effects', 'icon-button', 'section-shape-divider', 'tooltip', 'floating-effect', 'image-overlay-effects'],
            'E-commerce & Features' => ['pricing-table', 'food-menu', 'coupon-code', 'call-to-action', 'debit-card'],
            'Layout & Navigation' => ['nav-menu', 'accordion', 'google-map', 'team-slider', 'carousel', 'scroll-to-top', 'scroll-navigation', 'image-compare', 'advance-search'],
            'Footer' => ['copy-right-footer', 'social-bar', 'review-star', 'most-top-bar'],
            'Miscellaneous' => ['data-table', 'photo-stack', 'icon_card', 'image_icon_card', 'image-compare', 'read-more', 'event-calender'],
            'Other' => ['scroll-to-top', 'team-slider', 'fancy-alert', 'dual-header', 'info-box', 'polygon3Dcarousel', 'event-calender', 'read-more'],  // Added two more
        ];

        // Return widgets data
        return [
            'widgets' => $widgets,
            'all_widgets' => $all_widgets,
            'widget_categories' => $widget_categories
        ];
    }
}
