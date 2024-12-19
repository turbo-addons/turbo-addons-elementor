<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Google_Event_Calender extends Widget_Base {
    public function get_name() {
        return 'trad-google-event-calender';
    }

    public function get_title() {
        return esc_html__('Google Event Calender', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-calendar'; // Choose an appropriate icon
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
			'description' => esc_html__( 'Get the widget and grow website with Elementor Pro.', 'turbo-addons-elementor' ),
			'upgrade_url' => esc_url( 'https://turbo-addons.com/pricing/' ),
			'upgrade_text' => esc_html__( 'Upgrade Now', 'turbo-addons-elementor' ),
		];
	}

    protected function register_controls() {
        $this->start_controls_section(
            'calendar_settings',
            [
                'label' => __('Calendar Settings', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'api_key',
            [
                'label' => __('Google API Key', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => __('Enter your Google API Key', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'calendar_id',
            [
                'label' => __('Calendar ID', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => __('Enter your Google Calendar ID', 'turbo-addons-elementor'),
            ]
        );

        $this->add_control(
            'event_limit',
            [
                'label' => __('Number of Events', 'turbo-addons-elementor'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $api_key = esc_attr($settings['api_key']);
        $calendar_id = esc_attr($settings['calendar_id']);
        $event_limit = intval($settings['event_limit']);
        ?>
        <div id="trad-google-calendar-widget" 
             data-api-key="<?php echo $api_key; ?>" 
             data-calendar-id="<?php echo $calendar_id; ?>" 
             data-event-limit="<?php echo $event_limit; ?>">
            <p>Loading events...</p>
        </div>
        <?php
    }

}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_Google_Event_Calender() );