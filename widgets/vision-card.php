<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class TRAD_Vision_Card extends Widget_Base {

    public function get_name() {
        return 'vision-card';
    }

    public function get_title() {
        return esc_html__('Vision Card', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-image-box trad-icon';
    }

    public function get_categories() {
        return ['turbo-addons'];
    }

    protected function _register_controls() {
        // Image Section
        $this->start_controls_section(
            'image_section',
            [
                'label' => esc_html__('Image', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'card_image',
            [
                'label' => esc_html__('Image', 'turbo-addons-elementor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => trad_get_placeholder_image(),
                ],
            ]
        );

        $this->end_controls_section();

        // ==================Content Section text=================================
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'card_text',
            [
                'label' => esc_html__('Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__('We take responsibility for our actions and their impact. We are committed to delivering on our promises and exceeding expectations.', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Enter your text here', 'turbo-addons-elementor'),
            ]
        );

        $this->end_controls_section();

        // Label Section
        $this->start_controls_section(
            'label_section',
            [
                'label' => esc_html__('Label', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'label_text',
            [
                'label' => esc_html__('Label Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Customer-Centric', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Enter your label here', 'turbo-addons-elementor'),
            ]
        );

        $this->end_controls_section();

        // =======================Style Section==================================
        //=======================================================================
     
        //---------------card wraper------------//
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Card Style', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'vision_card_image_text_direction',
            [
                'label' => esc_html__('Content Direction', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'row' => esc_html__('Row', 'turbo-addons-elementor'),
                    'row-reverse' => esc_html__('Row Reverse', 'turbo-addons-elementor'),
                    'column' => esc_html__('Column', 'turbo-addons-elementor'),
                    'column-reverse' => esc_html__('Column Reverse', 'turbo-addons-elementor'),
                ],
                'default' => 'row',
                'selectors' => [
                    '{{WRAPPER}} .trad-vision-card-container' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'card_background',
                'label' => esc_html__('Card Background', 'turbo-addons-elementor'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .trad-vision-card-container',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'label' => esc_html__('Border', 'turbo-addons-elementor'),
                'selector' => '{{WRAPPER}} .trad-vision-card-container',
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .trad-vision-card-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // ----------------------------image style----------------------

        $this->start_controls_section(
            'vision_card_image_style_section',
            [
                'label' => esc_html__('Image', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'vision_card_img_size',
            [
                'label' => esc_html__( 'Image Size', 'turbo-addons-elementor' ),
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
                    'unit' => 'px',
                    'size' => 350,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-vision-card-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'vision_card_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .trad-vision-card-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();


        // ----------------------descrition text style------------------------
        $this->start_controls_section(
            'text_style_section',
            [
                'label' => esc_html__('Description', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'vision_card_text_background',
                'label' => esc_html__('Card Background', 'turbo-addons-elementor'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .vision-card-content',
                'fields_options' => [
                    'background' => [
                        'default' => 'classic', // Default to classic background type
                    ],
                    'color' => [
                        'default' => '#ddd', // Default background color
                    ],
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => esc_html__('Text Typography', 'turbo-addons-elementor'),
                'selector' => '{{WRAPPER}} .vision-card-content',
            ]
        );

        $this->add_responsive_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vision-card-content' => 'color: {{VALUE}};',
                ],
            ]
        );

          // Padding Control
          $this->add_responsive_control(
            'description_padding',
            [
                'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default' => [
                'top' => '40',
                'right' => '50',
                'bottom' => '30',
                'left' => '40',
                'unit' => 'px', // Default unit for all sides
                'isLinked' => true, // Whether all sides are linked by default
                     ],
                'selectors' => [
                    '{{WRAPPER}} .vision-card-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'vision_card_alignment',
            [
                'label' => __('Text Alignment', 'turbo-addons-elementor'),
                'type' => Controls_Manager::CHOOSE,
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
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .vision-card-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'vision_card_box_shadow',
            'label' => esc_html__('Box Shadow', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .vision-card-content',
        ]);

        $this->end_controls_section();

        //-------------------------------label style-----------------------------
        $this->start_controls_section(
            'vision_label_section',
            [
                'label' => esc_html__('Label', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'vision_label_background',
            [
                'label' => esc_html__('Background Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#e74c3c',
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'vision_label_text_color',
            [
                'label' => esc_html__('Text Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => esc_html__('Label Typography', 'turbo-addons-elementor'),
                'selector' => '{{WRAPPER}} .trad_vision-card-label',
            ]
        );
         // Padding Control
         $this->add_responsive_control(
            'vision_card_padding',
            [
                'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default' => [
                'top' => '6',
                'right' => '12',
                'bottom' => '6',
                'left' => '12',
                'unit' => 'px', // Default unit for all sides
                'isLinked' => true, // Whether all sides are linked by default
            ],
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'vision_card_label_border_radius',
            [
                'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'], // Allow units to be px, %, or em
                'default' => [
                    'top' => 5,
                    'right' => 5,
                    'bottom' => 5,
                    'left' => 5,
                    'unit' => 'px', // Default unit for all sides
                    'isLinked' => true, // Link all sides by default
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'vision_card_label_shadow',
            'label' => esc_html__('Box Shadow', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad_vision-card-label',
        ]);


        $this->add_responsive_control(
            'vision_card_label_horizontal_position',
            [
                'label' => esc_html__( 'Horizontal Position', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => -10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'transform: translateX({{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->add_responsive_control(
            'vision_card_label_vertical_position',
            [
                'label' => esc_html__( 'Vertical Position', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                        'step' => 5,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 25,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad_vision-card-label' => 'top:{{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="trad-vision-card-container">

            <?php
            // ✅ Use WordPress-native function for secure, responsive image handling
            if (!empty($settings['card_image']['id'])) {
                echo wp_get_attachment_image(
                    $settings['card_image']['id'], // Attachment ID from Elementor image control
                    'full',                        // Image size
                    false,                         // Icon
                    [
                        'class' => 'trad-vision-card-image',
                        'alt'   => esc_attr__('Card Image', 'turbo-addons-elementor'),
                    ]
                );
            }
            ?>

            <div class="vision-card-content">
              <?php echo wp_kses_post($settings['card_text']); ?>
            </div>
            <span class="trad_vision-card-label trad_vision-card-label_vertical">
                <?php echo esc_html($settings['label_text']); ?>
            </span>
        </div>
        <?php
    }
}

// Register widget
\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new TRAD_Vision_Card());
