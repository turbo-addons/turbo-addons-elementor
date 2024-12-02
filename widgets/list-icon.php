<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background; 
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Plugin;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Icon_List extends Widget_Base {
    public function get_name() {
        return 'trad-icon-list';
    }

    public function get_title() {
        return esc_html__('Icon List', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-checkbox'; // Choose an appropriate icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Change to your desired category
    }

    protected function get_upsale_data() {
		return [
			'condition' => ! Utils::has_pro(),
			'image' => esc_url( ELEMENTOR_ASSETS_URL . 'images/go-pro.svg' ),
			'image_alt' => esc_attr__( 'Upgrade', 'turbo-addons-elementor' ),
			'title' => esc_html__( "Hey Grab your visitors' attention", 'turbo-addons-elementor' ),
			'description' => esc_html__( 'Get the widget and grow website with Turbo Addons Elementor Pro.', 'turbo-addons-elementor' ),
			'upgrade_url' => esc_url( 'https://turbo-addons.com/pricing/' ),
			'upgrade_text' => esc_html__( 'Upgrade Now', 'turbo-addons-elementor' ),
		];
	}

    protected function _register_controls() {
        $this->start_controls_section(
            'list_section',
            [
                'label' => __( 'Icon List', 'turbo-addons-elementor' ),
            ]
        );

        // Flex Direction Control
        $this->add_responsive_control(
            'flex_direction',
            [
                'label' => esc_html__( 'Layout', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'column' => [
                        'title' => esc_html__( 'Default', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-editor-list-ul',
                    ],
                    'row' => [
                        'title' => esc_html__( 'Inline', 'turbo-addons-elementor' ),
                        'icon'  => 'eicon-ellipsis-h',
                    ]
                ],
                'default' => 'column',
                'toggle'  => true,
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => __( 'Title', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'List Item', 'turbo-addons-elementor' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'list_type',
            [
                'label' => __( 'Type', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => __( 'None', 'turbo-addons-elementor' ),
                    'icon' => __( 'Icon', 'turbo-addons-elementor' ),
                    'number' => __( 'Number', 'turbo-addons-elementor' ),
                ],
            ]
        );

        $repeater->add_control(
            'icon',
            [
                'label' => __( 'Icon', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-check-double',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'list_type' => 'icon',
                ],
            ]
        );

        $repeater->add_control(
            'number',
            [
                'label' => __( 'Number', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 999,
                'step' => 1,
                'default' => 1,
                'condition' => [
                    'list_type' => 'number',
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => __( 'URL', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'turbo-addons-elementor' ),
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->add_control(
            'list_items',
            [
                'label' => __( 'List Items', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ title }}}',
                'default' => [
                    [
                        'title' => 'One', // Default title for the first item
                        'list_type' => 'number', // Default to number type
                        'number' => 1, // Default number
                    ],
                    [
                        'title' => 'Two', // Default title for the second item
                        'list_type' => 'number', // Default to number type
                        'number' => 2, // Default number
                    ],
                    [
                        'title' => 'Three', // Default title for the third item
                        'list_type' => 'number', // Default to number type
                        'number' => 3, // Default number
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        /**
         * Style Tab
         * ------------------------------ List Style ------------------------------
         *
         */
        $this->start_controls_section(
            'style_section', [
                'label' => esc_html__( 'List Style', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Justify Content (Row)
        $this->add_control(
            'justify_content',
            [
                'label'     => __( 'Justify Content', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'default'   => 'flex-start',
                'options'   => [
                    'flex-start'    => __( 'Flex Start', 'turbo-addons-elementor' ),
                    'center'        => __( 'Center', 'turbo-addons-elementor' ),
                    'flex-end'      => __( 'Flex End', 'turbo-addons-elementor' ),
                    'space-between' => __( 'Space Between', 'turbo-addons-elementor' ),
                    'space-around'  => __( 'Space Around', 'turbo-addons-elementor' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content' => 'justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'flex_direction' => 'row',
                ],
            ]
        );

        // Align Items (Column)
        $this->add_control(
            'align_items',
            [
                'label'     => __( 'Align Items', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'default'   => 'flex-start',
                'options'   => [
                    'flex-start' => __( 'Flex Start', 'turbo-addons-elementor' ),
                    'center'     => __( 'Center', 'turbo-addons-elementor' ),
                    'flex-end'   => __( 'Flex End', 'turbo-addons-elementor' ),
                    'stretch'    => __( 'Stretch', 'turbo-addons-elementor' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content' => 'align-items: {{VALUE}};',
                ],
                'condition' => [
                    'flex_direction' => 'column',
                ],
            ]
        );

        // Gap Control
        $this->add_control(
            'list_gap',
            [
                'label'   => __( 'Gap Between Items', 'turbo-addons-elementor' ),
                'type'    => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'trad_icon_lists_background',
                'label' => esc_html__( 'Background', 'turbo-addons-elementor' ),
                'types' => [ 'classic', 'gradient' ], // Classic or Gradient background type
                'selector' => '{{WRAPPER}} .trad-icon-list-container',
            ]
        );
        
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'trad_icon_list_shadow',
                'label' => __( 'Box Shadow', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-container',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'trad_icon_list_border',
                'label' => esc_html__( 'Border', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-container',
            ]
        );

        // Padding Control
        $this->add_responsive_control(
            'list_padding',
            [
                'label'      => __( 'Padding', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin Control
        $this->add_responsive_control(
            'list_margin',
            [
                'label'      => __( 'Margin', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->end_controls_section();

        /**
         * Style Tab
         * ------------------------------ List Items ------------------------------
         *
         */
        $this->start_controls_section(
            'trad_list_item_style_section', [
                'label' => esc_html__( 'List Item', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs( 'trad_icon_list_item_style_tab' );

        //  Controls tab For Normal
        $this->start_controls_tab(
            'trad_icon_list_item_style_normal',
            [
                'label' => esc_html__( 'Normal', 'turbo-addons-elementor' ),
            ]
        );

        // Typography Control for Title
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_list_title_typography',
                'label'    => __( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-title',
            ]
        );

        $this->add_control(
            'trad_icon_list_title_color',
            [
                'label' => esc_html__( 'Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000',
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Background Control for Title
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name'     => 'trad_list_title_background',
                'label'    => __( 'Background', 'turbo-addons-elementor' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-icon-list-title',
            ]
        );

        // Box Shadow Control for Title
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'trad_list_title_box_shadow',
                'label'    => __( 'Box Shadow', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-title',
            ]
        );

        // Border Control for Title
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'trad_list_title_border',
                'label'    => __( 'Border', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-title',
            ]
        );

        // Margin Control for Title
        $this->add_responsive_control(
            'trad_list_title_margin',
            [
                'label'      => __( 'Margin', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding Control for Title
        $this->add_responsive_control(
            'trad_list_title_padding',
            [
                'label'      => __( 'Padding', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();
        //  Controls tab For Hover
        $this->start_controls_tab(
            'trad_icon_list_item_style_hover',
            [
                'label' => esc_html__( 'Hover', 'turbo-addons-elementor' ),
            ]
        ); 
        $this->add_control(
            'trad_icon_list_item_hover_transition_duration',
            [
                'label' => esc_html__('Hover Transition Duration', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    's' => [
                        'min' => 0,
                        'max' => 2,
                        'step' => 0.01,
                    ],
                ],
                'default' => [
                    'size' => 0.2,
                    'unit' => 's',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-title' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
                ],
            ]
        );

        // Typography Control for Title
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_list_title_hover_typography',
                'label'    => __( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-title',
            ]
        );

        $this->add_responsive_control(
            'trad_icon_list_title_hover_color',
            [
                'label' => esc_html__( 'Text Color', 'turbo-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000',
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Margin Control for Title
        $this->add_responsive_control(
            'trad_list_title_hover_margin',
            [
                'label'      => __( 'Margin', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 8,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding Control for Title
        $this->add_responsive_control(
            'trad_list_title_hover_padding',
            [
                'label'      => __( 'Padding', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        /**
         * Style Tab
         * ------------------------------ Prefix Serial Style ------------------------------
         *
         */
        $this->start_controls_section(
            'trad_list_item_style_serial_section', [
                'label' => esc_html__( 'Prefix Serial Style', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs( 'trad_icon_list_serial_style_tab' );

        //  Controls tab For Normal
        $this->start_controls_tab(
            'trad_icon_list_serial_style_normal',
            [
                'label' => esc_html__( 'Normal', 'turbo-addons-elementor' ),
            ]
        );

        // Add color control
        $this->add_control(
            'trad_icon_list_number_color',
            [
                'label'     => __( 'Number Color', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#000000', // Default color
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Add typography control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_icon_list_number_typography',
                'label'    => __( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-style-number',
            ]
        );

        // Add margin control
        $this->add_responsive_control(
            'trad_icon_list_number_margin',
            [
                'label'      => __( 'Margin', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-style-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Add padding control
        $this->add_responsive_control(
            'trad_icon_list_number_padding',
            [
                'label'      => __( 'Padding', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-style-number' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Add top control
        $this->add_responsive_control(
            'trad_icon_list_number_top',
            [
                'label'     => __( 'Top', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-number' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Add left control
        $this->add_responsive_control(
            'trad_icon_list_number_left',
            [
                'label'     => __( 'Left', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-number' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();
        //  Controls tab For Hover
        $this->start_controls_tab(
            'trad_icon_list_serial_style_hover',
            [
                'label' => esc_html__( 'Hover', 'turbo-addons-elementor' ),
            ]
        ); 
        $this->add_control(
            'trad_icon_list_serial_hover_transition_duration',
            [
                'label' => esc_html__('Hover Transition Duration', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    's' => [
                        'min' => 0,
                        'max' => 2,
                        'step' => 0.01,
                    ],
                ],
                'default' => [
                    'size' => 0.2,
                    'unit' => 's',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-number' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
                ],
            ]
        );

        // Add color control
        $this->add_control(
            'trad_icon_list_number_color_hover',
            [
                'label'     => __( 'Number Color', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#000000', // Default color
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Add typography control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'trad_icon_list_number_hover_typography',
                'label'    => __( 'Typography', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-number',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        /**
         * Style Tab
         * ------------------------------ Prefix icon Style ------------------------------
         *
         */
        $this->start_controls_section(
            'trad_list_item_style_icon_section', [
                'label' => esc_html__( 'Prefix Icon Style', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'trad_icon_list_style_tab' );

        //  Controls tab For Normal
        $this->start_controls_tab(
            'trad_icon_list_style_normal',
            [
                'label' => esc_html__( 'Normal', 'turbo-addons-elementor' ),
            ]
        ); 
        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 18, // Default size in px
                    'unit' => 'px', // Default unit
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon i' => 'font-size: {{SIZE}}{{UNIT}};', // Font Awesome or other font-based icons
                    '{{WRAPPER}} .elementor-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};', // SVG icons
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-icon i' => 'color: {{VALUE}};', // Font Awesome or other font-based icons
                    '{{WRAPPER}} .elementor-icon svg' => 'fill: {{VALUE}};', // SVG icons
                ],
            ]
        );

        // Background color control
        $this->add_control(
            'trad_icon_list_style_icon_bg_color',
            [
                'label'     => __( 'Background Color', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff', // Default background color
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_margin',
            [
                'label' => esc_html__('Icon Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label' => esc_html__('Icon Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-style-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Border control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'trad_icon_list_style_icon_border',
                'label'    => __( 'Border', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-style-icon',
            ]
        );

        // Border radius control
        $this->add_responsive_control(
            'trad_icon_list_style_icon_border_radius',
            [
                'label'      => __( 'Border Radius', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-style-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();
        //  Controls tab For Hover
        $this->start_controls_tab(
            'trad_icon_list_style_hover',
            [
                'label' => esc_html__( 'Hover', 'turbo-addons-elementor' ),
            ]
        ); 
        $this->add_control(
            'trad_icon_list_icon_hover_transition_duration',
            [
                'label' => esc_html__('Hover Transition Duration', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    's' => [
                        'min' => 0,
                        'max' => 2,
                        'step' => 0.01,
                    ],
                ],
                'default' => [
                    'size' => 0.2,
                    'unit' => 's',
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon i' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon svg' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-icon' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
                ],
            ]
        );
        $this->add_control(
            'icon_color_hover',
            [
                'label' => esc_html__('Icon Color on Hover', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'icon_size_hover',
            [
                'label' => esc_html__('Icon Size on Hover', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .trad-icon-list-content li:hover .elementor-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        

        // Background color control
        $this->add_control(
            'trad_icon_list_style_icon_bg_color_hover',
            [
                'label'     => __( 'Background Color', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff', // Default background color
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover  .trad-icon-list-style-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_margin_hover',
            [
                'label' => esc_html__('Icon Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'default' => [
                    'unit' => 'px',
                    'top' => 0,
                    'right' => 8,
                    'bottom' => 0,
                    'left' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        

        $this->add_responsive_control(
            'icon_padding_hover',
            [
                'label' => esc_html__('Icon Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Border control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'trad_icon_list_style_icon_border_hover',
                'label'    => __( 'Border', 'turbo-addons-elementor' ),
                'selector' => '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-icon',
            ]
        );

        // Border radius control
        $this->add_responsive_control(
            'trad_icon_list_style_icon_border_radius_hover',
            [
                'label'      => __( 'Border Radius', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'default'    => [
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-icon-list-content li:hover .trad-icon-list-style-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
    
        if ( !empty( $settings['list_items'] ) ) {
            ?>
            <div class="trad-icon-list-container">
                <ul class="trad-icon-list-content">
                    <?php foreach ( $settings['list_items'] as $item ) : ?>
                        <li>
                            <?php if ( !empty( $item['link']['url'] ) ) : ?>
                                <a href="<?php echo esc_url( $item['link']['url'] ); ?>" 
                                   target="<?php echo $item['link']['is_external'] ? '_blank' : '_self'; ?>"
                                   rel="<?php echo $item['link']['nofollow'] ? 'nofollow' : 'noopener'; ?>">
                            <?php endif; ?>
    
                            <?php 
                            // Check the list type and render accordingly
                            if ( $item['list_type'] === 'icon' && !empty( $item['icon']['value'] ) ) {
                                echo '<span class="trad-icon-list-style trad-icon-list-style-icon elementor-icon">';
                                \Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
                                echo '</span>';
                            } elseif ( $item['list_type'] === 'number' && !empty( $item['number'] ) ) {
                                echo '<span class="trad-icon-list-style trad-icon-list-style-number">' . esc_html( $item['number'] ) . '.</span>';
                            }
                            ?>
    
                            <span class="trad-icon-list-title"><?php echo esc_html( $item['title'] ); ?></span>
    
                            <?php if ( !empty( $item['link']['url'] ) ) : ?>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
        }
    }
    
}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Icon_List() );