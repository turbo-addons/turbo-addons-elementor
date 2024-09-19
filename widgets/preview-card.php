<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class TRAD_Preview_Card_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'trad-preview-card';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Preview Card', 'turbo-addons-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-lightbox';
	}

	/**
	 * Get script dependencies.
	 *
	 * Retrieve the scripts the widget requires.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Widget scripts.
	 */
	public function get_script_depends() {
		return [
			'turbo-script'
		];
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'turbo-addons' ];
	}

	/**
	 * Register widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function _register_controls() {
		$this->trad_register_image_controls();
		$this->trad_register_content_controls();
		$this->trad_register_badge_controls();
		$this->trad_register_button_controls();
	}

	protected function trad_register_image_controls() {
		$this->start_controls_section(
			'image_section',
			[
				'label' => esc_html__( 'Image', 'turbo-addons-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'image',
			[
				'label'   => esc_html__( 'Choose Image', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'show_image_link',
			[
				'label'        => esc_html__( 'Show Image Link', 'turbo-addons-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'turbo-addons-elementor' ),
				'label_off'    => esc_html__( 'Hide', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'image_link',
			[
				'label'       => esc_html__( 'Image Link', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'turbo-addons-elementor' ),
				'show_external' => true,
				'default'     => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
				],
				'condition'   => [
					'show_image_link' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function trad_register_content_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'turbo-addons-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'card_title',
			[
				'label'       => esc_html__( 'Title', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Default title', 'turbo-addons-elementor' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Type your title here', 'turbo-addons-elementor' ),
			]
		);

		$this->add_control(
			'show_divider',
			[
				'label'        => esc_html__( 'Show Divider', 'turbo-addons-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'turbo-addons-elementor' ),
				'label_off'    => esc_html__( 'Hide', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'item_description',
			[
				'label'       => esc_html__( 'Description', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__( 'Default description', 'turbo-addons-elementor' ),
				'placeholder' => esc_html__( 'Type your description here', 'turbo-addons-elementor' ),
			]
		);

		$this->end_controls_section();
	}

	protected function trad_register_badge_controls() {
		$this->start_controls_section(
			'badge_section',
			[
				'label' => esc_html__( 'Badge', 'turbo-addons-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_top_badge',
			[
				'label'        => esc_html__( 'Show Top Badge', 'turbo-addons-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'turbo-addons-elementor' ),
				'label_off'    => esc_html__( 'Hide', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'top_badge_text',
			[
				'label'       => esc_html__( 'Top Badge Text', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'On Sale!', 'turbo-addons-elementor' ),
				'placeholder' => esc_html__( 'Type your text here', 'turbo-addons-elementor' ),
				'condition'   => [
					'show_top_badge' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_bottom_badge',
			[
				'label'        => esc_html__( 'Show Bottom Badge', 'turbo-addons-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'turbo-addons-elementor' ),
				'label_off'    => esc_html__( 'Hide', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'bottom_badge_text',
			[
				'label'       => esc_html__( 'Bottom Badge Text', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '$19.99', 'turbo-addons-elementor' ),
				'placeholder' => esc_html__( 'Type your text here', 'turbo-addons-elementor' ),
				'condition'   => [
					'show_bottom_badge' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function trad_register_button_controls() {
		$this->start_controls_section(
			'button_section',
			[
				'label' => esc_html__( 'Button', 'turbo-addons-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'button_link',
			[
				'label'       => esc_html__( 'Link', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'turbo-addons-elementor' ),
				'show_external' => true,
				'default'     => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
				],
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'       => esc_html__( 'Text', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Buy Now', 'turbo-addons-elementor' ),
				'placeholder' => esc_html__( 'Type your text here', 'turbo-addons-elementor' ),
			]
		);

		$this->end_controls_section();
	}



	protected function render() {
		$settings = $this->get_settings_for_display();

		// Handle target and nofollow attributes for image link
		$image_target = ! empty( $settings['image_link']['is_external'] ) ? ' target="_blank"' : '';
		$image_nofollow = ! empty( $settings['image_link']['nofollow'] ) ? ' rel="nofollow"' : '';

		// Handle target and nofollow attributes for button link
		$button_target = ! empty( $settings['button_link']['is_external'] ) ? ' target="_blank"' : '';
		$button_nofollow = ! empty( $settings['button_link']['nofollow'] ) ? ' rel="nofollow"' : '';

		$this->add_inline_editing_attributes( 'card_title', 'none' );
		$this->add_inline_editing_attributes( 'item_description', 'advanced' );

		?>
		<div class="trad-image-card">
			<div class="trad-image-wrapper">
				<div class="trad-image">
					<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="card_image">
					
					<?php if ( 'yes' === $settings['show_image_link'] ) : ?>
						<a href="<?php echo esc_url( $settings['image_link']['url'] ); ?>" <?php echo esc_attr( $image_target ); ?> <?php echo esc_attr( $image_nofollow ); ?>></a>
					<?php endif; ?>
					
					<?php if ( 'yes' === $settings['show_top_badge'] ) : ?>
						<span class="trad-top-price-badge trad-badge-blue"><?php echo esc_html( $settings['top_badge_text'] ); ?></span>
					<?php endif; ?>
					
				</div>
			</div>
			<div class="trad-preview-card-content">
				<div class="trad-preview-card-title">
					<h2 <?php echo esc_attr( $this->get_render_attribute_string( 'card_title' ) ); ?>><?php echo esc_html( $settings['card_title'] ); ?></h2>
				</div>

				<?php if ( 'yes' === $settings['show_divider'] ) : ?>
					<div class="trad-preview-card-divider"></div>
				<?php endif; ?>

				<div class="trad-preview-card-excerpt">
					<div <?php echo esc_attr( $this->get_render_attribute_string( 'item_description' ) ); ?>>
    					<?php echo wp_kses_post( $settings['item_description'] ); ?>
					</div>
				</div>

				<div class="trad-preview-card-readmore">
					<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" <?php echo esc_attr( $button_target ); ?> <?php echo esc_attr( $button_nofollow ); ?> class="button button-readmore"><?php echo esc_html( $settings['button_text'] ); ?></a>
					<?php if ( 'yes' === $settings['show_bottom_badge'] ) : ?>
						<span class="trad-bottom-price-badge trad-badge-blue"><?php echo esc_html( $settings['bottom_badge_text'] ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}

// Register widget
\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Preview_Card_Widget() );
