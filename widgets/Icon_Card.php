<?php

namespace TurboAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Utils;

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
    
        $this->add_control('icon_type', [
            'label' => esc_html__('Icon Type', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'icon',
            'options' => [
                'icon' => esc_html__('Icon', 'turbo-addons-elementor'),
                'img' => esc_html__('Image', 'turbo-addons-elementor'),
            ],
        ]);
    
        $this->add_control('card-icon', [
            'label' => esc_html__('Choose Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-info-circle',
                'library' => 'fa-solid',
            ],
            'condition' => ['icon_type' => 'icon'],
        ]);
    
        $this->add_control('card-image', [
            'label' => esc_html__('Upload Image', 'turbo-addons-elementor'),
            'type' => Controls_Manager::MEDIA,
            'default' => ['url' => Utils::get_placeholder_image_src()],
            'condition' => ['icon_type' => 'img'],
        ]);
    
        $this->add_control('title', [
            'label' => esc_html__('Title', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('Card Title', 'turbo-addons-elementor'),
            'label_block' => true,
        ]);
    
        $this->add_control('description', [
            'label' => esc_html__('Description', 'turbo-addons-elementor'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => esc_html__('The short description goes here.', 'turbo-addons-elementor'),
        ]);
    
        $this->end_controls_section();
    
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
    
        $this->end_controls_section();
    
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
    
        // Container Style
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
    
        $this->add_responsive_control('box_border_radius', [
            'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => ['min' => 0, 'max' => 300],
                '%' => ['min' => 0, 'max' => 100],
            ],
            'default' => ['unit' => 'px', 'size' => 2],
            'selectors' => ['{{WRAPPER}} .trad-icon-card' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);
    
        $this->end_controls_section();
    
        // Icon and Image Style
        $this->start_controls_section('icon_image_style', [
            'label' => esc_html__('Icon & Image', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
    
        $this->add_responsive_control('icon_image_size', [
            'label' => esc_html__('Size', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => ['min' => 10, 'max' => 200],
            ],
            'default' => ['unit' => 'px', 'size' => 50],
            'selectors' => [
                '{{WRAPPER}} .trad-icon-card-icon-wrapper' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
        ]);
    
        $this->end_controls_section();
    
        // Title Style
        $this->start_controls_section('title_style', [
            'label' => esc_html__('Title', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
    
        $this->add_control('title_color', [
            'label' => esc_html__('Color', 'turbo-addons-elementor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .trad-icon-card-title' => 'color: {{VALUE}};'],
        ]);
    
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card-title',
        ]);
    
        $this->add_responsive_control('title_alignment', [
            'label' => esc_html__('Alignment', 'turbo-addons-elementor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => esc_html__('Left', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => esc_html__('Center', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => esc_html__('Right', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-right',
                ],
            ],
            'default' => 'left',
            'selectors' => ['{{WRAPPER}} .trad-icon-card-title' => 'text-align: {{VALUE}};'],
        ]);
    
        $this->end_controls_section();
    
        // Description Style
        $this->start_controls_section('description_style', [
            'label' => esc_html__('Description', 'turbo-addons-elementor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);
    
        $this->add_control('description_alignment', [
            'label' => esc_html__('Alignment', 'turbo-addons-elementor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => esc_html__('Left', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => esc_html__('Center', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => esc_html__('Right', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-right',
                ],
            ],
            'default' => 'left',
            'selectors' => ['{{WRAPPER}} .trad-icon-card-description' => 'text-align: {{VALUE}};'],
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
            'selectors' => ['{{WRAPPER}} .trad-icon-card-pricing' => 'color: {{VALUE}};'],
        ]);
    
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'pricing_typography',
            'label' => esc_html__('Typography', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card-pricing',
        ]);
    
        $this->add_responsive_control('pricing_alignment', [
            'label' => esc_html__('Alignment', 'turbo-addons-elementor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => esc_html__('Left', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => esc_html__('Center', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => esc_html__('Right', 'turbo-addons-elementor'),
                    'icon' => 'eicon-text-align-right',
                ],
            ],
            'default' => 'left',
            'selectors' => ['{{WRAPPER}} .trad-icon-card-pricing' => 'text-align: {{VALUE}};'],
        ]);
    
        $this->add_responsive_control('pricing_spacing', [
            'label' => esc_html__('Spacing', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => ['min' => 0, 'max' => 50],
            ],
            'selectors' => ['{{WRAPPER}} .trad-icon-card-pricing' => 'margin-bottom: {{SIZE}}{{UNIT}};'],
        ]);
    
        $this->end_controls_section();
    
        // Button Style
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
    
        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'button_border',
            'label' => esc_html__('Border', 'turbo-addons-elementor'),
            'selector' => '{{WRAPPER}} .trad-icon-card .trad-icon-card-button',
        ]);
    
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'button_box_shadow',
            'label' => esc_html__('Box Shadow', 'turbo-addons-elementor'),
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
    
        $this->add_control('button_border_radius', [
            'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .trad-icon-card .trad-icon-card-button' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);
    
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
    
        <div class="trad-icon-card">
            <!-- Icon or Image Rendering -->
            <?php if (isset($settings['icon_type']) && $settings['icon_type'] === 'icon' && !empty($settings['card-icon']['value'])) : ?>
                <div class="trad-icon-card-icon-wrapper" style="font-size: <?php echo esc_attr($settings['icon_image_size']['size'] ?? '50'); ?>px;">
                    <div class="elementor-icon trad-icon-card-icon">
                        <?php
                        if (class_exists('\Elementor\Icons_Manager')) {
                            \Elementor\Icons_Manager::render_icon($settings['card-icon'], ['aria-hidden' => 'true']);
                        }
                        ?>
                    </div>
                </div>
            <?php elseif (isset($settings['icon_type']) && $settings['icon_type'] === 'img' && !empty($settings['card-image']['url'])) : ?>
                <div class="trad-icon-card-icon-wrapper" style="width: <?php echo esc_attr($settings['icon_image_size']['size'] ?? '50'); ?>px; height: <?php echo esc_attr($settings['icon_image_size']['size'] ?? '50'); ?>px;">
                    <div class="trad-icon-card-icon">
                        <img src="<?php echo esc_url($settings['card-image']['url']); ?>" alt="<?php echo esc_attr($settings['title'] ?? 'Icon'); ?>" style="width: 100%; height: 100%;">
                    </div>
                </div>
            <?php endif; ?>
    
            <!-- Title Rendering -->
            <?php if (!empty($settings['title'])) : ?>
                <h3 class="trad-icon-card-title" style="text-align: <?php echo esc_attr($settings['title_alignment'] ?? 'left'); ?>;">
                    <?php echo esc_html($settings['title']); ?>
                </h3>
            <?php endif; ?>
    
            <!-- Description Rendering -->
            <?php if (!empty($settings['description'])) : ?>
                <p class="trad-icon-card-description" style="text-align: <?php echo esc_attr($settings['description_alignment'] ?? 'left'); ?>;">
                    <?php echo esc_html($settings['description']); ?>
                </p>
            <?php endif; ?>
    
            <!-- Pricing Rendering -->
            <?php if (!empty($settings['pricing_text'])) : ?>
                <div class="trad-icon-card-pricing" style="text-align: <?php echo esc_attr($settings['pricing_alignment'] ?? 'left'); ?>; margin-bottom: <?php echo esc_attr($settings['pricing_spacing']['size'] ?? '0'); ?>px;">
                    <?php if (isset($settings['pricing_icon_type']) && $settings['pricing_icon_type'] === 'icon' && !empty($settings['pricing_icon']['value'])) : ?>
                        <span class="trad-pricing-icon" style="font-size: <?php echo esc_attr($settings['icon_image_size']['size'] ?? '16'); ?>px;">
                            <?php
                            if (class_exists('\Elementor\Icons_Manager')) {
                                \Elementor\Icons_Manager::render_icon($settings['pricing_icon'], ['aria-hidden' => 'true']);
                            }
                            ?>
                        </span>
                    <?php elseif (isset($settings['pricing_icon_type']) && $settings['pricing_icon_type'] === 'img' && !empty($settings['pricing_image']['url'])) : ?>
                        <span class="trad-pricing-icon">
                            <img src="<?php echo esc_url($settings['pricing_image']['url']); ?>" alt="<?php echo esc_attr($settings['pricing_text']); ?>" style="width: <?php echo esc_attr($settings['icon_image_size']['size'] ?? '16'); ?>px; height: auto;">
                        </span>
                    <?php endif; ?>
                    <?php echo esc_html($settings['pricing_text']); ?>
                </div>
            <?php endif; ?>
    
            <!-- Button Rendering -->
            <?php if (!empty($settings['btn_show']) && $settings['btn_show'] === 'yes' && !empty($settings['btn_text']) && !empty($settings['link']['url'])) : ?>
                <div class="trad-icon-card-button-wrapper">
                    <a class="trad-icon-card-button" href="<?php echo esc_url($settings['link']['url']); ?>"
                       <?php if (!empty($settings['link']['is_external'])) : ?>target="_blank"<?php endif; ?>
                       <?php if (!empty($settings['link']['nofollow'])) : ?>rel="nofollow"<?php endif; ?>
                       style="
                           color: <?php echo esc_attr($settings['button_color']); ?>;
                           background: <?php echo esc_attr($settings['button_background']); ?>;
                           border-radius: <?php echo esc_attr($settings['button_border_radius']['size'] ?? '0'); ?>px;
                       ">
                        <?php echo esc_html($settings['btn_text']); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    
        <?php
    }

}

\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \TurboAddons\Widgets\TRAD_Icon_Card());
