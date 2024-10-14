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