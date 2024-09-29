<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class TRAD_Share_Buttons extends Widget_Base {

	public function get_name() {
		return 'trad-share-button';
	}

	public function get_title() {
		return esc_html__( 'Turbo Share Buttons', 'turbo-addons-elementor' );
	}

	public function get_categories() {
		return [ 'turbo-addons' ];
	}
    
    // public function get_style_depends(){
	// 	return [ 'tme-share', 'elementor-icons-fa-brands', 'elementor-icons-fa-solid' ];
	// }
    
    // public function get_script_depends() {
	// 	return [ 'tme-share' ];
	// }
    
    public function get_icon() {
		return 'eicon-share';
    }
    
    public function get_network_name($network) {
		$network_names = array(
            'facebook' => esc_html__( 'Facebook', 'turbo-addons-elementor' ),
            'twitter' => esc_html__( 'Twitter', 'turbo-addons-elementor' ),
            'linkedin' => esc_html__( 'Linkedin', 'turbo-addons-elementor' ),
            'vkontakte' => esc_html__( 'VK', 'turbo-addons-elementor' ),
            'tumblr' => esc_html__( 'Tumblr', 'turbo-addons-elementor' ),
            'blogger' => esc_html__( 'Blogger', 'turbo-addons-elementor' ),
            'pinterest' => esc_html__( 'Pinterest', 'turbo-addons-elementor' ),
            'digg' => esc_html__( 'Digg', 'turbo-addons-elementor' ),
            'evernote' => esc_html__( 'Evernote', 'turbo-addons-elementor' ),
            'reddit' => esc_html__( 'Reddit', 'turbo-addons-elementor' ),
            'delicious' => esc_html__( 'Delicious', 'turbo-addons-elementor' ),
            'flipboard' => esc_html__( 'Flipboard', 'turbo-addons-elementor' ),
            'mix' => esc_html__( 'Mix', 'turbo-addons-elementor' ),
            'pocket' => esc_html__( 'Pocket', 'turbo-addons-elementor' ),
            'buffer' => esc_html__( 'Buffer', 'turbo-addons-elementor' ),
            'xing' => esc_html__( 'Xing', 'turbo-addons-elementor' ),
            'wordpress' => esc_html__( 'WordPress', 'turbo-addons-elementor' ),
            'renren' => esc_html__( 'RenRen', 'turbo-addons-elementor' ),
            'weibo' => esc_html__( 'Weibo', 'turbo-addons-elementor' ),
            'sms' => esc_html__( 'SMS', 'turbo-addons-elementor' ),
            'skype' => esc_html__( 'Skype', 'turbo-addons-elementor' ),
            'telegram' => esc_html__( 'Telegram', 'turbo-addons-elementor' ),
            'viber' => esc_html__( 'Viber', 'turbo-addons-elementor' ),
            'whatsapp' => esc_html__( 'Whatsapp', 'turbo-addons-elementor' ),
            'line' => esc_html__( 'Line', 'turbo-addons-elementor' ),
            'email' => esc_html__( 'Email', 'turbo-addons-elementor' ),
            'print' => esc_html__( 'Print', 'turbo-addons-elementor' )
        );
        return $network_names[$network];
    }
    
    public function get_network_icon($icon) {
		$network_icons = array(
            'facebook' => 'fab fa-facebook-f',
            'twitter' => 'fab fa-twitter',
            'linkedin' => 'fab fa-linkedin-in',
            'vkontakte' => 'fab fa-vk',
            'tumblr' => 'fab fa-tumblr',
            'blogger' => 'fab fa-blogger-b',
            'pinterest' => 'fab fa-pinterest-p',
            'digg' => 'fab fa-digg',
            'evernote' => 'fab fa-evernote',
            'reddit' => 'fab fa-reddit-alien',
            'delicious' => 'fab fa-delicious',
            'flipboard' => 'fab fa-flipboard',
            'mix' => 'fab fa-mix',
            'pocket' => 'fab fa-get-pocket',
            'buffer' => 'fab fa-buffer',
            'xing' => 'fab fa-xing',
            'wordpress' => 'fab fa-wordpress-simple',
            'renren' => 'fab fa-renren',
            'weibo' => 'fab fa-weibo',
            'sms' => 'fas fa-sms',
            'skype' => 'fab fa-skype',
            'telegram' => 'fab fa-telegram-plane',
            'viber' => 'fab fa-viber',
            'whatsapp' => 'fab fa-whatsapp',
            'line' => 'fab fa-line',
            'email' => 'fas fa-envelope',
            'print' => 'fas fa-print'
        );
        return $network_icons[$icon];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Share Buttons', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_CONTENT,
			]
        );

        $repeater = new Repeater();
        
        $repeater->add_control(
			'network',
			[
                'label' => esc_html__( 'Network', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'facebook',
				'options' => [
                    'facebook' => esc_html__( 'Facebook', 'turbo-addons-elementor' ),
                    'twitter' => esc_html__( 'Twitter', 'turbo-addons-elementor' ),
                    'linkedin' => esc_html__( 'Linkedin', 'turbo-addons-elementor' ),
                    'vkontakte' => esc_html__( 'VK', 'turbo-addons-elementor' ),
                    'tumblr' => esc_html__( 'Tumblr', 'turbo-addons-elementor' ),
                    'blogger' => esc_html__( 'Blogger', 'turbo-addons-elementor' ),
                    'pinterest' => esc_html__( 'Pinterest', 'turbo-addons-elementor' ),
                    'digg' => esc_html__( 'Digg', 'turbo-addons-elementor' ),
                    'evernote' => esc_html__( 'Evernote', 'turbo-addons-elementor' ),
                    'reddit' => esc_html__( 'Reddit', 'turbo-addons-elementor' ),
                    'delicious' => esc_html__( 'Delicious', 'turbo-addons-elementor' ),
                    'flipboard' => esc_html__( 'Flipboard', 'turbo-addons-elementor' ),
                    'mix' => esc_html__( 'Mix', 'turbo-addons-elementor' ),
                    'pocket' => esc_html__( 'Pocket', 'turbo-addons-elementor' ),
                    'buffer' => esc_html__( 'Buffer', 'turbo-addons-elementor' ),
                    'xing' => esc_html__( 'Xing', 'turbo-addons-elementor' ),
                    'wordpress' => esc_html__( 'WordPress', 'turbo-addons-elementor' ),
                    'renren' => esc_html__( 'RenRen', 'turbo-addons-elementor' ),
                    'weibo' => esc_html__( 'Weibo', 'turbo-addons-elementor' ),
                    'sms' => esc_html__( 'SMS', 'turbo-addons-elementor' ),
                    'skype' => esc_html__( 'Skype', 'turbo-addons-elementor' ),
                    'telegram' => esc_html__( 'Telegram', 'turbo-addons-elementor' ),
                    'viber' => esc_html__( 'Viber', 'turbo-addons-elementor' ),
                    'whatsapp' => esc_html__( 'Whatsapp', 'turbo-addons-elementor' ),
                    'line' => esc_html__( 'Line', 'turbo-addons-elementor' ),
                    'email' => esc_html__( 'Email', 'turbo-addons-elementor' ),
                    'print' => esc_html__( 'Print', 'turbo-addons-elementor' )
				]
			]
        );
        
        $repeater->add_control(
			'custom_label',
			[
				'label' => esc_html__( 'Custom Label', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::TEXT
			]
        );
        
        $this->add_control(
			'list',
			[
				'label' => esc_html__( 'Share Buttons', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
                'show_label' => false,
				'default' => [
					[
						'network' => 'facebook'
					],
					[
						'network' => 'twitter'
                    ],
                    [
						'network' => 'pinterest'
                    ],
                    [
						'network' => 'linkedin'
                    ],
                    [
						'network' => 'tumblr'
                    ],
                    [
						'network' => 'whatsapp'
					],
				],
				'title_field' => '{{{ network }}}',
			]
        );

        $this->add_control(
			'share_hr_1',
			[
				'type' => Controls_Manager::DIVIDER,
			]
        ); 
        
        $this->add_control(
			'view',
			[
                'label' => esc_html__( 'View', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon-text',
				'options' => [
                    'icon-text' => esc_html__( 'Icon & Text', 'turbo-addons-elementor' ),
                    'icon' => esc_html__( 'Icon', 'turbo-addons-elementor' ),
                    'text' => esc_html__( 'Text', 'turbo-addons-elementor' )
				]
			]
        );
        
        $this->add_control(
			'display_counter', [
                'label' => esc_html__( 'Display Counter', 'turbo-addons-elementor' ),
                'description' => esc_html__( 'Social networks, that have share counters: Facebook, Linkedin, Tumblr, Pinterest, Buffer.', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'turbo-addons-elementor' ),
				'label_off' => esc_html__( 'No', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'show_label' => true,
			]
        );

        $this->add_control(
			'target_url',
			[
                'label' => esc_html__( 'Target URL', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'current-page',
				'options' => [
                    'current-page' => esc_html__( 'Current Page', 'turbo-addons-elementor' ),
                    'custom' => esc_html__( 'Custom URL', 'turbo-addons-elementor' )
				]
			]
        );

        $this->add_control(
			'target_custom_url',
			[
				'label' => esc_html__( 'Custom Url', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'target_url' => 'custom'
                ]
			]
        );
        
        $this->end_controls_section();

        $this->start_controls_section(
			'style_content',
			[
				'label' => esc_html__( 'Share Buttons', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
			]
        );
        
        $this->add_responsive_control(
			'share_buttons_align',
			[
				'label' => esc_html__( 'Horizontal Align', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'turbo-addons-elementor' ),
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'turbo-addons-elementor' ),
						'icon' => 'eicon-h-align-center',
					],
					'flex-end' => [
						'title' => esc_html__( 'End', 'turbo-addons-elementor' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'default' => 'flex-start',
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons' => 'justify-content: {{VALUE}};',
				],
                'toggle' => false
			]
		);
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'share_button_bg',
				'label' => esc_html__( 'Custom Background', 'turbo-addons-elementor' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .tmea-share-buttons li a',
			]
		);

        $this->add_control(
			'share_button_color',
			[
				'label' => esc_html__( 'Custom Font Color', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a' => 'color: {{VALUE}};'
				],
			]
        );

        $this->add_control(
			'overflow_hidden',
			[
				'label' => esc_html__( 'Overflow', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Hidden', 'turbo-addons-elementor' ),
				'label_off' => esc_html__( 'Auto', 'turbo-addons-elementor' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
        
        $this->end_controls_section();

        $this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( 'Button', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'share_button_overlay',
			[
				'label' => esc_html__( 'Overlay Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.1)',
				'selectors' => [
					'{{WRAPPER}} .tmea-share-button-overlay' => 'background: {{VALUE}};'
				],
			]
        );

        $this->add_responsive_control(
			'share_button_size',
			[
				'label' => esc_html__( 'Size (px)', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 20,
				'max' => 200,
				'step' => 1,
				'default' => 45,
                'selectors' => [
                    '{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon' => 'width: {{VALUE}}px;height: {{VALUE}}px;',
                    '{{WRAPPER}} .tmea-share-buttons li a' => 'line-height: {{VALUE}}px;height: {{VALUE}}px;'
				],
			]
        );

        $this->add_responsive_control(
			'share_button_width',
			[
				'label' => esc_html__( 'Width', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'rem' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
                    'px' => [
						'min' => 0,
						'max' => 1000,
					],
                    'rem' => [
						'min' => 0,
						'max' => 100,
					],
                ],
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);

        $this->add_responsive_control(
			'share_button_padding',
			[
				'label' => esc_html__( 'Spacing', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'rem' ],
				'selectors' => [
                    '{{WRAPPER}} .tmea-share-buttons li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
			]
        );

        $this->add_control(
			'share_button_hr_1',
			[
				'type' => Controls_Manager::DIVIDER,
			]
        );
        
        $this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'share_button_shadow',
				'label' => esc_html__( 'Box Shadow', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .tmea-share-buttons li a',
			]
        );
        
        $this->add_responsive_control(
			'share_button_radius',
			[
				'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a' => 'border-top-left-radius: {{TOP}}{{UNIT}};border-top-right-radius: {{RIGHT}}{{UNIT}};border-bottom-right-radius: {{BOTTOM}}{{UNIT}};border-bottom-left-radius: {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .tmea-share-button-overlay' => 'border-top-left-radius: {{TOP}}{{UNIT}};border-top-right-radius: {{RIGHT}}{{UNIT}};border-bottom-right-radius: {{BOTTOM}}{{UNIT}};border-bottom-left-radius: {{LEFT}}{{UNIT}};'
				],
			]
		);
        
        $this->end_controls_section();

        $this->start_controls_section(
			'style_icon',
			[
				'label' => esc_html__( 'Icon', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_responsive_control(
			'share_button_icon_size',
			[
				'label' => esc_html__( 'Size (px)', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 5,
				'max' => 100,
				'step' => 1,
				'default' => 15,
                'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon' => 'font-size: {{VALUE}}px;'
				],
			]
		);
		
		$this->add_control(
			'share_button_icon_color',
			[
				'label' => esc_html__( 'Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon' => 'color: {{VALUE}};'
				],
			]
        );

        $this->add_control(
			'share_button_icon_bg',
			[
				'label' => esc_html__( 'Background Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.1)',
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon' => 'background: {{VALUE}};'
				],
			]
        );

        $this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'share_button_icon_shadow',
				'label' => esc_html__( 'Box Shadow', 'turbo-addons-elementor' ),
				'selector' => '{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon',
			]
        );

        $this->add_responsive_control(
			'share_button_icon_radius',
			[
				'label' => esc_html__( 'Border Radius', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-icon' => 'border-top-left-radius: {{TOP}}{{UNIT}};border-top-right-radius: {{RIGHT}}{{UNIT}};border-bottom-right-radius: {{BOTTOM}}{{UNIT}};border-bottom-left-radius: {{LEFT}}{{UNIT}};'
				],
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
			'style_label',
			[
				'label' => esc_html__( 'Label', 'turbo-addons-elementor' ),
                'tab' => Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'share_button_typography',
				'label' => esc_html__( 'Typography', 'turbo-addons-elementor' ),
				
				'selector' => '{{WRAPPER}} .tmea-share-buttons li a .tmea-share-name',
			]
		);
		
		$this->add_control(
			'share_button_label_color',
			[
				'label' => esc_html__( 'Color', 'turbo-addons-elementor' ),
                'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-name' => 'color: {{VALUE}};'
				],
			]
        );
        
        $this->add_responsive_control(
			'share_button_label_width',
			[
				'label' => esc_html__( 'Minimum Width', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'rem' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
                    'px' => [
						'min' => 0,
						'max' => 1000,
					],
                    'rem' => [
						'min' => 0,
						'max' => 100,
					],
                ],
                'default' => [
					'unit' => 'px',
					'size' => 120,
				],
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-name' => 'min-width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		
		$this->add_responsive_control(
			'share_button_label_spacing',
			[
				'label' => esc_html__( 'Spacing', 'turbo-addons-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'rem' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
                    'px' => [
						'min' => 0,
						'max' => 100,
					],
                    'rem' => [
						'min' => 0,
						'max' => 100,
					],
                ],
				'selectors' => [
					'{{WRAPPER}} .tmea-share-buttons li a .tmea-share-name' => 'padding-left: {{SIZE}}{{UNIT}};padding-right: {{SIZE}}{{UNIT}};'
				],
			]
		);

		$this->end_controls_section();
        
      
	}
    
    protected function render() {
		$settings = $this->get_settings_for_display();
        if ( $settings['list'] ) { ?>
            <ul class="tmea-share-buttons <?php if ($settings['overflow_hidden'] == 'yes') { echo 'tmea-share-buttons-overflow-hidden'; } ?>" style="display:flex;">
            <?php foreach ( $settings['list'] as $item ) {
                $network_name = self::get_network_name($item['network']);
                if (!empty($item['custom_label'])) {
                    $network_name = esc_html($item['custom_label']);
                }
                $counter = '';
                if ($settings['display_counter']) {
                    if($item['network'] == 'facebook' || $item['network'] == 'odnoklassniki' || $item['network'] == 'linkedin' || $item['network'] == 'tumblr' || $item['network'] == 'pinterest' || $item['network'] == 'buffer') {
                        $counter = ' <span data-counter="' . $item['network'] . '"></span>';
                    }
                }
                $target_url = '';
                if($settings['target_url'] == 'custom') {
                    $target_url = 'data-url="' . esc_url($settings['target_custom_url']) . '"';
                }
                $email_url = get_the_permalink();
                if($settings['target_url'] == 'custom') {
                    $email_url = esc_url($settings['target_custom_url']);
                }
            ?> 
                <li class="tmea-share-button-<?php echo esc_attr($item['network']); ?>">
                <?php if ($item['network'] == 'email') { ?>
                    <a href="mailto:?Subject=<?php echo rawurlencode(get_the_title()); ?>&amp;body=<?php echo esc_attr($email_url); ?>">
                        <div class="tmea-share-button-overlay"></div>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'icon') { ?>
                        <div class="tmea-share-icon"><i class="<?php echo esc_attr(self::get_network_icon($item['network'])); ?>"></i></div>
                        <?php } ?>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'text') { ?>
                        <div class="tmea-share-name"><?php echo $network_name; ?></div>
                        <?php } ?>
                    </a>
                <?php } elseif ($item['network'] == 'print') { ?>   
                    <a href="#" onclick="window.print();return false;">
                        <div class="tmea-share-button-overlay"></div>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'icon') { ?>
                        <div class="tmea-share-icon"><i class="<?php echo esc_attr(self::get_network_icon($item['network'])); ?>"></i></div>
                        <?php } ?>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'text') { ?>
                        <div class="tmea-share-name"><?php echo $network_name; ?></div>
                        <?php } ?>
                    </a>
                <?php } else { ?>
                    <a href="#" data-social="<?php echo esc_attr($item['network']); ?>" <?php echo $target_url; ?>>
                        <div class="tmea-share-button-overlay"></div>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'icon') { ?>
                        <div class="tmea-share-icon"><i class="<?php echo esc_attr(self::get_network_icon($item['network'])); ?>"></i></div>
                        <?php } ?>
                        <?php if ($settings['view'] == 'icon-text' || $settings['view'] == 'text') { ?>
                        <div class="tmea-share-name"><?php echo $network_name . $counter; ?></div>
                        <?php } ?>
                    </a>
                <?php } ?>
                </li>
            <?php } ?>
            </ul>
		<?php }
	}
}
Plugin::instance()->widgets_manager->register( new TRAD_Share_Buttons() );