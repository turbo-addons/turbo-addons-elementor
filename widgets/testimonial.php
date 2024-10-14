<?php

class Auto_Testimonial_Slider_Repeater_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'auto_testimonial_slider_repeater';
    }

    public function get_title() {
        return __('Auto Testimonial Slider (Repeater)', 'plugin-name');
    }

    public function get_icon() {
        return 'eicon-post-slider';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Testimonials', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'template_select',
            [
                'label' => esc_html__( 'Select Template', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'template-1' => esc_html__( 'Template 1', 'turbo-addons-elementor' ),
                    'template-2' => esc_html__( 'Template 2', 'turbo-addons-elementor' ),
                ],
                'default' => 'template-1',
            ]
        );

        $repeater = new \Elementor\Repeater();

        // Testimonial Image
        $repeater->add_control(
            'testimonial_image',
            [
                'label' => __('Choose Image', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // Testimonial Name
        $repeater->add_control(
            'testimonial_name',
            [
                'label' => __('Name', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('John Doe', 'plugin-name'),
            ]
        );

        // Testimonial Location
        $repeater->add_control(
            'testimonial_location',
            [
                'label' => __('Location', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('San Francisco, USA', 'plugin-name'),
            ]
        );

        // Testimonial Content
        $repeater->add_control(
            'testimonial_content',
            [
                'label' => __('Testimonial Content', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('This is an amazing product!', 'plugin-name'),
            ]
        );

        // Add the repeater control with a default value
        $this->add_control(
            'testimonials_list',
            [
                'label' => __('Testimonials List', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'testimonial_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'testimonial_name' => __('John Doe', 'plugin-name'),
                        'testimonial_location' => __('San Francisco, USA', 'plugin-name'),
                        'testimonial_content' => __('This is an amazing product!', 'plugin-name'),
                    ],
                ],
                'title_field' => '{{{ testimonial_name }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'speed_content_section',
            [
                'label' => __('Slider Speed', 'plugin-name'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );


        // Control for slider speed
        $this->add_control(
            'slider_speed',
            [
                'label' => __('Slider Speed (ms)', 'plugin-name'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Style', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Background Color Control
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_slider',
            [
                'label' => esc_html__( 'Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-slider' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_slider_padding',
            [
                'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '20',
                    'right' => '20',
                    'bottom' => '20',
                    'left' => '20',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-slider' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_slider_margin',
            [
                'label' => esc_html__( 'Margin', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '0',
                    'left' => '0',
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-slider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // image controller

        // Width Control
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_image_width',
            [
                'label' => esc_html__( 'Image Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => 'px', // Default unit
                    'size' => 100, // Default size
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Height Control
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_image_height',
            [
                'label' => esc_html__( 'Image Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => 'px', // Default unit
                    'size' => 100, // Default size
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Border Radius Control
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_image_border_radius',
            [
                'label' => esc_html__( 'Image Border Radius', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => '%', // Default unit
                    'size' => 50, // Default size
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-image img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );



        //image alignment

        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_image_alignment',
            [
                'label'   => esc_html__( 'Image Alignment', 'turbo-addons-elementor' ),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                       'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-image' => 'justify-content: {{VALUE}};',
                ],
            ]
        );
        

        //title
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_name_color',
            [
                'label' => esc_html__( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_turbo_testmonial_slider_template_one_name_typography', // Unique name for the control
                'label'    => esc_html__( 'Title Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-name',
            ]
        );

        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_name_alignment',
            [
                'label' => esc_html__( 'Title Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__( 'Justify', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-name' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        //location

        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_location_color',
            [
                'label' => esc_html__( 'Location Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-location' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_turbo_testmonial_slider_template_one_location_typography', // Unique name for the control
                'label'    => esc_html__( 'Location Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-location',
            ]
        );
        
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_location_alignment',
            [
                'label' => esc_html__( 'Location Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__( 'Justify', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-location' => 'text-align: {{VALUE}};',
                ],
            ]
        );
    
        //text
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_text_color',
            [
                'label' => esc_html__( 'Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#808080',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-text' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_turbo_testmonial_slider_template_one_text_typography', // Unique name for the control
                'label'    => esc_html__( 'Text Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-text',
            ]
        );
        
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_text_alignment',
            [
                'label' => esc_html__( 'Text Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__( 'Justify', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-text' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_dot_color',
            [
                'label' => esc_html__( 'Dot Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#d0d0d0', // Default color for the dot
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-dot' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'trad_turbo_testmonial_slider_template_one_dot_width',
            [
                'label' => esc_html__( 'Dot Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => 5,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0.5,
                        'max' => 5,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-dot' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'trad_turbo_testmonial_slider_template_one_dot_height',
            [
                'label' => esc_html__( 'Dot Height', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => 5,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0.5,
                        'max' => 5,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-dot' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        
        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_active_dot_color',
            [
                'label' => esc_html__( 'Active Dot Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#007bff', // Default color for the active dot
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'trad_turbo_testmonial_slider_template_one_controls_alignment',
            [
                'label' => esc_html__( 'Controls Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-turbo-testmonial-slider-template-one-controls' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        
        
        
        

        // For Template - 2


        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $testimonials = $settings['testimonials_list'];
        $selected_template_for_testimonial = isset( $settings['template_select'] ) ? $settings['template_select'] : 'template-1';
        // Pass the dynamic data to the template
        if ( 'template-1' === $selected_template_for_testimonial ) {
            include plugin_dir_path( __FILE__ ) . '../templates/testimonial/testimonial-template-1.php';
        } elseif ( 'template-2' === $selected_template_for_testimonial ) {
            include plugin_dir_path( __FILE__ ) . '../templates/testimonial/testimonial-template-2.php';
        }
    }
}


// Register the widget with Elementor.
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Auto_Testimonial_Slider_Repeater_Widget() );