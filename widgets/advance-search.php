<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Utils;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Advance_Search extends Widget_Base {

    public function get_name() {
        return 'trad-advance-search';
    }

    public function get_title() {
        return esc_html__('Advanced Search', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-site-search trad-icon'; // Choose an appropriate icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Change to your desired category
    }

    protected function register_controls() {
        // Add controls for customization (if needed).
        $this->start_controls_section(
            'trad_advance_search_content_section',
            [
                'label' => __( 'Advance Search Content', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'trad_advance_search_placeholder_text',
            [
                'label' => __( 'Placeholder', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Search...', 'turbo-addons-elementor' ),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'trad_advance_search_style_section',
            [
                'label' => esc_html__('Advance Search Style', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // ----------------- Width--------------
        $this->add_responsive_control(
            'trad_advance_search_widget_width',
            [
                'label' => esc_html__( 'Width', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-widget' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        ); 
        // -------------- Padding
        $this->add_responsive_control(
            'trad_advance_search_widget_padding',
            [
                'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-widget' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // -------------- Margin
        $this->add_responsive_control(
            'trad_advance_search_widget_margin',
            [
                'label' => esc_html__( 'Margin', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-widget' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // -------------- Border
        $this->add_group_control(
        Group_Control_Border::get_type(),
            [
                'name'      => 'trad_advance_search_widget_border',
                'label'     => esc_html__( 'Border', 'turbo-addons-elementor' ),
                'selector'  => '{{WRAPPER}} .trad-advance-search-widget',
            ]
        );
        // -------------- Border Radius
        $this->add_responsive_control(
            'trad_advance_search_widget_radius',
            [
                'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-widget' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );
        // --------------Box Shadow
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'trad_advance_search_widget_shadow',
                'label' => esc_html__( 'Box Shadow', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-advance-search-widget',
            ]
        ); 
        // -------------Map Background
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'trad_advance_search_widget_background',
                'label' => esc_html__( 'Background', 'turbo-addons-elementor' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-advance-search-widget',
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'trad_advance_search_input_style_section',
            [
                'label' => esc_html__('Advance Search Input Style', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Input Background Color
        $this->add_control(
            'trad_advance_search_bar_box_background',
            [
                'label' => __( 'Input Background Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff', // Default background color (white)
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        // Input Text Color
        $this->add_control(
            'trad_advance_search_bar_box_text_color',
            [
                'label' => __( 'Input Text Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#000000', // Default text color (black)
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'color: {{VALUE}} !important;',
                ],
            ]
        );


        // -------------- Border
        // Border control
        // Border Style
        $this->add_control(
            'trad_advance_search_bar_box_border_style',
            [
                'label' => __( 'Border Style', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'solid' => __( 'Solid', 'turbo-addons-elementor' ),
                    'dashed' => __( 'Dashed', 'turbo-addons-elementor' ),
                    'dotted' => __( 'Dotted', 'turbo-addons-elementor' ),
                    'double' => __( 'Double', 'turbo-addons-elementor' ),
                    'none' => __( 'None', 'turbo-addons-elementor' ),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'border-style: {{VALUE}} !important;',
                ],
            ]
        );

        // Border Width
        $this->add_responsive_control(
            'trad_advance_search_bar_box_border_width',
            [
                'label' => __( 'Border Width', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => 2,     // Default top border width
                    'right' => 2,   // Default right border width
                    'bottom' => 2,  // Default bottom border width
                    'left' => 2,    // Default left border width
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        // Border Color
        $this->add_control(
            'trad_advance_search_bar_box_border_color',
            [
                'label' => __( 'Border Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );

        // Border radius control
        $this->add_responsive_control(
            'trad_advance_search_bar_box_radius',
            [
                'label' => __( 'Border Radius', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );   

        $this->end_controls_section();

        $this->start_controls_section(
            'trad_advance_search_style_focus_section',
            [
                'label' => __( 'Advance Search Focus Style', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'trad_advance_search_bar_box_focus_background_color',
            [
                'label' => __( 'Focus Background Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#f0f0f0', // Default focus background color
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );
        
        $this->add_control(
            'trad_advance_search_bar_box_focus_text_color',
            [
                'label' => __( 'Focus Text Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333', // Default focus text color
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'color: {{VALUE}} !important;',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'trad_advance_search_bar_box_focus_border_width',
            [
                'label' => __( 'Focus Border Width', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => 2,
                    'right' => 2,
                    'bottom' => 2,
                    'left' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );
        
        $this->add_control(
            'trad_advance_search_bar_box_focus_border_color',
            [
                'label' => __( 'Focus Border Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#0073e6', // Default focus border color
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'border-color: {{VALUE}} !important;',
                ],
            ]
        );
        
        $this->add_control(
            'trad_advance_search_bar_box_focus_border_style',
            [
                'label' => __( 'Focus Border Style', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'solid' => __( 'Solid', 'turbo-addons-elementor' ),
                    'dashed' => __( 'Dashed', 'turbo-addons-elementor' ),
                    'dotted' => __( 'Dotted', 'turbo-addons-elementor' ),
                    'double' => __( 'Double', 'turbo-addons-elementor' ),
                    'none' => __( 'None', 'turbo-addons-elementor' ),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'border-style: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'trad_advance_search_bar_box_focus_outline_style',
            [
                'label' => __( 'Focus Outline Style', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => __( 'None', 'turbo-addons-elementor' ),
                    'solid' => __( 'Solid', 'turbo-addons-elementor' ),
                    'dashed' => __( 'Dashed', 'turbo-addons-elementor' ),
                    'dotted' => __( 'Dotted', 'turbo-addons-elementor' ),
                    'double' => __( 'Double', 'turbo-addons-elementor' ),
                ],
                'default' => 'none', // Default outline style
                'selectors' => [
                    '{{WRAPPER}} .trad-advance-search-bar-box:focus' => 'outline-style: {{VALUE}};',
                ],
            ]
        );
        
        $this->end_controls_section();

    }

        // The main render method for your widget
        protected function render() {
            $settings = $this->get_settings_for_display();
            ?>
            <div class="trad-advance-search-widget">
                <input type="text" class="trad-advance-search-bar-box" id="trad-advance-search-bar" placeholder="<?php echo esc_attr( $settings['trad_advance_search_placeholder_text'] ); ?>" />
                <div id="trad-advance-search-results" class="trad-advance-search-results-container"></div>
            </div>
            <?php
        }

        protected function _content_template() {
            ?>
            <div class="trad-advance-search-widget">
                <input type="text" class="trad-advance-search-bar-box" id="trad-advance-search-bar" placeholder="{{{ settings.trad_advance_search_placeholder_text }}}" />
                <div id="trad-advance-search-results" class="trad-advance-search-results-container"></div>
            </div>
            <?php
        }
}

// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Advance_Search() );