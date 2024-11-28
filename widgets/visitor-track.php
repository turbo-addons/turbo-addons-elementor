<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Visitor_Track extends Widget_Base {
    public function get_name() {
        return 'trad-visitor-track';
    }

    public function get_title() {
        return esc_html__('Visitor Counter', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-counter'; // Choose an appropriate icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Change to your desired category
    }

    protected function _register_controls() {
        // Add control for the number of days
        $this->start_controls_section(
            'background_style_section',
            [
                'label' => esc_html__('Visitor Track Background', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
            // Background control (uses Group_Control_Background)
            $this->add_group_control(
                \Elementor\Group_Control_Background::get_type(),
                [
                    'name' => 'trad_visitor_track_background', // Unique name for this control
                    'label' => __('Background', 'turbo-addons-elementor'),
                    'types' => ['classic', 'gradient'], // Allow classic color and gradient
                    'selector' => '{{WRAPPER}} .trad-visitor-count-widget', // Apply to the correct element
                ]
            );
        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Visitor Track', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

    // Width
    $this->add_responsive_control(
        'trad_visitor_track_widget_width',
        [
            'label' => __('Width', 'turbo-addons-elementor'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 100,
                    'max' => 1200,
                ],
                '%' => [
                    'min' => 10,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .trad-visitor-count-widget' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    // Height
    $this->add_responsive_control(
        'trad_visitor_track_widget_height',
        [
            'label' => __('Height', 'turbo-addons-elementor'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 100,
                    'max' => 600,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .trad-visitor-count-widget' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    // Padding
    $this->add_responsive_control(
        'trad_visitor_track_widget_padding',
        [
            'label' => __('Padding', 'turbo-addons-elementor'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors' => [
                '{{WRAPPER}} .trad-visitor-count-widget' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    // Margin
    $this->add_responsive_control(
        'trad_visitor_track_widget_margin',
        [
            'label' => __('Margin', 'turbo-addons-elementor'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors' => [
                '{{WRAPPER}} .trad-visitor-count-widget' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    // Border (using Group_Control_Border)
    $this->add_group_control(
        \Elementor\Group_Control_Border::get_type(),
        [
            'name' => 'trad_visitor_track_widget_border',
            'label' => __('Border', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-visitor-count-widget',
        ]
    );

    // Border Radius
    $this->add_control(
        'trad_visitor_track_widget_border_radius',
        [
            'label' => __('Border Radius', 'turbo-addons-elementor'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 50,
                ],
                '%' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .trad-visitor-count-widget' => 'border-radius: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    // Box Shadow (using Group_Control_Box_Shadow)
    $this->add_group_control(
        \Elementor\Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'trad_visitor_track_widget_box_shadow',
            'label' => __('Box Shadow', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-visitor-count-widget',
        ]
    );

        // Switcher for Total Website Visitor Visibility
        $this->add_control(
            'show_total_website_visitor',
            [
                'label' => __('Show Total Website Visitors', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'turbo-addons-elementor'),
                'label_off' => __('No', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
    
        // Switcher for Page Visitor Visibility
        $this->add_control(
            'show_total_page_visitor',
            [
                'label' => __('Show Page Visitors', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'turbo-addons-elementor'),
                'label_off' => __('No', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'trad_total_website_style_section',
            [
                'label' => esc_html__('Total Website Visitor', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Color Control for Total Website Visitor Text
        $this->add_control(
            'trad_total_website_visitor_color',
            [
                'label' => __('Total Website Visitor Color', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000', // Default color
                'selectors' => [
                    '{{WRAPPER}} .trad-total-website-visitor' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Group Control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'trad_total_website_visitor_typography',
                'selector' => '{{WRAPPER}} .trad-total-website-visitor', // Targeting the class
            ]
        );

        // Text Align Control for Total Website Visitor Text
        $this->add_control(
            'trad_total_website_visitor_text_align',
            [
                'label' => __('Text Alignment', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center', // Default alignment
                'selectors' => [
                    '{{WRAPPER}} .trad-total-website-visitor' => 'text-align: {{VALUE}};',
                ],
            ]
        );


        // Margin Control for Total Website Visitor Text
        $this->add_control(
            'trad_total_website_visitor_margin',
            [
                'label' => __('Total Website Visitor Margin', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '10',
                    'right' => '10',
                    'bottom' => '10',
                    'left' => '10',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-total-website-visitor' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding Control for Total Website Visitor Text
        $this->add_control(
            'trad_total_website_visitor_padding',
            [
                'label' => __('Total Website Visitor Padding', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '10',
                    'right' => '10',
                    'bottom' => '10',
                    'left' => '10',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-total-website-visitor' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();

        $this->start_controls_section(
            'total_page_style_section',
            [
                'label' => esc_html__('Total Page Visitor', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        // Color Control for Total Page Visitor Text
        $this->add_control(
            'trad_total_page_visitor_color',
            [
                'label' => __('Total Page Visitor Color', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000', // Default color
                'selectors' => [
                    '{{WRAPPER}} .trad-total-page-visitor' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Group Control for Total Page Visitor Text
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'trad_total_page_visitor_typography',
                'selector' => '{{WRAPPER}} .trad-total-page-visitor', // Targeting the class
            ]
        );

        // Text Align Control for Total Page Visitor Text
        $this->add_control(
            'trad_total_page_visitor_text_align',
            [
                'label' => __('Text Alignment', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'turbo-addons-elementor'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center', // Default alignment
                'selectors' => [
                    '{{WRAPPER}} .trad-total-page-visitor' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        // Margin Control for Total Page Visitor Text
        $this->add_control(
            'trad_total_page_visitor_margin',
            [
                'label' => __('Total Page Visitor Margin', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '10',
                    'right' => '10',
                    'bottom' => '10',
                    'left' => '10',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-total-page-visitor' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding Control for Total Page Visitor Text
        $this->add_control(
            'trad_total_page_visitor_padding',
            [
                'label' => __('Total Page Visitor Padding', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '10',
                    'right' => '10',
                    'bottom' => '10',
                    'left' => '10',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-total-page-visitor' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        // Get the post ID
        $post_id = get_the_ID();
        
        // Get the visitor count for the specific post/page
        $each_page_visitor_count = get_post_meta($post_id, 'trad_visitor_count', true);
    
        if (!$each_page_visitor_count) {
            $each_page_visitor_count = 0;
        }
    
        // Get the total website visitor count from WordPress options
        $total_website_visitor_count = get_option('trad_total_website_visitors', 0);

        // Get the settings for showing or hiding elements
        $show_total_website_visitor = $settings['show_total_website_visitor'];
        $show_total_page_visitor = $settings['show_total_page_visitor'];

    
        ?>
         <!-- Display the visitor counts -->
        <div class="trad-visitor-count-widget">
            <?php 
                if($show_total_website_visitor == 'yes') {

            ?>
            <h3 class="trad-total-website-visitor">
                <?php esc_html_e( 'Total Website Visitors: ', 'turbo-addons-elementor' ); ?> 
                <?php echo esc_html( intval( $total_website_visitor_count ) ); ?>
            </h3>
            <?php
            }

            ?>

            <?php 
                if($show_total_page_visitor == 'yes') {

            ?>

            <h3 class="trad-total-page-visitor">
                <?php esc_html_e( 'Page Visitors: ', 'turbo-addons-elementor' ); ?> 
                <?php echo esc_html( intval( $each_page_visitor_count ) ); ?>
            </h3>

            <?php
            }

            ?>
        </div>
        <?php
    }   
    
}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Visitor_Track() );