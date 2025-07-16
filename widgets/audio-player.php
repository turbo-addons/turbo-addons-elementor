<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Plugin;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Audio_Player extends Widget_Base {
    public function get_name() {
        return 'trad-audio-player';
    }

    public function get_title() {
        return esc_html__('Audio Player', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-play trad-icon'; // Choose an appropriate icon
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
			'description' => esc_html__( 'Get the widget and grow website with Turbo Addons Pro.', 'turbo-addons-elementor' ),
			'upgrade_url' => esc_url( 'https://turbo-addons.com/pricing/' ),
			'upgrade_text' => esc_html__( 'Upgrade Now', 'turbo-addons-elementor' ),
		];
	}

    public function get_style_depends() {
        return ['trad-audio-player-style', 'trad-audio-player-fix'];
    }
    public function get_script_depends() {
        return ['trad-audio-player-script', 'trad-audio-player-init'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'trad_audio_content_section',
            [
                'label' => esc_html__('Content', 'turbo-addons-elementor')
            ]
        );

        $this->add_control(
            'audio_source_type',
            [
                'label' => __('Source Type', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'upload',
                'options' => [
                    'upload' => __('Upload File', 'turbo-addons-elementor'),
                    'url' => __('External URL', 'turbo-addons-elementor'),
                ]
            ]
        );

        $this->add_control(
            'audio_upload',
            [
                'label' => __('Upload Audio File', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'media_type' => 'audio',
                'condition' => ['audio_source_type' => 'upload']
            ]
        );

        $this->add_control(
            'audio_url',
            [
                'label' => __('Audio URL', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'input_type' => 'url',
                'placeholder' => 'https://example.com/song.mp3',
                'condition' => ['audio_source_type' => 'url']
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'trad_audio_content_settings',
            [
                'label' => esc_html__('Settings', 'turbo-addons-elementor')
            ]
        );

        $this->add_control(
            'audio_autoplay',
            [
                'label' => __('Autoplay', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $this->add_control(
            'audio_loop',
            [
                'label' => __('Loop', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $this->add_control(
            'audio_muted',
            [
                'label' => __('Muted', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $this->add_control(
            'show_playpause',
            [
                'label' => __('Play/Pause Button', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_progress',
            [
                'label' => __('Progress Bar', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_current',
            [
                'label' => __('Current Time', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_duration',
            [
                'label' => __('Total Duration', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_volume',
            [
                'label' => __('Volume Control', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'start_volume',
            [
                'label' => __('Start Volume', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 0.7,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
            ]
        );

        $this->add_control(
            'volume_layout',
            [
                'label' => __('Volume Layout', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => __('Horizontal', 'turbo-addons-elementor'),
                    'vertical'   => __('Vertical', 'turbo-addons-elementor'),
                ],
                'condition' => [
                    'show_volume' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
        
        $this->start_controls_section(
            'trad_audio_content_icon',
            [
                'label' => esc_html__('Icons', 'turbo-addons-elementor')
            ]
        );
        
        $this->add_control('icon_play', [
            'label' => __('Play Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-play',
                'library' => 'fa-solid',
            ]
        ]);

        $this->add_control('icon_pause', [
            'label' => __('Pause Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-pause',
                'library' => 'fa-solid',
            ]
        ]);

        $this->add_control('icon_mute', [
            'label' => __('Unmute Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-volume-mute',
                'library' => 'fa-solid',
            ]
        ]);

        $this->add_control('icon_unmute', [
            'label' => __('Mute Icon', 'turbo-addons-elementor'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-volume-up',
                'library' => 'fa-solid',
            ]
        ]);

        $this->end_controls_section();
        
        $this->start_controls_section(
            'section_audio_style',
            [
                'label' => esc_html__( 'Box', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__container',
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'trad_box_audio_player_border',
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__container',
            ]
        );

        $this->add_control(
            'trad_box_audio_player_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control('trad_box_audio_player_padding', [
            'label' => __( 'Padding', 'turbo-addons-elementor' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'default' => [
                'top' => 30, // Default padding top
                'right' => 10, // Default padding right
                'bottom' => 10, // Default padding bottom
                'left' => 10, // Default padding left
            ],
            'selectors' => [
                '{{WRAPPER}} .trad-audio-container .mejs__container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
            ]
        ]);
        $this->end_controls_section();
        $this->start_controls_section(
            'trad_section_audio_icon_style',
            [
                'label' => esc_html__( 'Icon', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'trad_audio_button_font_size',
            [
                'label'      => esc_html__( 'Button Font Size', 'turbo-addons-elementor' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range'      => [
                    'px' => [ 'min' => 8, 'max' => 50 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__button > button' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'trad_audio_button_color',
            [
                'label'     => esc_html__( 'Color', 'turbo-addons-elementor' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trad-audio-container .mejs__button > button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'trad_section_audio_progress_style',
            [
                'label' => esc_html__( 'Progress Background', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'trad_section_audio_progress_style_tab' );

        $this->start_controls_tab(
        'trad_section_audio_progress_style_total_time',
            [
                'label' => esc_html__( 'Total Time', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_progress_total_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container  .mejs__time-total',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
        'trad_section_audio_progress_style_current_time',
            [
                'label' => esc_html__( 'Current Time', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_progress_current_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container  .mejs__time-current, .mejs__time-handle-content',
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
        'trad_section_audio_progress_style_load_time',
            [
                'label' => esc_html__( 'Load Time', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_progress_load_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container  .mejs__time-loaded',
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        $this->start_controls_section(
            'trad_section_audio_progress_handler_style',
            [
                'label' => esc_html__( 'Progress Handler', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_progress_total_background_handler',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__time-handle, {{WRAPPER}} .trad-audio-container .mejs__time-handle-content',
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'trad_section_audio_progress_style_total_time_border',
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__time-handle, {{WRAPPER}} .trad-audio-container .mejs__time-handle-content',
            ]
        );

        $this->add_control(
            'trad_section_audio_progress_style_total_time_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__time-handle, {{WRAPPER}} .trad-audio-container .mejs__time-handle-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // TOP offset
        $this->add_responsive_control(
            'trad_audio_time_handle_top_offset',
            [
                'label'      => esc_html__( 'Top', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range'      => [
                    'px' => [ 'min' => -50, 'max' => 50 ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => -4,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__time-handle, 
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle-content,
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle:hover, 
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle-content:hover' 
                    => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // LEFT offset
        $this->add_responsive_control(
            'trad_audio_time_handle_left_offset',
            [
                'label'      => esc_html__( 'Left', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range'      => [
                    'px' => [ 'min' => -50, 'max' => 50 ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => -4,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__time-handle, 
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle-content,
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle:hover, 
                    {{WRAPPER}} .trad-audio-container .mejs__time-handle-content:hover' 
                    => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'trad_section_audio_progress_bar_style',
            [
                'label' => esc_html__( 'Progress Bar', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'trad_section_audio_progress_bar_style_tab' );
        //  Controls tab For Normal
        $this->start_controls_tab(
        'trad_section_audio_progress_bar_style_tab_normal',
            [
                'label' => esc_html__( 'Progress', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_control(
                'trad_section_audio_progress_style_total_time_border_radius_progress',
                [
                    'label'      => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
                    'type'       => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors'  => [
                        '{{WRAPPER}} .trad-audio-container .mejs__time-total' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control(
                'trad_section_audio_progress_style_total_time_border_radius_progress_height',
                [
                    'label'      => esc_html__( 'Height', 'turbo-addons-elementor' ),
                    'type'       => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'vh', 'em' ],
                    'range'      => [
                        'px' => [ 'min' => 1,  'max' => 1000 ],
                        '%'  => [ 'min' => 1,   'max' => 100 ],
                        'vh' => [ 'min' => 1,  'max' => 100 ],
                    ],
                    'selectors'  => [
                        '{{WRAPPER}} .trad-audio-container .mejs__time-total' => 'height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control('trad_section_audio_progress_style_total_time_border_radius_progress_margin', [
                'label' => __( 'Margin', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-audio-container .mejs__time-total' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]);

            $this->add_responsive_control('trad_section_audio_progress_style_total_time_border_radius_progress_padding', [
                'label' => __( 'Padding', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .trad-audio-container .mejs__time-rail' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]);
            
        $this->end_controls_tab();

        //  Style tab For Hover
        $this->start_controls_tab(
        'trad_section_audio_progress_bar_style_tab_hover',
            [
                'label' => esc_html__( 'Hover', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_progress_total_background_hover',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__time-hovered',
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        $this->start_controls_section(
            'trad_section_audio_volume_style',
            [
                'label' => esc_html__( 'Volume', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'trad_section_audio_volume_style_tab' );

        $this->start_controls_tab(
        'trad_section_audio_volume_style_normal',
            [
                'label' => esc_html__( 'Total', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_total_volume_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__horizontal-volume-total',
            ]
        );

        $this->add_responsive_control(
            'trad_box_audio_player_total_volume_height',
            [
                'label'      => esc_html__( 'Height', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vh', 'em' ],
                'range'      => [
                    'px' => [ 'min' => 1,  'max' => 1000 ],
                    '%'  => [ 'min' => 1,   'max' => 100 ],
                    'vh' => [ 'min' => 1,  'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__horizontal-volume-total' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'trad_box_audio_player_total_volume_width',
            [
                'label'      => esc_html__( 'Width', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vh', 'em' ],
                'range'      => [
                    'px' => [ 'min' => 1,  'max' => 1000 ],
                    '%'  => [ 'min' => 1,   'max' => 100 ],
                    'vh' => [ 'min' => 1,  'max' => 100 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__horizontal-volume-total' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'trad_box_audio_player_total_volume_top',
            [
                'label'      => esc_html__( 'Top', 'turbo-addons-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range'      => [
                    'px' => [ 'min' => -50, 'max' => 50 ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .trad-audio-container .mejs__horizontal-volume-total' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
        'trad_section_audio_volume_style_current',
            [
                'label' => esc_html__( 'Current', 'turbo-addons-elementor-pro' ),
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'trad_box_audio_player_current_volume_background',
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .trad-audio-container .mejs__horizontal-volume-current',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

protected function render() {
    $settings = $this->get_settings_for_display();
    $audio_src = '';

    if ( 'upload' === $settings['audio_source_type'] && !empty($settings['audio_upload']['url']) ) {
        $audio_src = esc_url($settings['audio_upload']['url']);
    } elseif ( 'url' === $settings['audio_source_type'] && !empty($settings['audio_url']) ) {
        $audio_src = esc_url($settings['audio_url']);
    }

    $autoplay = !empty($settings['audio_autoplay']) ? 'autoplay' : '';
    $loop     = !empty($settings['audio_loop']) ? 'loop' : '';
    $muted    = !empty($settings['audio_muted']) ? 'muted' : '';

    $start_volume = isset($settings['start_volume']['size']) ? floatval($settings['start_volume']['size']) : 0.7;
    $data_volume_layout = !empty($settings['volume_layout']) ? esc_attr($settings['volume_layout']) : 'horizontal';

    $features = [];
    if ( !empty($settings['show_playpause']) ) $features[] = 'playpause';
    if ( !empty($settings['show_progress']) ) $features[] = 'progress';
    if ( !empty($settings['show_current']) ) $features[] = 'current';
    if ( !empty($settings['show_duration']) ) $features[] = 'duration';
    if ( !empty($settings['show_volume']) ) $features[] = 'volume';

    $features_attr = esc_attr( implode(',', $features) );

    $icon_play    = isset($settings['icon_play']['value']) ? esc_attr($settings['icon_play']['value']) : '';
    $icon_pause   = isset($settings['icon_pause']['value']) ? esc_attr($settings['icon_pause']['value']) : '';
    $icon_mute    = isset($settings['icon_mute']['value']) ? esc_attr($settings['icon_mute']['value']) : '';
    $icon_unmute  = isset($settings['icon_unmute']['value']) ? esc_attr($settings['icon_unmute']['value']) : '';

    if ( $audio_src ) {
        echo '<div class="trad-audio-container" 
        data-icon-play="' . $icon_play . '"
        data-icon-pause="' . $icon_pause . '"
        data-icon-mute="' . $icon_mute . '"
        data-icon-unmute="' . $icon_unmute . '">';
        echo '<audio class="trad-audio-player is-hidden" src="' . $audio_src . '" type="audio/mp3" controls preload="none" ' . $autoplay . ' ' . $loop . ' ' . $muted . ' data-features="' . $features_attr . '" data-volume="' . esc_attr($start_volume) . '" data-volume-layout="' . $data_volume_layout . '">';
        echo esc_html__('Your browser does not support the audio element.', 'turbo-addons-elementor');
        echo '</audio>';
        echo '</div>';
    }
}

}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Audio_Player() );