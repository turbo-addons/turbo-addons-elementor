<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class TRAD_Info_Box extends Widget_Base {

    public function get_name() {
        return 'trad-info-box';
    }

    public function get_title() {
        return esc_html__('Infobox', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return [ 'turbo-addons' ]; 
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'icon_section',
            [
                'label' => esc_html__('Icon', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'turbo-addons-elementor'),
                'type' => Controls_Manager::ICON,
                'default' => 'fa fa-star',
            ]
        );

        $this->add_control(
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
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_margin',
            [
                'label' => esc_html__('Icon Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_padding',
            [
                'label' => esc_html__('Icon Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'heading_section',
            [
                'label' => esc_html__('Heading', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'heading',
            [
                'label' => esc_html__('Heading Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Infobox Heading', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Type your heading here', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => esc_html__('Heading Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-heading' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_margin',
            [
                'label' => esc_html__('Heading Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_padding',
            [
                'label' => esc_html__('Heading Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-heading' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'description_section',
            [
                'label' => esc_html__('Description', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('This is a short description of the infobox.', 'turbo-addons-elementor'),
                'placeholder' => esc_html__('Type your description here', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'description_margin',
            [
                'label' => esc_html__('Description Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'description_padding',
            [
                'label' => esc_html__('Description Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'button_section',
            [
                'label' => esc_html__('Button', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Click Me', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'button_url',
            [
                'label' => esc_html__('Button URL', 'turbo-addons-elementor'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'turbo-addons-elementor'),
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label' => esc_html__('Button Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_margin',
            [
                'label' => esc_html__('Button Margin', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_padding',
            [
                'label' => esc_html__('Button Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Style', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'padding',
            [
                'label' => esc_html__('Padding', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-info-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .trad-info-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Background Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-info-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'hover_effects_section',
            [
                'label' => esc_html__('Hover Effects', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'hover_background_color',
            [
                'label' => esc_html__('Hover Background Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:hover .trad-info-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_icon_color',
            [
                'label' => esc_html__('Hover Icon Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:hover .trad-infobox-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_heading_color',
            [
                'label' => esc_html__('Hover Heading Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:hover .trad-infobox-heading' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__('Button Hover Color', 'turbo-addons-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-infobox-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }


    protected function render() {
    $settings = $this->get_settings_for_display();
   
    ?>
    <div class="trad-info-box">
        <?php if ($settings['icon']) : ?>
            <i class="trad-infobox-icon <?php echo esc_attr($settings['icon']); ?>"
                style="
                        font-size: 
                        <?php echo esc_attr(!empty($settings['icon_size']['size']) ? $settings['icon_size']['size'] : '20'); ?>
                        <?php echo esc_attr(!empty($settings['icon_size']['unit']) ? $settings['icon_size']['unit'] : 'px'); ?>;
                        color: 
                        <?php echo esc_attr(!empty($settings['icon_color']) ? $settings['icon_color'] : '#000'); ?>;
                        margin: 
                        <?php echo esc_attr(!empty($settings['icon_margin']['top']) ? $settings['icon_margin']['top'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_margin']['right']) ? $settings['icon_margin']['right'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_margin']['bottom']) ? $settings['icon_margin']['bottom'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_margin']['left']) ? $settings['icon_margin']['left'] : '0'); ?>;
                        padding: 
                        <?php echo esc_attr(!empty($settings['icon_padding']['top']) ? $settings['icon_padding']['top'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_padding']['right']) ? $settings['icon_padding']['right'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_padding']['bottom']) ? $settings['icon_padding']['bottom'] : '0'); ?> 
                        <?php echo esc_attr(!empty($settings['icon_padding']['left']) ? $settings['icon_padding']['left'] : '0'); ?>;
                "></i>

        <?php endif; ?>

        <?php if ($settings['heading']) : ?>
            <h3 class="trad-infobox-heading"
            style="
                color: 
                <?php echo esc_attr(!empty($settings['heading_color']) ? $settings['heading_color'] : '#000'); ?>;
                margin: 
                <?php echo esc_attr(!empty($settings['heading_margin']['top']) ? $settings['heading_margin']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_margin']['right']) ? $settings['heading_margin']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_margin']['bottom']) ? $settings['heading_margin']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_margin']['left']) ? $settings['heading_margin']['left'] : '0'); ?>;
                padding: 
                <?php echo esc_attr(!empty($settings['heading_padding']['top']) ? $settings['heading_padding']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_padding']['right']) ? $settings['heading_padding']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_padding']['bottom']) ? $settings['heading_padding']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['heading_padding']['left']) ? $settings['heading_padding']['left'] : '0'); ?>;
            "
            >

                <?php echo esc_html($settings['heading']); ?>

                </h3>
        <?php endif; ?>

        <?php if ($settings['description']) : ?>
            <p class="trad-infobox-description"
            style="
                margin: 
                <?php echo esc_attr(!empty($settings['description_margin']['top']) ? $settings['description_margin']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_margin']['right']) ? $settings['description_margin']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_margin']['bottom']) ? $settings['description_margin']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_margin']['left']) ? $settings['description_margin']['left'] : '0'); ?>;
                
                padding: 
                <?php echo esc_attr(!empty($settings['description_padding']['top']) ? $settings['description_padding']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_padding']['right']) ? $settings['description_padding']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_padding']['bottom']) ? $settings['description_padding']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['description_padding']['left']) ? $settings['description_padding']['left'] : '0'); ?>;
            "

               ><?php echo esc_html($settings['description']); ?></p>
        <?php endif; ?>

        <?php if ($settings['button_text'] && $settings['button_url']['url']) : ?>
            <a class="trad-infobox-button"
               href="<?php echo esc_url($settings['button_url']['url']); ?>"
               <?php echo $settings['button_url']['is_external'] ? 'target="_blank"' : ''; ?>
               <?php echo $settings['button_url']['nofollow'] ? 'rel="nofollow"' : ''; ?>
              
               style="
                background-color: 
                <?php echo esc_attr(!empty($settings['button_color']) ? $settings['button_color'] : '#000'); ?>;

                margin: 
                <?php echo esc_attr(!empty($settings['button_margin']['top']) ? $settings['button_margin']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_margin']['right']) ? $settings['button_margin']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_margin']['bottom']) ? $settings['button_margin']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_margin']['left']) ? $settings['button_margin']['left'] : '0'); ?>;

                padding: 
                <?php echo esc_attr(!empty($settings['button_padding']['top']) ? $settings['button_padding']['top'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_padding']['right']) ? $settings['button_padding']['right'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_padding']['bottom']) ? $settings['button_padding']['bottom'] : '0'); ?> 
                <?php echo esc_attr(!empty($settings['button_padding']['left']) ? $settings['button_padding']['left'] : '0'); ?>;
            "
               
               >
                <?php echo esc_html($settings['button_text']); ?>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

}

// Register widget
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Info_Box() );


