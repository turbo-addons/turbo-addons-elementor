<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Plugin;
use Elementor\Utils;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Image_Overlay_Effects extends Widget_Base {
    public function get_name() {
        return 'trad-image-overlay-effects';
    }

    public function get_title() {
        return esc_html__('Image Overlay Effects', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-image trad-icon'; // Choose an appropriate icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Change to your desired category
    }

    public function get_style_depends() {
        return ['trad-image-overlay-effects-style'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Image Overlay', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'template_select',
            [
                'label' => esc_html__( 'Select Template', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'template-1' => esc_html__( 'Template One', 'turbo-addons-elementor' ),
                    'template-2' => esc_html__( 'Template Two', 'turbo-addons-elementor' ),
                ],
                'default' => 'template-1',
            ]
        );

        // Title Controller
        $this->add_control(
            'trad_overlay_image_title',
            [
                'label' => esc_html__('Title', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Overlay Title', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Enter title here', 'turbo-addons-elementor'),
            ]
        );

        // Text Area
        $this->add_control(
            'trad_overlay_image_text_area',
            [
                'label' => esc_html__('Text', 'turbo-addons-elementor'),
                'type'  => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Transform hovers into stunning visual moments - Turbo Addons Elementor.', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Enter title here', 'turbo-addons-elementor'),
            ]
        );

        // Button Text & Link Controller
        $this->add_control(
            'trad_overlay_image_button_text',
            [
                'label' => esc_html__('Button Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Enter button text', 'turbo-addons-elementor'),
                // 'condition' => [
                //     'template_select' => 'template-2',
                // ],
            ]
        );

        $this->add_control(
            'trad_overlay_image_button_link',
            [
                'label' => esc_html__('Button Link', 'turbo-addons-elementor'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'turbo-addons-elementor'),
                'default' => [
                    'url' => '#',
                ],
                // 'condition' => [
                //     'template_select' => 'template-2',
                // ],
            ]
        );

        // Create a new Repeater instance
        $repeater = new Repeater();

        $repeater->add_control(
            'icon',
            [
                'label' => esc_html__( 'Icon', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fab fa-youtube',
                    'library' => 'fa-brands',
                ],
            ]
        );
        
        $repeater->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]
        );
        
        $repeater->add_control(
            'icon_link',
            [
                'label' => esc_html__('Icon Link', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'turbo-addons-elementor'),
                'options' => [ 'url', 'is_external', 'nofollow' ],
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );
        
        $this->add_control(
            'icon_list',
            [
                'label' => esc_html__( 'Icon List', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'icon' => [
                            'value' => 'fab fa-facebook',
                            'library' => 'fa-brands',
                        ],
                        'icon_color' => '#ffffff',
                        'icon_link' => [
                            'url' => 'https://facebook.com',
                        ],
                    ],
                    [
                        'icon' => [
                            'value' => 'fab fa-youtube',
                            'library' => 'fa-brands',
                        ],
                        'icon_color' => '#ffffff',
                        'icon_link' => [
                            'url' => 'https://twitter.com',
                        ],
                    ],
                    [
                        'icon' => [
                            'value' => 'fab fa-linkedin',
                            'library' => 'fa-brands',
                        ],
                        'icon_color' => '#ffffff',
                        'icon_link' => [
                            'url' => 'https://linkedin.com',
                        ],
                    ],
                ],
                'title_field' => '<i class="{{ icon.value }}"></i> {{ icon_link.url }}',
            ]
        );
        
    
        $this->end_controls_section();



        $this->start_controls_section(
            'content_section_settings_overly',
            [
                'label' => esc_html__('Settings', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        
        // Show/Hide Title
        $this->add_control(
            'show_overlay_title',
            [
                'label'        => esc_html__('Show Title', 'turbo-addons-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'turbo-addons-elementor'),
                'label_off'    => esc_html__('Hide', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // Show/Hide Text
        $this->add_control(
            'show_overlay_text',
            [
                'label'        => esc_html__('Show Text', 'turbo-addons-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'turbo-addons-elementor'),
                'label_off'    => esc_html__('Hide', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // Show/Hide Social Icons
        $this->add_control(
            'show_overlay_icons',
            [
                'label'        => esc_html__('Show Social Icons', 'turbo-addons-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'turbo-addons-elementor'),
                'label_off'    => esc_html__('Hide', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // Show/Hide Button
        $this->add_control(
            'show_overlay_button',
            [
                'label'        => esc_html__('Show Button', 'turbo-addons-elementor'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'turbo-addons-elementor'),
                'label_off'    => esc_html__('Hide', 'turbo-addons-elementor'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->end_controls_section();

    // ----------------------------------------style sections--------------------------------------
    // ============================================================================================///
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Box', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => ['template-1'],
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_overlay_image_template_one_background_color',
                'label'    => esc_html__( 'Background', 'turbo-addons-elementor' ),
                'types'    => [ 'classic', 'gradient', 'video' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-container' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_control(
			'overly_effect_hr1',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

        $this->add_responsive_control(
            'trad_overlay_text_vertical_align',
            [
                'label'   => esc_html__('Vertical Alignment', 'turbo-addons-elementor'),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Top', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__('Middle', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Bottom', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'flex-end',
                'prefix_class' => 'vertical-align-',
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-text' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
			'overly_effect_hr2',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);
        $this->add_responsive_control(
            'trad_overlay_text_horizontal_align',
            [
                'label'   => esc_html__('Horizontal Alignment', 'turbo-addons-elementor'),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'turbo-addons-elementor'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'flex-start',
                'selectors_dictionary' => [
                    'flex-start' => 'left',
                    'center'     => 'center',
                    'flex-end'   => 'end',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-text' => 'align-items: {{VALUE}};',
                    '{{WRAPPER}} .trad-image-overlay-template-one-social-icons' => 'justify-content: {{VALUE}};',
                     '{{WRAPPER}} .trad-image-overlay-text-area'                => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_overlay_image_template_one_typography', // Unique name for the control
                'label'    => esc_html__( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-image-overlay-template-one-text-title',
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_control(
            'trad_overlay_image_template_one_title_color',
            [
                'label' => esc_html__('Title Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-text-title' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_control(
            'trad_overlay_image_template_two_button_background_color',
            [
                'label' => esc_html__('Button Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#7DA9F8',
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-two-text' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        $this->add_control(
            'trad_overlay_image_template_two_button_text_color',
            [
                'label' => esc_html__('Button Text Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-two-text-link' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_overlay_image_template_two_button_text_typography', // Unique name for the control
                'label'    => esc_html__( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-image-overlay-template-two-text-link',
                'condition' => [
                    'template_select' => 'template-2',
                ],
            ]
        );

        $this->end_controls_section();

        //---------- Animation style section
        $this->start_controls_section(
            'trad_image_overlay_animation_section',
            [
                'label' => esc_html__('Animation', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => ['template-1', 'template-2'],
                ],
            ]
        );
        // Animation Effect Style chose
            $this->add_control(
                'trad_overlay_animation_effect',
                [
                    'label'   => esc_html__('Animation Effect', 'turbo-addons-elementor'),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'expand-vertical',
                    'options' => [
                        'from-left'        => esc_html__('From Left', 'turbo-addons-elementor'),
                        'from-right'       => esc_html__('From Right', 'turbo-addons-elementor'),
                        'from-top'         => esc_html__('From Top', 'turbo-addons-elementor'),
                        'from-bottom'      => esc_html__('From Bottom', 'turbo-addons-elementor'),
                        'expand-vertical'  => esc_html__('Expand Vertical', 'turbo-addons-elementor'),
                        'expand-horizontal'=> esc_html__('Expand Horizontal', 'turbo-addons-elementor'),
                        'expand-circular'  => esc_html__('Expand Circular', 'turbo-addons-elementor'),
                    ],
                    'condition' => [
                        'template_select' => ['template-1', 'template-2'],
                    ],
                ]
            );
        //Animation Background Color
        $this->add_control(
            'trad_overlay_background_color',
            [
                'label' => esc_html__('Overlay Background Color', 'turbo-addons-elementor'),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(224, 185, 11, 0.36)',
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-container::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Animation Speed
        $this->add_responsive_control(
        'trad_overlay_animation_speed',
        [
            'label' => esc_html__('Animation Speed', 'turbo-addons-elementor'),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['s'], // seconds
            'range' => [
                's' => [
                    'min' => 0.1,
                    'max' => 5,
                    'step' => 0.1,
                ],
            ],
            'default' => [
                'size' => 0.3,
                'unit' => 's',
            ],
            'selectors' => [
                '{{WRAPPER}} .trad-image-overlay-template-one-container::before' => 'transition-duration: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'template_select' => ['template-1', 'template-2'],
            ],
        ]
    );

        $this->end_controls_section();
        
        $this->start_controls_section(
            'trad_image_overlay_template_one_icon_style_section',
            [
                'label' => esc_html__('Icon', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon i' => 'font-size: {{SIZE}}{{UNIT}};', // Font Awesome or other font-based icons
                    '{{WRAPPER}} .elementor-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};', // SVG icons
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_space',
            [
                'label' => esc_html__('Space Between Icons', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-image-overlay-template-one-social-icons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'template_select' => 'template-1',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $selected_template_for_testimonial = isset( $settings['template_select'] ) ? $settings['template_select'] : 'template-1';
        $button_url = !empty($settings['trad_overlay_image_button_link']['url']) ? esc_url_raw($settings['trad_overlay_image_button_link']['url']) : '#'; // Sanitize and escape URL
        if ( 'template-1' === $selected_template_for_testimonial ) {
            include plugin_dir_path( __FILE__ ) . '../templates/overlay/overlay-template-one.php';
        } elseif ( 'template-2' === $selected_template_for_testimonial ) {
            include plugin_dir_path( __FILE__ ) . '../templates/overlay/overlay-template-two.php';
        }
    }
    
}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Image_Overlay_Effects() );