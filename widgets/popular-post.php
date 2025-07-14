<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Plugin;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Image_Size;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}


// Only define once to avoid redeclaring if file is loaded multiple times.	
if ( ! function_exists( 'trad_set_post_views' ) ) {

	function trad_set_post_views( $postID ) {
		$count = (int) get_post_meta( $postID, 'trad_post_views_count', true );
		$count++;
		update_post_meta( $postID, 'trad_post_views_count', $count );
	}

	function trad_track_post_views() {
		if ( is_single() ) {
			global $post;
			if ( $post ) {
				trad_set_post_views( $post->ID );
			}
		}
	}
	add_action( 'wp_head', 'trad_track_post_views' );
}

class TRAD_Popular_Posts extends Widget_Base {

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
		return 'trad-popular-posts';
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
		return esc_html__( 'Popular Posts', 'turbo-addons-elementor' );
	}

	public function get_style_depends() {
        return ['trad-popular-post-style'];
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
		return 'eicon-post-list trad-icon';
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

		$this->start_controls_section(
			'section_query',
			[
				'label' => esc_html__( 'Basic', 'turbo-addons-elementor' ),
			]
		);

		$this->add_control(
			'heading_text',
			[
				'label'       => esc_html__( 'Heading Text', 'turbo-addons-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Popular Posts', 'turbo-addons-elementor' ),
				'title'       => esc_html__( 'Enter some text', 'turbo-addons-elementor' ),
				'placeholder' => esc_html__( 'Popular Posts', 'turbo-addons-elementor' ),
			]
		);

		$this->add_control(
			'posts_per_page',
			[
				'label'   => esc_html__( 'Number of Posts', 'turbo-addons-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 5,
				'options' => [
					1  => esc_html__( 'One', 'turbo-addons-elementor' ),
					2  => esc_html__( 'Two', 'turbo-addons-elementor' ),
					3  => esc_html__( 'Three', 'turbo-addons-elementor' ),
					4  => esc_html__( 'Four', 'turbo-addons-elementor' ),
					5  => esc_html__( 'Five', 'turbo-addons-elementor' ),
					6  => esc_html__( 'Six', 'turbo-addons-elementor' ),
					7  => esc_html__( 'Seven', 'turbo-addons-elementor' ),
					8  => esc_html__( 'Eight', 'turbo-addons-elementor' ),
					9  => esc_html__( 'Nine', 'turbo-addons-elementor' ),
					10 => esc_html__( 'Ten', 'turbo-addons-elementor' ),
					-1 => esc_html__( 'All', 'turbo-addons-elementor' ),
				],
			]
		);

		$this->end_controls_section();

		// -------------------------------style tab sections -------------------------------
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Box', 'turbo-addons-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'item_alignment',
			[
				'label' => esc_html__( 'Alignment', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'turbo-addons-elementor' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
						'icon' => 'eicon-text-align-center',
					],
					'flex-end' => [
						'title' => esc_html__( 'Right', 'turbo-addons-elementor' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'flex-start',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts' => 'display: flex; flex-direction: column; align-items: {{VALUE}};',
				],
			]
		);


		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'box_background',
				'label' => esc_html__( 'Background', 'turbo-addons-elementor' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .trad-popular-posts-wrapper',
			]
		);
		
		//box padding
		$this->add_responsive_control(		
			'box_padding',
			[
				'label' => esc_html__( 'Padding', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [		
					'{{WRAPPER}} .trad-popular-posts-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		//box border
		$this->add_group_control(	
			Group_Control_Border::get_type(),
			[
				'name' => 'box_border',
				'label' => esc_html__( 'Border', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-posts-wrapper',
			]
		);
		//box border radius
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],	
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		//box shadow	
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow',
				'label' => esc_html__( 'Box Shadow', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-posts-wrapper',
			]
		);
		$this->end_controls_section();

		// ------------------------------ typography-----------------------------
		$this->start_controls_section(
			'typography_section',
			[
				'label' => esc_html__( 'Typography', 'turbo-addons-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		// spacing //
		$this->add_responsive_control(
			'title_date_gap',
			[
				'label' => esc_html__( 'Title/Date Gap', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', '%' ],
				'range' => [
					'px' => [
						'min' => -20,
						'max' => 100,
					],
				],
				'default' => [
					'size' => 0,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .trad-popular-post-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'section_headaing',
			[
				'label' => esc_html__( 'Section Heading', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);
		//section heading typography
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'section_heading_typography',
				'label' => esc_html__( 'Typography', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-posts-wrapper h3',
			]
		);
		//heading color
		$this->add_control(
			'section_heading_color',
			[
				'label' => esc_html__( 'Heading Color', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts-wrapper h3' => 'color: {{VALUE}};',
				],
			]
		);
		//heading margine
		$this->add_responsive_control(
			'section_heading_margin',
			[
				'label' => esc_html__( 'Heading Margin', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts-wrapper h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'default' => [
					'bottom' => 10,
					'unit' => 'px',
				],	
			]
		);
		//------------post title-------------------

		$this->add_control(
			'post_title',
			[
				'label' => esc_html__( 'Post Title', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);
		//section heading typography
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'post_title_typography',
				'label' => esc_html__( 'Typography', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-post-title a',
			]
		);
		//title text color
		$this->add_control(
			'post_title_color',
			[
				'label' => esc_html__( 'Title Color', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .trad-popular-post-title a' => 'color: {{VALUE}};',
				],
			]
		);

		//-----------post date------------------
		$this->add_control(
			'post_date',
			[
				'label' => esc_html__( 'Post Date', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);
		//section heading typography
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'post_date_typography',
				'label' => esc_html__( 'Typography', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-post-date',
			]
		);
		//title text color
		$this->add_control(
			'post_title_color',
			[
				'label' => esc_html__( 'Title Color', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .trad-popular-post-date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();





		//----------------image style -------------------------------
		$this->start_controls_section(
			'section_image_style',
			[
				'label' => esc_html__( 'Image', 'turbo-addons-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		//image size
		$this->add_responsive_control(
			'image_size',
			[
				'label' => esc_html__( 'Size', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SLIDER, 
				'size_units' => [ 'px', 'em' , '%'], 	
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts-wrapper .trad-popular-post-thumb' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'default' => [
					'size' => 50,
					'unit' => 'px',
				],	
			]
		);
		//image border radius
		$this->add_responsive_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],	
				'selectors' => [
					'{{WRAPPER}} .trad-popular-posts-wrapper .trad-popular-post-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		//image border
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'image_border',
				'label' => esc_html__( 'Border', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .trad-popular-posts-wrapper .trad-popular-post-thumb',
			]
		);
		$this->end_controls_section();
		
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * Generates the final HTML on the frontend using settings from the editor.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	
	 
	protected function render() {

		$settings = $this->get_settings_for_display();
		$custom_text = ! empty( $settings['heading_text'] ) ? esc_html( $settings['heading_text'] ) : esc_html__( 'Popular Posts', 'turbo-addons-elementor' );
		$post_count = ! empty( $settings['posts_per_page'] ) ? (int) $settings['posts_per_page'] : 5;

		echo '<div class="trad-popular-posts-wrapper">';
		// Output heading
		echo '<h3>' . esc_html( $custom_text ) . '</h3>';

		// Query arguments to get popular posts
		$args = [
			'posts_per_page'      => $post_count,
			'post_status'         => 'publish',
			'orderby'             => 'meta_value_num',
			'meta_key'            => 'trad_post_views_count',
			'ignore_sticky_posts' => true,
		];

		$recent_posts = new WP_Query( $args );
		if ( $recent_posts->have_posts() ) {
			echo '<div class="trad-popular-posts">';	
			while ( $recent_posts->have_posts() ) {
				$recent_posts->the_post();
				$thumbnail = get_the_post_thumbnail( get_the_ID(), 'thumbnail', [ 'class' => 'trad-popular-post-thumb' ] );
				echo '<div class="trad-popular-post-item">';	
					//image
					echo '<a href="' . esc_url( get_permalink() ) . '">';
						if ( $thumbnail ) {
							echo $thumbnail;
						} else {
							echo '<img src="' . esc_url( plugins_url( '../assets/images/tard-default-image.png', __FILE__ ) ) . '" class="trad-popular-post-thumb" alt="No image" />';
						}
					echo '</a>';
					//content
					echo '<div>';
						//title
						echo '<div class="trad-popular-post-title">';
							echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
						echo '</div>';

						//date
						echo '<div class="trad-popular-post-meta">';
							echo '<span class="trad-popular-post-date">' . esc_html( get_the_date() ) . '</span>';
						echo '</div>';
					echo '</div>';

				echo '</div>';
			}
			echo '</div>';
		} else {
			echo '<p>' . esc_html__( 'No popular posts found.', 'turbo-addons-elementor' ) . '</p>';
		}
		echo '</div>';
	}
	
}

// Register widget
Plugin::instance()->widgets_manager->register_widget_type( new TRAD_Popular_Posts() );
