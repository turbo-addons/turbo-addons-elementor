<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Class TRAD_ContactInfo
 *
 * Elementor widget for displaying contact information.
 *
 * @since 1.0.0
 */
class TRAD_Team_Slider extends Widget_Base {

    public function get_name() {
        return 'team-slider';
    }

    public function get_title() {
        return __('Team Slider', 'text-domain');
    }

    public function get_icon() {
        return 'eicon-slides'; // Use appropriate Elementor icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Change to your desired category
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Team Members', 'text-domain'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'team_member_image',
            [
                'label' => __('Image', 'text-domain'),
                'type' => Controls_Manager::MEDIA,
                'default' => ['url' => ''],
            ]
        );

        $repeater->add_control(
            'team_member_name',
            [
                'label' => __('Name', 'text-domain'),
                'type' => Controls_Manager::TEXT,
                'default' => __('John Doe', 'text-domain'),
            ]
        );

        $repeater->add_control(
            'team_member_description',
            [
                'label' => __('Description', 'text-domain'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Team Member Description', 'text-domain'),
            ]
        );

        $repeater->add_control(
            'team_member_button_text',
            [
                'label' => __('Button Text', 'text-domain'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Read More', 'text-domain'),
            ]
        );

        $repeater->add_control(
            'team_member_button_link',
            [
                'label' => __('Button Link', 'text-domain'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'text-domain'),
            ]
        );

        $this->add_control(
            'team_members',
            [
                'label' => __('Team Members', 'text-domain'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [],
                'title_field' => '{{{ team_member_name }}}',
            ]
        );

        $this->end_controls_section();

        // Style controls can be added here if necessary
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $members = $settings['team_members'];

        if (!empty($members)) {
            echo '<div class="team-carousel">';

            foreach ($members as $member) {
                $image = wp_get_attachment_image($member['team_member_image']['id'], 'full');
                $name = esc_html($member['team_member_name']);
                $description = esc_html($member['team_member_description']);
                $button_text = esc_html($member['team_member_button_text']);
                $button_link = esc_url($member['team_member_button_link']['url']);
                
                echo '<div class="team-member">';
                echo $image;
                echo '<div class="team-info">';
                echo '<h3 class="team-title">' . $name . '</h3>';
                echo '<p class="team-description">' . $description . '</p>';
                echo '<a href="' . $button_link . '" class="team-button">' . $button_text . '</a>';
                echo '</div></div>';
            }

            echo '</div>';
        }
    }

    protected function _content_template() {
        ?>
        <#
        var members = settings.team_members;
        if (members.length) { #>
            <div class="team-carousel">
                <# for (var i = 0; i < members.length; i++) { #>
                    <div class="team-member">
                        <img src="{{ members[i].team_member_image.url }}" alt="{{ members[i].team_member_name }}">
                        <div class="team-info">
                            <h3 class="team-title">{{{ members[i].team_member_name }}}</h3>
                            <p class="team-description">{{{ members[i].team_member_description }}}</p>
                            <a href="{{ members[i].team_member_button_link.url }}" class="team-button">{{{ members[i].team_member_button_text }}}</a>
                        </div>
                    </div>
                <# } #>
            </div>
        <#
        } #>
        <?php
    }
}

// Register the widget with Elementor.
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Team_Slider() );
