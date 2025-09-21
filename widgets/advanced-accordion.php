<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Advanced_Accordion extends Widget_Base {

    public function get_name() {
        return 'advanced-accordion';
    }

    public function get_title() {
        return esc_html__( 'Advanced Accordion', 'turbo-addons-elementor' );
    }

    public function get_icon() {
        return 'eicon-accordion trad-icon';
    }

    public function get_categories() {
        return [ 'turbo-addons' ];
    }

    public function get_style_depends() {
        return [ 'trad-advanced-accordion-style' ];
    }

    public function get_script_depends() {
        return [ 'trad-advanced-accordion-script' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
        'trad_accordion_content',
        [
            'label' => esc_html__( 'Accordion Items', 'turbo-addons-elementor' ),
        ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'trad_accordion_title',
            [
                'label'   => esc_html__( 'Title', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__( 'Accordion Title', 'turbo-addons-elementor' ),
            ]
        );

        $repeater->add_control(
            'trad_accordion_content_type',
            [
                'label'   => esc_html__( 'Content Type', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'text'      => esc_html__( 'Text (WYSIWYG)', 'turbo-addons-elementor' ),
                    'shortcode' => esc_html__( 'Shortcode', 'turbo-addons-elementor' ),
                    'template'  => esc_html__( 'Insert Template', 'turbo-addons-elementor' ),
                ],
                'default' => 'text',
            ]
        );

        $repeater->add_control(
            'trad_accordion_text',
            [
                'label'     => esc_html__( 'Text Content', 'turbo-addons-elementor' ),
                'type'      => Controls_Manager::WYSIWYG,
                'default'   => esc_html__( 'Accordion content goes here.', 'turbo-addons-elementor' ),
                'condition' => [ 'trad_accordion_content_type' => 'text' ],
            ]
        );

        $repeater->add_control(
            'trad_accordion_shortcode',
            [
                'label'       => esc_html__( 'Shortcode', 'turbo-addons-elementor' ),
                'type'        => Controls_Manager::TEXTAREA,
                'placeholder' => '[shortcode]',
                'condition'   => [ 'trad_accordion_content_type' => 'shortcode' ],
            ]
        );

        // Load Elementor saved templates
        $templates = [];
        $source = \Elementor\Plugin::instance()->templates_manager->get_source( 'local' );
        if ( $source ) {
            foreach ( $source->get_items() as $template ) {
                $templates[ $template['template_id'] ] = $template['title'];
            }
        }

        $repeater->add_control(
            'trad_accordion_template',
            [
                'label'     => esc_html__( 'Choose Template', 'turbo-addons-elementor' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => $templates,
                'condition' => [ 'trad_accordion_content_type' => 'template' ],
            ]
        );

        $repeater->add_control(
            'trad_accordion_open',
            [
                'label'        => esc_html__( 'Open by Default?', 'turbo-addons-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'turbo-addons-elementor' ),
                'label_off'    => esc_html__( 'No', 'turbo-addons-elementor' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'trad_accordion_items',
            [
                'label'       => esc_html__( 'Accordion Items', 'turbo-addons-elementor' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'trad_accordion_title'         => esc_html__( 'What is A2RP?', 'turbo-addons-elementor' ),
                        'trad_accordion_content_type'  => 'text',
                        'trad_accordion_text'          => esc_html__( 'A2RP is a tag series of creative projects by Ashish Ranjan.', 'turbo-addons-elementor' ),
                        'trad_accordion_open'          => '',
                    ],
                    [
                        'trad_accordion_title'         => esc_html__( 'How do I use this FAQ?', 'turbo-addons-elementor' ),
                        'trad_accordion_content_type'  => 'text',
                        'trad_accordion_text'          => esc_html__( 'Click any question to toggle the answer. Easy and smooth!', 'turbo-addons-elementor' ),
                        'trad_accordion_open'          => '',
                    ],
                ],
                'title_field' => '{{{ trad_accordion_title }}}',
            ]
        );

        $this->end_controls_section();

        
       $this->start_controls_section(
            'trad_accordion_icons_section',
            [
                'label' => esc_html__( 'Accordion Icons', 'turbo-addons-elementor' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'trad_accordion_icon_closed',
            [
                'label'   => esc_html__( 'Closed Icon', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'eicon-plus',
                    'library' => 'elementor',
                ],
            ]
        );

        $this->add_control(
            'trad_accordion_icon_open',
            [
                'label'   => esc_html__( 'Open Icon', 'turbo-addons-elementor' ),
                'type'    => Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'eicon-minus',
                    'library' => 'elementor',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( empty( $settings['trad_accordion_items'] ) ) {
            return;
        }
        ?>
        <div class="trad-advance-accordion">
           <?php foreach ( $settings['trad_accordion_items'] as $item ) :
    $is_open    = ( 'yes' === $item['trad_accordion_open'] );
    $open_class = $is_open ? ' trad-open' : '';
?>
    <div class="trad-advance-accordion-item<?php echo esc_attr( $open_class ); ?>">
        <div class="trad-advance-accordion-title">
            <span class="trad-advance-accordion-label"><?php echo esc_html( $item['trad_accordion_title'] ); ?></span>
            
            <span class="trad-advance-accordion-icon">
                <?php if ( ! empty( $settings['trad_accordion_icon_closed']['value'] ) ) : ?>
                    <span class="trad-icon-closed">
                        <?php \Elementor\Icons_Manager::render_icon( $settings['trad_accordion_icon_closed'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( ! empty( $settings['trad_accordion_icon_open']['value'] ) ) : ?>
                    <span class="trad-icon-open">
                        <?php \Elementor\Icons_Manager::render_icon( $settings['trad_accordion_icon_open'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                <?php endif; ?>
            </span>
        </div>

        <?php
        // decide content based on type
        ob_start();
        if ( 'text' === $item['trad_accordion_content_type'] ) {
            echo wp_kses_post( $item['trad_accordion_text'] );
        } elseif ( 'shortcode' === $item['trad_accordion_content_type'] ) {
            echo do_shortcode( $item['trad_accordion_shortcode'] );
        } elseif ( 'template' === $item['trad_accordion_content_type'] && ! empty( $item['trad_accordion_template'] ) ) {
            echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $item['trad_accordion_template'] );
        }
        $content_html = ob_get_clean();

        // calculate inline style for open
        $inline_style = '';
        if ( $is_open ) {
            $inline_style = 'style="max-height:9999px;"'; // ensures visible in editor/initial load
        }
        ?>
        
        <div class="trad-advanceaccordion-content" <?php echo $inline_style; ?>>
            <?php echo $content_html; ?>
        </div>
    </div>
<?php endforeach; ?>

        </div>
        <?php
    }
}

// Register the widget with Elementor.
// Plugin::instance()->widgets_manager->register_widget_type( new Advanced_Accordion() );

add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    $widgets_manager->register( new Advanced_Accordion() );
} );