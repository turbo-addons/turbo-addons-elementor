<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class TRAD_Progress_Milestone extends Widget_Base {

    public function get_name() {
        return 'trad-progress-milestone';
    }

    public function get_title() {
        return esc_html__( 'Progress Milestones', 'turbo-addons-elementor' );
    }

    public function get_icon() {
        return 'eicon-skill-bar';
    }

    public function get_categories() {
        return [ 'turbo-addons' ];
    }

    public function _register_controls() {
        $this->start_controls_section(
            'progress_bar_section',
            [
                'label' => esc_html__( 'Progress Bar', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'milestones',
            [
                'label' => esc_html__( 'Milestones', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'milestone_title',
                        'label' => esc_html__( 'Title', 'turbo-addons-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => esc_html__( 'Milestone Title', 'turbo-addons-elementor' ),
                    ],
                    [
                        'name' => 'milestone_value',
                        'label' => esc_html__( 'Progress Value (%)', 'turbo-addons-elementor' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ '%' ],
                        'range' => [
                            '%' => [
                                'min' => 0,
                                'max' => 100,
                            ],
                        ],
                        'default' => [
                            'unit' => '%',
                            'size' => 50,
                        ],
                    ],
                    [
                        'name' => 'milestone_color',
                        'label' => esc_html__( 'Progress Bar Color', 'turbo-addons-elementor' ),
                        'type' => Controls_Manager::COLOR,
                        'default' => '#00bfff',
                    ],
                    [
                        'name' => 'milestone_icon',
                        'label' => esc_html__( 'Icon', 'turbo-addons-elementor' ),
                        'type' => Controls_Manager::ICONS,
                        'default' => [
                            'value' => 'fas fa-info-circle',
                            'library' => 'fa-solid',
                        ],
                    ],
                    // [
                    //     'name' => 'milestone_icon_size',
                    //     'label' => esc_html__( 'Icon Size', 'turbo-addons-elementor' ),
                    //     'type' => Controls_Manager::SLIDER,
                    //     'size_units' => [ 'px' ],
                    //     'range' => [
                    //         'px' => [
                    //             'min' => 10,
                    //             'max' => 100,
                    //         ],
                    //     ],
                    //     'default' => [
                    //         'unit' => 'px',
                    //         'size' => 40,
                    //     ],
                    // ],
                    [
                        'name' => 'milestone_description',
                        'label' => esc_html__( 'Description', 'turbo-addons-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => esc_html__( 'Description goes here.', 'turbo-addons-elementor' ),
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ milestone_title }}}',
            ]
        );

        $this->end_controls_section();

        // General Style Controls
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'General Style', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'progress_text_color',
            [
                'label' => esc_html__( 'Progress Text Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .trad-progress-milestone-value' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    
   protected function render() {
    $settings = $this->get_settings_for_display();

    // Ensure the milestones array exists and is valid
    if ( ! isset( $settings['milestones'] ) || ! is_array( $settings['milestones'] ) ) {
        return;
    }

    ?>
    <div class="trad-progress-milestone-container">
        <?php foreach ( $settings['milestones'] as $index => $milestone ) :

            // Sanitize and validate data before output
            $milestone_title = isset( $milestone['milestone_title'] ) ? sanitize_text_field( $milestone['milestone_title'] ) : '';
            $milestone_value = isset( $milestone['milestone_value']['size'] ) ? absint( $milestone['milestone_value']['size'] ) : 0;
            $milestone_color = isset( $milestone['milestone_color'] ) ? sanitize_hex_color( $milestone['milestone_color'] ) : '#00bfff';
            $milestone_icon_size = isset( $milestone['milestone_icon_size']['size'] ) ? absint( $milestone['milestone_icon_size']['size'] ) : 40;
            $milestone_description = isset( $milestone['milestone_description'] ) ? wp_kses_post( $milestone['milestone_description'] ) : '';

            ?>
            <div class="trad-progress-milestone">
                <div class="trad-progress-milestone-title">
                    <?php echo esc_html( $milestone_title ); ?>
                </div>
                <div class="trad-progress-milestone-description-icon" style="display: flex; align-items: center;">
                    <?php if ( ! empty( $milestone['milestone_icon']['value'] ) ) : ?>
                        <span class="trad-progress-milestone-icon elementor-icon" style="font-size: <?php echo esc_attr( $milestone_icon_size ); ?>px;">
                            <?php Icons_Manager::render_icon( $milestone['milestone_icon'], [ 'aria-hidden' => 'true', 'class' => 'trad-progress-milestone-icon' ] ); ?>
                        </span>
                    <?php endif; ?>
                    <div class="trad-progress-milestone-info">
                        <?php echo esc_html( $milestone_description ); ?>
                    </div>
                </div>
                <div class="trad-progress-milestone-progress-bar">
                    <div class="trad-progress-milestone-progress" style="width: <?php echo esc_attr( $milestone_value ); ?>%; background-color: <?php echo esc_attr( $milestone_color ); ?>;">
                        <span class="trad-progress-milestone-value"><?php echo esc_html( $milestone_value ); ?>%</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}
   
}

// Register widget
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Progress_Milestone() );
