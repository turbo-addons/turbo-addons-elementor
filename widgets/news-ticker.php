<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use \Elementor\Icons_Manager;
use \Elementor\Repeater;

use Elementor\Utils;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_News_Ticker extends Widget_Base {
    public function get_name() {
        return 'trad-news-ticker';
    }

    public function get_title() {
        return esc_html__('News Ticker', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-posts-ticker trad-icon'; // Choose an appropriate icon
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

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('News Ticker Content', 'your-plugin'),
            ]
        );

        // Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'date',
            [
                'label' => esc_html__('Date', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => date('F j, Y'),
            ]
        );

        $repeater->add_control(
            'prefix',
            [
                'label' => esc_html__('Prefix (e.g. BBC)', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'BBC: News',
            ]
        );

        $repeater->add_control(
            'heading',
            [
                'label' => esc_html__('Headline', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Breaking News Headline goes here...',
            ]
        );

        $repeater->add_control(
            'url',
            [
                'label' => esc_html__('URL', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->add_control(
            'news_items',
            [
                'label' => esc_html__('News Items', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [],
            ]
        );

        // Effect Control
        $this->add_control(
            'effect',
            [
                'label' => esc_html__('Animation Effect', 'your-plugin'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'scroll',
                'options' => [
                    'scroll' => 'Scroll',
                    'fade' => 'Fade',
                    'typewriter' => 'Typewriter',
                ],
            ]
        );

        $this->end_controls_section();
    }

    //hi
    protected function render() {
        $settings = $this->get_settings_for_display();
        $effect = esc_js($settings['effect']);
        $news_data = [];

        if (!empty($settings['news_items']) && is_array($settings['news_items'])) {
            foreach ($settings['news_items'] as $item) {
                $news_data[] = [
                    'date'    => $item['date'],
                    'prefix'  => $item['prefix'],
                    'heading' => $item['heading'],
                    'url'     => $item['url']['url'] ?? '#',
                ];
            }
        }

        if (!empty($news_data)) :
            $id = 'ta-news-ticker-' . esc_attr($this->get_id());
            ?>
            <div class="ta-news-ticker-wrapper">
                <div class="ta-news-ticker-init" id="<?php echo $id; ?>"></div>
                <script type="text/javascript">
                    (function () {
                        window.taNewsTickers = window.taNewsTickers || [];
                        window.taNewsTickers.push({
                            id: "<?php echo $id; ?>",
                            effect: "<?php echo esc_attr($effect); ?>",
                            data: <?php echo wp_json_encode($news_data); ?>
                        });

                        jQuery(document).ready(function ($) {
                            const $el = $("#" + "<?php echo $id; ?>");

                            if ($el.length && typeof $el.easyNewsTicker === 'function' && !$el.data('initialized')) {
                                $el.data('initialized', true);
                                $el.easyNewsTicker({
                                    animation: {
                                        effect: "<?php echo esc_attr($effect); ?>",
                                        easing: "easeInOutExpo",
                                        duration: 1000
                                    },
                                    data: <?php echo wp_json_encode($news_data); ?>
                                });

                                // ✅ If effect is scroll, hide navigation
                                if ("<?php echo esc_attr($effect); ?>" === "scroll") {
                                    const $nav = $el.closest('.ta-news-ticker-wrapper').find('.ent_navigation');
                                    if ($nav.length) {
                                        $nav.hide();
                                    }
                                }
                            }
                        });
                    })();
                </script>
            </div>
            <?php
        else :
            echo '<p style="color:red;">No news items added. Please add some headlines in the widget.</p>';
        endif;
    }




}
// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type( new Trad_News_Ticker() );