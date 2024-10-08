<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_My_Custom_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'my_custom_widget';
    }

    public function get_title() {
        return __( 'Turbo Archive', 'turbo-addons-elementor' );
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return [ 'basic' ];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'template_select',
            [
                'label' => __( 'Select Template', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'template-1' => __( 'Template 1', 'turbo-addons-elementor' ),
                    'template-2' => __( 'Template 2', 'turbo-addons-elementor' ),
                    'template-3' => __( 'Template 3', 'turbo-addons-elementor' ),
                    'template-4' => __( 'Template 4', 'turbo-addons-elementor' ),
                    'template-5' => __( 'Template 5', 'turbo-addons-elementor' ),
                ],
                'default' => 'template-1',
            ]
        );

        // For Template - 1 Image
        $this->add_control(
            'vpn_card_logo',
            [
                'label' => __( 'Upload Logo', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://project.mercurytheme.com/012/wp-content/uploads/sites/3/2022/12/logo-11-100x100.png',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Logo Width Control
        $this->add_control(
            'logo_width',
            [
                'label' => __( 'Logo Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vpn-card-logo img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        // Logo Height Control
        $this->add_control(
            'logo_height',
            [
                'label' => __( 'Logo Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vpn-card-logo img' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );  
        
        
        // Logo Border Radius Control
        $this->add_control(
            'logo_border_radius',
            [
                'label' => __( 'Logo Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vpn-card-logo img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // For Template - 2 Image
        $this->add_control(
            'template_two_card_logo',
            [
                'label' => __( 'Upload Logo', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://project.mercurytheme.com/012/wp-content/uploads/sites/3/2022/12/logo-11-100x100.png',
                ],
                'condition' => [
                    'template_select' => ['template-2', 'template-3'],
                ],
            ]
        );
        
        // Logo Width Control
        $this->add_control(
            'template_two_logo_width',
            [
                'label' => __( 'Logo Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .icon-section img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-2', 'template-3'],
                ],
            ]
        );

        // Logo Height Control
        $this->add_control(
            'template_two_logo_height',
            [
                'label' => __( 'Logo Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .icon-section img' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-2', 'template-3'],
                ],
            ]
        );  
        
        
        // Logo Border Radius Control
        $this->add_control(
            'template_two_logo_border_radius',
            [
                'label' => __( 'Logo Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .icon-section img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-2', 'template-3'],
                ],
            ]
        ); 
        
        // Template - 4
        
        // Logo Width Control for Template Three
        $this->add_control(
            'template_four_card_logo',
            [
                'label' => __( 'Upload Logo', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://project.mercurytheme.com/012/wp-content/uploads/sites/3/2022/12/logo-11-100x100.png',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );
        $this->add_control(
            'template_four_logo_width',
            [
                'label' => __( 'Logo Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-card-header img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        // Logo Height Control for Template Three
        $this->add_control(
            'template_four_logo_height',
            [
                'label' => __( 'Logo Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-card-header img' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        // Logo Border Radius Control for Template Three
        $this->add_control(
            'template_four_logo_border_radius',
            [
                'label' => __( 'Logo Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-card-header img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        

        // Add dynamic data fields (e.g., title and content)

        $this->add_control(
            'dynamic_title',
            [
                'label' => __( 'Title', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Title', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your title', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-1', 'template-2', 'template-4'],
                ],
            ]
        );

        $this->add_control(
            'dynamic_sub_title',
            [
                'label' => __( 'Sub Title', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Title', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your title', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-2'],
                ],
            ]
        );



        $this->add_control(
            'dynamic_content',
            [
                'label' => __( 'Dynamic Content', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Default content', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your content', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-1', 'template-2', 'template-4'],
                ],
            ]
        );

        // For Template - 3

        $this->add_control(
            'money_back_title',
            [
                'label' => __( 'Guarantee Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Guarantee Text', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your guarantee', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-3'],
                ],
            ]
        );

        $this->add_control(
            'template_three_price_title',
            [
                'label' => __( 'Price Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Price Text', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your Price', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-3'],
                ],
            ]
        );

        $this->add_control(
            'template_three_save_title',
            [
                'label' => __( 'Save Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Save Text', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your Save', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-3'],
                ],
            ]
        );

        $this->add_control(
            'template_three_secure_title',
            [
                'label' => __( 'Secure Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Secure Text', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter your Secure', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-3'],
                ],
            ]
        );


        $this->end_controls_section();

        $this->start_controls_section(
            'review_section',
            [
                'label' => __( 'Review', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'number_of_stars',
            [
                'label' => esc_html__('Number of Stars', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,  // Maximum of 10 stars
                'step' => 1,
                'default' => 5,  // Default to 5 stars
            ]
        );        

        // Star Rating Value
        $this->add_control(
            'star_rating',
            [
                'label' => esc_html__('Star Rating', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [''],
                'range' => [
                    '' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 2.5,
                ],
            ]
        );

        // Star Background Color
        $this->add_control(
            'star_background_color',
            [
                'label' => esc_html__('Review Color', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fc0',
            ]
        );

        // Star Color
        $this->add_control(
            'star_color',
            [
                'label' => esc_html__('Star Color', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000',
            ]
        );

        // Star Size
        $this->add_control(
            'star_size',
            [
                'label' => esc_html__('Star Size', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 60,
                ],
            ]
        );

        // Hover Effect
        $this->add_control(
            'enable_hover',
            [
                'label' => esc_html__('Enable Hover Effect', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'turbo-addons-elementor'),
                'label_off' => esc_html__('No', 'turbo-addons-elementor'),
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'button_section',
            [
                'label' => __( 'Button', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'template_select' => ['template-1', 'template-3', 'template-4'],
                ],
            ]
        );

        // Button Text Control
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Visit', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter button text', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-1', 'template-3'],
                ],
            ]
        );
        $this->add_control(
            'button_text_two',
            [
                'label' => __( 'Review Button', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Read Review', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter review text', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'tc_section',
            [
                'label' => __( 'Terms & Condition', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'template_select' => ['template-1', 'template-3', 'template-4'],
                ],
            ]
        );

        // Button Text Control
        $this->add_control(
            'tc_text',
            [
                'label' => __( 'Terms and Condition Text - 1', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'T&Cs Apply', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter term and condition text', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        // Button Text Control
        $this->add_control(
            'template_three_tc_text',
            [
                'label' => __( 'Terms and Condition Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'T&Cs Apply', 'turbo-addons-elementor' ),
                'placeholder' => __( 'Enter term and condition text', 'turbo-addons-elementor' ),
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        $this->add_control(
            'template_three_tc_url',
            [
                'label' => __( 'Link', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'turbo-addons-elementor' ),
                'default' => [
                    'url' => '#',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'card_background_section',
            [
                'label' => __( 'Background', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Background Color Control
        $this->add_control(
            'vpn_card_bg_color',
            [
                'label' => __( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .vpn-card' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        // Background Color Control 
        $this->add_control(
            'card_container_bg_color',
            [
                'label' => __( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .card-container' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        $this->add_control(
            'container_template_three_bg_color',
            [
                'label' => __( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .pricing-card' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        $this->add_control(
            'container_template_four_bg_color',
            [
                'label' => __( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-card' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'title_two_style_section',
            [
                'label' => __( 'Title', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        // For Template - 1
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_two_text_typography',
                'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .vpn-name',
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'title_two_text_color',
            [
                'label' => __( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .vpn-name' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        // For Template - 2
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'template_two_title_typography',
                'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-template-two-title',
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'template_two_title_text_color',
            [
                'label' => __( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-two-title' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        // For Template - 3 
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_three_price_typography',
                'label' => esc_html__( 'Price', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .price',
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'title_three_price_color',
            [
                'label' => __( 'Price Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .price' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_three_save_typography',
                'label' => esc_html__( 'Save', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .save',
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'title_three_save_color',
            [
                'label' => __( 'Save Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .save' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        // template - 4 

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'trad_template_four_title_typography',
                'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-card-title',
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'trad_template_four_title_color',
            [
                'label' => __( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-card-title' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'description_style_section',
            [
                'label' => __( 'Description', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_text_typography',
                'label' => esc_html__( 'Description', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .vpn-features',
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'description_text_color',
            [
                'label' => __( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .vpn-features' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'template_two_description_typography',
                'label' => esc_html__( 'Description', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-template-two-description',
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'template_two_description_text_color',
            [
                'label' => __( 'Description Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-two-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_three_secure_typography',
                'label' => esc_html__( 'Secure', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .secure',
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'title_three_secure_color',
            [
                'label' => __( 'Secure Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .secure' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_three_money_typography',
                'label' => esc_html__( 'Money Back', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .money-back',
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'title_three_money_color',
            [
                'label' => __( 'Money Back Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .money-back' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        ); 

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'trad_template_four_description_typography',
                'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-card-description',
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'trad_template_four_description_color',
            [
                'label' => __( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-card-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );  


        $this->end_controls_section();


        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button Style', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => ['template-1', 'template-3', 'template-4'],
                ],
            ]
        );
        
        // Button Background Color
        $this->add_control(
            'button_bg_color',
            [
                'label' => __( 'Button Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6a33d8',
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Button Text Color
        $this->add_control(
            'button_text_color',
            [
                'label' => __( 'Button Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Button Font Size
        $this->add_control(
            'button_font_size',
            [
                'label' => __( 'Button Font Size', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 16,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Button Border Radius
        $this->add_control(
            'button_border_radius',
            [
                'label' => __( 'Button Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Button Hover Background Color
        $this->add_control(
            'button_hover_bg_color',
            [
                'label' => __( 'Button Hover Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn:hover' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Button Hover Text Color
        $this->add_control(
            'button_hover_text_color',
            [
                'label' => __( 'Button Hover Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vpn-btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        // template - 3 
        // Button -1
        // Button Background Color
        $this->add_control(
            'template_three_button_bg_color',
            [
                'label' => __( 'Button Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6a33d8',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Text Color
        $this->add_control(
            'template_three_button_text_color',
            [
                'label' => __( 'Button Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Font Size
        $this->add_control(
            'template_three_button_font_size',
            [
                'label' => __( 'Button Font Size', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 16,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        $this->add_control(
            'template_three_button_width',
            [
                'label' => __( 'Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 50,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 16,
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        // Button Border Radius
        $this->add_control(
            'template_three_button_border_radius',
            [
                'label' => __( 'Button Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Hover Background Color
        $this->add_control(
            'template_three_button_hover_bg_color',
            [
                'label' => __( 'Button Hover Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn:hover' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Hover Text Color
        $this->add_control(
            'template_three_button_hover_text_color',
            [
                'label' => __( 'Button Hover Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-visit-btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // BUtton -2 
        // Button Background Color
        $this->add_control(
            'template_three_review_button_bg_color',
            [
                'label' => __( 'Review Button Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6a33d8',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Text Color
        $this->add_control(
            'template_three_review_button_text_color',
            [
                'label' => __( 'Review Button Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Font Size
        $this->add_control(
            'template_three_review_button_font_size',
            [
                'label' => __( 'Review Button Font Size', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 16,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        $this->add_control(
            'template_three_review_button_width',
            [
                'label' => __( 'Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 50,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 16,
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );

        // Button Border Radius
        $this->add_control(
            'template_three_review_button_border_radius',
            [
                'label' => __( 'Review Button Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Hover Background Color
        $this->add_control(
            'template_three_review_button_hover_bg_color',
            [
                'label' => __( 'Review Button Hover Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn:hover' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Button Hover Text Color
        $this->add_control(
            'template_three_review_button_hover_text_color',
            [
                'label' => __( 'Review Button Hover Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-review-btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );
        
        $this->end_controls_section();

        $this->start_controls_section(
            'tc_style_section',
            [
                'label' => __( 'Terms & Condition', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => ['template-1', 'template-3', 'template-4'],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'tc_text_typography',
                'label' => esc_html__( 'Terms Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .vpn-terms',
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'tc_text_color',
            [
                'label' => __( 'Terms Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .vpn-card-action .vpn-terms' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'trad_template_three_terms_text_typography',
                'label' => esc_html__( 'Terms Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-template-three-terms',
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );
        
        // Color Control for Terms Text
        $this->add_control(
            'trad_template_three_terms_text_color',
            [
                'label' => __( 'Terms Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-template-three-terms' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );


        $this->end_controls_section();

        $this->start_controls_section(
            'divider_style_section',
            [
                'label' => __( 'Divider Style', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => ['template-3', 'template-4'],
                ],
            ]
        );

        // Divider Width
        $this->add_control(
            'divider_width',
            [
                'label' => __( 'Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 50,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .divider' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        // Divider Height
        $this->add_control(
            'divider_height',
            [
                'label' => __( 'Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0.1,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 5,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .divider' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        // Divider Background Color
        $this->add_control(
            'divider_background_color',
            [
                'label' => __( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .divider' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );

        // Divider Margin
        $this->add_responsive_control(
            'divider_margin',
            [
                'label' => __( 'Margin', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default' => [
                    'top' => '10',
                    'right' => '0',
                    'bottom' => '10',
                    'left' => '0',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .divider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-3',
                ],
            ]
        );
        
        // Border Width Control for .trad-card-header
        $this->add_control(
            'trad_card_header_border_width',
            [
                'label' => __( 'Border Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 20,
                        'step' => 0.1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-card-header' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );
    
        // Border Color Control for .trad-card-header
        $this->add_control(
            'trad_card_header_border_color',
            [
                'label' => __( 'Border Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000', // Set a default color
                'selectors' => [
                    '{{WRAPPER}} .trad-card-header' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-4',
                ],
            ]
        );        

        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Get the dynamic data
        $selected_template = isset( $settings['template_select'] ) ? $settings['template_select'] : 'template-1';
        $dynamic_title = isset( $settings['dynamic_title'] ) ? $settings['dynamic_title'] : 'Default Title';
        $dynamic_sub_title = isset( $settings['dynamic_sub_title'] ) ? $settings['dynamic_sub_title'] : 'Default Sub Title';
        $dynamic_content = isset( $settings['dynamic_content'] ) ? $settings['dynamic_content'] : 'Default Content';

        $number_of_stars = isset( $settings['number_of_stars'] ) ? $settings['number_of_stars'] : 5;
        $rating = $settings['star_rating']['size'];
        $star_color = sanitize_hex_color($settings['star_color']);
        $star_background_color = sanitize_hex_color($settings['star_background_color']);
        $star_size = isset($settings['star_size']['size']) ? absint($settings['star_size']['size']) . 'px' : '60px';
        $hover_class = $settings['enable_hover'] === 'yes' ? 'trad-template-stars-hover' : '';

        $stars_content = str_repeat('★', $number_of_stars);

        $button_text = isset( $settings['button_text'] ) ? $settings['button_text'] : 'Visit';
        $button_text_two = isset( $settings['button_text_two'] ) ? $settings['button_text_two'] : 'Read Review';
        $tc_text = isset( $settings['tc_text'] ) ? $settings['tc_text'] : 'T&Cs Apply';
        $template_three_tc_text = isset( $settings['template_three_tc_text'] ) ? $settings['template_three_tc_text'] : 'T&Cs Apply'; 

        // Template - 3

        
        $money_back_title = isset( $settings['money_back_title'] ) ? $settings['money_back_title'] : '45-day money-back guarantee';
        $template_three_price_title = isset( $settings['template_three_price_title'] ) ? $settings['template_three_price_title'] : '$2.05/month';
        $template_three_save_title = isset( $settings['template_three_save_title'] ) ? $settings['template_three_save_title'] : 'Save 85%';
        $template_three_secure_title = isset( $settings['template_three_secure_title'] ) ? $settings['template_three_secure_title'] : 'Secure up to 8 devices';
        $link_url = isset($settings['template_three_tc_url']['url']) ? esc_url($settings['template_three_tc_url']['url']) : '#';


        // Pass the dynamic data to the template
        if ( 'template-1' === $selected_template ) {
            include plugin_dir_path( __FILE__ ) . '../templates/template-1.php';
        } elseif ( 'template-2' === $selected_template ) {
            include plugin_dir_path( __FILE__ ) . '../templates/template-2.php';
        } elseif ( 'template-3' === $selected_template ) {
            include plugin_dir_path( __FILE__ ) . '../templates/template-3.php';
        } elseif ( 'template-4' === $selected_template ) {
            include plugin_dir_path( __FILE__ ) . '../templates/template-4.php';
        } elseif ( 'template-5' === $selected_template ) {
            include plugin_dir_path( __FILE__ ) . '../templates/template-5.php';
        }
    }
}

// Register widget
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Elementor_My_Custom_Widget() );
