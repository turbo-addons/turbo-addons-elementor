<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class TRAD_Fancy_Card extends Widget_Base {

    public function get_name() {
        return 'trad-fancy-card';
    }

    public function get_title() {
        return esc_html__( 'Fancy Card', 'turbo-addons-elementor' );
    }

    public function get_icon() {
        return 'eicon-posts-grid trad-icon'; 
    }

    public function get_categories() {
        return [ 'turbo-addons' ]; 
    }
    
    public function get_style_depends() {
        return ['trad-fancy-card-style'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => esc_html__( 'Image', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => [
                    'url' => trad_get_placeholder_image(),
                ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => esc_html__( 'Card Title', 'turbo-addons-elementor' ),
                'placeholder' => esc_html__( 'Add Title', 'turbo-addons-elementor' ),
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__( 'Description', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'Card description goes here.', 'turbo-addons-elementor' ),
                'placeholder' => esc_html__( 'Type your description here', 'turbo-addons-elementor' ),
            ]
        );

        $this->add_control(
            'show_button_fancy_card',
            [
                'label'        => __('Show Button', 'turbo-addons-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Yes', 'turbo-addons-elementor'),
                'label_off'    => __('No', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
                
            ]
        );


        $this->add_control(
            'button_text',
            [
                'label' => esc_html__( 'Button Text', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Click Here', 'turbo-addons-elementor' ),
                'placeholder' => esc_html__( 'Type your button text here', 'turbo-addons-elementor' ),
                'condition'   => [
					'show_button_fancy_card' => 'yes',
				],
            ]
        );

        $this->add_control(
            'button_url',
            [
                'label' => esc_html__( 'Button URL', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'condition'   => [
					'show_button_fancy_card' => 'yes',
				],
            ]
        );

        

        $this->end_controls_section();

        // ========================================start style sections===========================
        //==================================================================================

        // --------------------------------box style------------------------
        $this->start_controls_section(
            'trad_box_style_section',
            [
                'label' => esc_html__( 'Box', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'fancy_card_content_background_color',
                'label' => esc_html__('Background', 'turbo-addons-elementor'),
                'types' => ['classic', 'gradient', 'video'],
                'selector' => '{{WRAPPER}} .trad-fancy-card',
            ]
        );

		$this->add_responsive_control(
            'fancy_card_padding_controls',
            [
                'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
				'default'    => [
					'top'    => '20',
					'right'  => '20',
					'bottom' => '25',
					'left'   => '20',
					'unit'   => 'px',
				],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		// Button Border Style Control
		$this->add_responsive_control(
			'trad_fancy_card_container_style',
			[
				'label'   => esc_html__( 'Border', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'solid'  => esc_html__( 'Solid', 'turbo-addons-elementor' ),
					'dashed' => esc_html__( 'Dashed', 'turbo-addons-elementor' ),
					'dotted' => esc_html__( 'Dotted', 'turbo-addons-elementor' ),
					'double' => esc_html__( 'Double', 'turbo-addons-elementor' ),
					'none'   => esc_html__( 'None', 'turbo-addons-elementor' ),
				],
				'default' => 'solid',
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card' => 'border-style: {{VALUE}};',
				],
			]
		);

		// Button Border Width Control
		$this->add_responsive_control(
			'trad_fancy_card_container_width',
			[
				'label'   => esc_html__( 'Border Width', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em'],
				'default'    => [
					'top'    => '1',
					'right'  => '1',
					'bottom' => '1',
					'left'   => '1',
					'unit'   => 'px',
				],
				'selectors'  => [
					'{{WRAPPER}} .trad-fancy-card' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trad_fancy_card_container_border_color',
			[
				'label' => esc_html__('Border Color', 'turbo-addons-elementor'),
				'type'  => Controls_Manager::COLOR,
				'default' => '#DDDEE0',
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'trad_fancy_card_container_border_radius',
			[
				'label'   => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'    => [
					'top'    => '10',
					'right'  => '10',
					'bottom' => '10',
					'left'   => '10',
					'unit'   => 'px',
				],
				'selectors'  => [
					'{{WRAPPER}} .trad-fancy-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        
        $this->end_controls_section();


        // ------------------image style---------------------//
        $this->start_controls_section(
            'style_image_section',
            [
                'label' => esc_html__( 'Image', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'image_width',
            [
                'label' => esc_html__( 'Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
				'range'      => [
					'px' => [
						'min' => 10,
						'max' => 1920,
					],
					'em' => [
						'min' => 1,
						'max' => 10,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => '%',
					'size' => 50,
				],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'imamge_alignment',
            [
                'label' => esc_html__( 'Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-image' => 'text-align: {{VALUE}};',
                ],
            ]
        );


        $this->add_responsive_control(
            'fancy_card_image_border_radius',
            [
                'label' => esc_html__( 'Radius', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'    => [
					'top'    => '7',
					'right'  => '7',
					'bottom' => '7',
					'left'   => '7',
					'unit'   => 'px',
				],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Button Border Style Control
		$this->add_responsive_control(
			'trad_fancy_card_image_border',
			[
				'label'   => esc_html__( 'Border', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'solid'  => esc_html__( 'Solid', 'turbo-addons-elementor' ),
					'dashed' => esc_html__( 'Dashed', 'turbo-addons-elementor' ),
					'dotted' => esc_html__( 'Dotted', 'turbo-addons-elementor' ),
					'double' => esc_html__( 'Double', 'turbo-addons-elementor' ),
					'none'   => esc_html__( 'None', 'turbo-addons-elementor' ),
				],
				'default' => 'solid',
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card-image img' => 'border-style: {{VALUE}};',
				],
			]
		);

		// Button Border Width Control
		$this->add_responsive_control(
			'trad_fancy_card_image_border_width',
			[
				'label'   => esc_html__( 'Border Width', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em'],
				'default'    => [
					'top'    => '1',
					'right'  => '1',
					'bottom' => '1',
					'left'   => '1',
					'unit'   => 'px',
				],
				'selectors'  => [
					'{{WRAPPER}} .trad-fancy-card-image img' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trad_fancy_card_image_border_color',
			[
				'label' => esc_html__('Border Color', 'turbo-addons-elementor'),
				'type'  => Controls_Manager::COLOR,
				'default' => '#DDDEE0',
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card-image img' => 'border-color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();

        // ------------------content sections---------------------//
        $this->start_controls_section(
            'style_content_section',
            [
                'label' => esc_html__( 'Content', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'fancy_card_background',
                'label' => esc_html__('Background', 'turbo-addons-elementor'),
                'types' => ['classic', 'gradient', 'video'],
                'selector' => '{{WRAPPER}} .trad-fancy-card-content',
            ]
        );


        $this->add_responsive_control(
            'fancy_card_content_alignment',
            [
                'label' => esc_html__( 'Content Alignment', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'right', 'turbo-addons-elementor' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        //title colr
        $this->add_responsive_control(
            'fancy_card_content_spacing',
            [
                'label' => esc_html__( 'Spacing', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                 'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-content' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
			'fancy_card_card_content_margin',
			[
				'label' => esc_html__( 'Margin', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default'    => [
					'top'    => '0',
					'right'  => '0',
					'bottom' => '0',
					'left'   => '0',
					'unit'   => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        $this->add_responsive_control(
			'fancy_card_card_content_padding',
			[
				'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default'    => [
					'top'    => '10',
					'right'  => '10',
					'bottom' => '10',
					'left'   => '10',
					'unit'   => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        // heading typography//
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'fancy_card_title_typography',
				'label' => __('Title Typography', 'turbo-addons-elementor'),
				'selector' => '{{WRAPPER}} .trad-fancy-card-content h2',
			]
		);

        //title colr
        $this->add_control(
            'fancy_card_title_text_color',
            [
                'label' => esc_html__( 'Title Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card .trad-fancy-card-content h2' => 'color: {{VALUE}};',
                ],
            ]
        );

         // heading typography//
         $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'fancy_card_des_typography',
				'label' => __('Description Typography', 'turbo-addons-elementor'),
				'selector' => '{{WRAPPER}} .trad-fancy-card-content span',
			]
		);
         //title colr
         $this->add_control(
            'fancy_card_des_text_color',
            [
                'label' => esc_html__( 'Description Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card .trad-fancy-card-content span' => 'color: {{VALUE}};',
                ],
            ]
        );


        $this->add_responsive_control(
            'fancy_card_content_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'    => [
					'top'    => '7',
					'right'  => '7',
					'bottom' => '7',
					'left'   => '7',
					'unit'   => 'px',
				],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // ------------button style--------------
        $this->start_controls_section(
            'trad_button_style_section',
            [
                'label' => esc_html__( 'Button', 'turbo-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition'   => [
					'show_button_fancy_card' => 'yes',
				],
            ]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'fancy_card_button_typography',
				'label' => __('Typography', 'turbo-addons-elementor'),
				'selector' => '{{WRAPPER}} .trad-fancy-card-button',
			]
		);

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__( 'Button Background Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0073e6',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__( 'Button Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-button' => 'color: {{VALUE}};',
                ],
            ]
        );
        //button width-----
        $this->add_control(
            'fancy_card_button_width',
            [
                'label' => esc_html__( 'Width', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
				'range'      => [
					'px' => [
						'min' => 10,
						'max' => 450,
					],
					'em' => [
						'min' => 1,
						'max' => 10,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 120,
				],
                'selectors' => [
                    '{{WRAPPER}} .trad-fancy-card-button' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
			// btn padding//
        $this->add_responsive_control(
			'fancy_card_card_btn_padding',
			[
				'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default'    => [
					'top'    => '10',
					'right'  => '20',
					'bottom' => '10',
					'left'   => '20',
					'unit'   => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .trad-fancy-card-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
         // -------- Border
         $this->add_group_control(
            Group_Control_Border::get_type(),
                [
                    'name'      => 'trad_fancy_widget_border',
                    'label'     => esc_html__( 'Border', 'turbo-addons-elementor' ),
                    'selector'  => '{{WRAPPER}} .trad-fancy-card-button',
                ]
            );
            // -------------- Border Radius
            $this->add_responsive_control(
                'trad_fancy_widget_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'devices' => [ 'desktop', 'tablet', 'mobile' ],
                    'size_units' => [ 'px', '%', 'em' ],
                    'selectors' => [
                        '{{WRAPPER}} .trad-fancy-card-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                    ],
                ]
            );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $button_background_color = isset($settings['button_background_color']) ? sanitize_hex_color($settings['button_background_color']) : '#0073e6';
        $button_text_color = isset($settings['button_text_color']) ? sanitize_hex_color($settings['button_text_color']) : '#fff';
        $button_hover_background_color = isset($settings['button_hover_background_color']) ? sanitize_hex_color($settings['button_hover_background_color']) : '#005bb5';
        $button_hover_text_color = isset($settings['button_hover_text_color']) ? sanitize_hex_color($settings['button_hover_text_color']) : '#fff';
        $image_url = isset($settings['image']['url']) ? esc_url_raw($settings['image']['url']) : '';
        $title = isset($settings['title']) ? sanitize_text_field($settings['title']) : '';
        $description = isset($settings['description']) ? wp_kses_post($settings['description']) : '';
        $button_url = isset($settings['button_url']['url']) ? esc_url_raw($settings['button_url']['url']) : '';
        $button_text = isset($settings['button_text']) ? sanitize_text_field($settings['button_text']) : '';
        $show_button = isset($settings['show_button_fancy_card']) ? $settings['show_button_fancy_card'] : 'yes'; // Get the value of the switcher control
    
        ?>
        <div class="trad-fancy-card">
            <div class="trad-fancy-card-image">
                <?php if ($image_url) : ?>
                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                <?php endif; ?>
            </div>
            <div class="trad-fancy-card-content">
                <h2 class="trad-fancy-card-title"><?php echo esc_html($title); ?></h2>
                <span class="trad-fancy-card-description"><?php echo wp_kses_post($description); ?></span>
                <?php if ('yes' === $show_button) : // Only render the button if the switcher is "yes" ?>
                    <div class="trad-fancy-card-button-wrapper">
                        <a class="trad-fancy-card-button" href="<?php echo esc_url($button_url); ?>"><?php echo esc_html($button_text); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

// Register widget
Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Fancy_Card() );
