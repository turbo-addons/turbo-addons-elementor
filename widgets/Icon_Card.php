<?php

namespace TurboAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;

if (!defined('ABSPATH')) exit;

class TRAD_Icon_Card extends Widget_Base {

    public function get_name() {
        return 'trad-icon-card';
    }

    public function get_title() {
        return esc_html__('Icon Card', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return ['turbo-addons'];
    }

    protected function register_controls() {
        // Icon Card Content Section
        $this->start_controls_section('icon_card_content', [
            'label' => esc_html__('Icon Card Content', 'turbo-addons-elementor'),
        ]);

        $this->add_control('title', [
            'label' => esc_html__('Title', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('Add The Title', 'turbo-addons-elementor'),
            'label_block' => true,
        ]);

        $this->add_control('description', [
            'label' => esc_html__('Description', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => esc_html__('The short description goes there', 'turbo-addons-elementor'),
        ]);

        $this->add_control('icon_type', [
            'label' => esc_html__('Icon Type', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'icon',
            'options' => [
                'icon' => esc_html__('Icon', 'turbo-addons-elementor'),
                'img' => esc_html__('Image', 'turbo-addons-elementor'),
            ],
        ]);

        $this->add_control('icon', [
            'label' => esc_html__('Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'condition' => ['icon_type' => 'icon'],
            'default' => ['value' => 'fas fa-star', 'library' => 'solid'],
        ]);

        $this->add_control('image', [
            'label' => esc_html__('Image', 'turbo-addons-elementor'),
            'type' => Controls_Manager::MEDIA,
            'condition' => ['icon_type' => 'img'],
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
        ]);

        $this->end_controls_section(); // End the icon control sections


        // Pricing Section
        $this->start_controls_section('pricing_content', [
            'label' => esc_html__('Pricing', 'turbo-addons-elementor'),
        ]);

        $this->add_control('pricing_text', [
            'label' => esc_html__('Pricing Text', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('Start from $99.00', 'turbo-addons-elementor'),
        ]);

        $this->add_control('pricing_icon_type', [
            'label' => esc_html__('Pricing Icon Type', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'icon',
            'options' => [
                'icon' => esc_html__('Icon', 'turbo-addons-elementor'),
                'img' => esc_html__('Image', 'turbo-addons-elementor'),
            ],
        ]);

        $this->add_control('pricing_icon', [
            'label' => esc_html__('Pricing Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'condition' => ['pricing_icon_type' => 'icon'],
        ]);

        $this->add_control('pricing_image', [
            'label' => esc_html__('Pricing Image', 'turbo-addons-elementor'),
            'type' => Controls_Manager::MEDIA,
            'condition' => ['pricing_icon_type' => 'img'],
        ]);

        $this->end_controls_section();  // end the pricing sections

        // Button Section
        $this->start_controls_section('button_content', [
            'label' => esc_html__('Link/Button', 'turbo-addons-elementor'),
        ]);

        $this->add_control('btn_show', [
            'label' => esc_html__('Show Button', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Show', 'turbo-addons-elementor'),
            'default' => 'yes',
        ]);

        $this->add_control('btn_text', [
            'label' => esc_html__('Button Text', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('Details', 'turbo-addons-elementor'),
        ]);

        $this->add_control('link', [
            'label' => esc_html__('Link', 'turbo-addons-elementor'),
            'type' => Controls_Manager::URL,
            'placeholder' => esc_html__('https://your-link.com', 'turbo-addons-elementor'),
            'show_external' => true,
        ]);

        $this->end_controls_section();

        // Style Controls


        // ----------------------------------------------------------------Container Style--------------------------
        $this->start_controls_section('container_style', [
            'label' => esc_html__('Container', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'container_background',
            'label' => esc_html__('Background', 'turbo-addons-elementor'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .trad-icon-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'container_border',
            'label' => esc_html__('Border', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'container_box_shadow',
            'label' => esc_html__('Box Shadow', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card',
        ]);

        $this->add_responsive_control('container_padding', [
            'label' => esc_html__('Padding', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('box_border_radious', [
            'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'range' => [
                    'px' => [ 'min' => 0, 'max' => 300, ],
                    '%' => [  'min' => 0,'max' => 100,  ],
                ],
            'default' => [ 'unit' => 'px','size' => 2,],
            'selectors' => [ '{{WRAPPER}} .trad-icon-card' => 'border-radius: {{SIZE}}{{UNIT}};', ],
        ]);

        $this->end_controls_section();

        // ---------------------------------------------------Title Style
        $this->start_controls_section('title_style', [
            'label' => esc_html__('Title', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('title_color', [
            'label' => esc_html__('Color', 'turbo-addons-elementor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .content h3' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card .content h3',
        ]);

        $this->add_responsive_control(
            'alignment',
            [
                'label' => esc_html__( 'Alignment', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::CHOOSE,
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
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .trad-icon-card-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control('title_padding', [
            'label' => esc_html__('Padding', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .content h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // Description Style
        $this->start_controls_section('description_style', [
            'label' => esc_html__('Description', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('description_color', [
            'label' => esc_html__('Color', 'turbo-addons-elementor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .content p' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'description_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card .content p',
        ]);

        $this->add_responsive_control('description_padding', [
            'label' => esc_html__('Padding', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .content p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
        
        // Pricing Style
        $this->start_controls_section('pricing_style', [
            'label' => esc_html__('Pricing', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('pricing_color', [
            'label' => esc_html__('Color', 'turbo-addons-elementor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .pricing' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'pricing_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card .pricing',
        ]);

        $this->add_responsive_control('pricing_padding', [
            'label' => esc_html__('Padding', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .pricing' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // -------------------------Button Style
        // -------------------------------------------------------------------
        $this->start_controls_section('button_style', [
            'label' => esc_html__('Button', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('button_color', [
            'label' => esc_html__('Text Color', 'turbo-addons-elementor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .trad-icon-card-button' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'button_background',
            'label' => esc_html__('Background', 'turbo-addons-elementor'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .trad-icon-card .trad-icon-card-button',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'button_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card .trad-icon-card-button',
        ]);

        $this->add_responsive_control('button_padding', [
            'label' => esc_html__('Padding', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .trad-icon-card-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('button_margin', [
            'label' => esc_html__('Margin', 'turbo-addons-elementor'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .trad-icon-card .trad-icon-card-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }



    protected function render() {
        $settings = $this->get_settings_for_display();

        echo '<div class="trad-icon-card">';

        // Main Icon/Image
        echo '<div class="icon">';
        if ($settings['icon_type'] === 'icon' && !empty($settings['icon']['value'])) {
            \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']);
        } elseif ($settings['icon_type'] === 'img' && !empty($settings['image']['url'])) {
            echo '<img src="' . esc_url($settings['image']['url']) . '" alt="">';
        }
        echo '</div>';

        // Content
        echo '<div class="content">';
        echo '<h3>' . esc_html($settings['trad-icon-card-title']) . '</h3>';
        echo '<p>' . esc_html($settings['description']) . '</p>';

        // Pricing Section
        echo '<div class="pricing">';
        echo '<span>' . esc_html($settings['pricing_text']) . '</span>';

        if ($settings['pricing_icon_type'] === 'icon' && !empty($settings['pricing_icon']['value'])) {
            \Elementor\Icons_Manager::render_icon($settings['pricing_icon'], ['aria-hidden' => 'true']);
        } elseif ($settings['pricing_icon_type'] === 'img' && !empty($settings['pricing_image']['url'])) {
            echo '<img src="' . esc_url($settings['pricing_image']['url']) . '" alt="">';
        }
        echo '</div>';

        // Button
        if ('yes' === $settings['btn_show'] && !empty($settings['btn_text'])) {
            echo '<a href="' . esc_url($settings['link']['url']) . '" class="trad-icon-card-button">' . esc_html($settings['btn_text']) . '</a>';
        }

    }

    public function get_style_depends() {
        return ['turbo-addons-global-style', 'turbo-icon-card-style'];
    }
}

\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \TurboAddons\Widgets\TRAD_Icon_Card());
