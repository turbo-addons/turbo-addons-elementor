<div class="trad-image-overlay-template-one-container">
    <img src="<?php echo esc_url($settings['trad_overlay_image_upload']['url']); ?>" alt="Avatar" class="trad-image-overlay-template-one-image">
    <div class="trad-image-overlay-template-one-overlay">
        <div class="trad-image-overlay-template-one-text">
            <h4 class="trad-image-overlay-template-one-text-title"><?php echo esc_html( $settings['trad_overlay_image_title'] ); ?></h4>
            <!-- Social Icons Container -->
            <div class="trad-image-overlay-template-one-social-icons">
                <?php if ( ! empty( $settings['icon_list'] ) ) : ?>
                        <?php foreach ( $settings['icon_list'] as $index => $item ) :
                            // Generate a unique key for each repeater item
                            $repeater_setting_key = $this->get_repeater_setting_key( 'icon', 'icon_list', $index );

                            // Set icon color using inline styles if available
                            $icon_color_style = ! empty( $item['icon_color'] ) ? 'fill: ' . esc_attr( $item['icon_color'] ) . ';' : '';
                            ?>
                                <div class="elementor-icon trad-social-icon">
                                    <?php if ( ! empty( $item['icon']['value'] ) ) :
                                        $icon_link = $item['icon_link']['url'] ?? '';
                                        $icon_target = $item['icon_link']['is_external'] ? ' target="_blank"' : '';
                                        $icon_nofollow = $item['icon_link']['nofollow'] ? ' rel="nofollow"' : '';
                                    ?>
                                        <a href="<?php echo esc_url( $icon_link ); ?>"<?php echo esc_attr($icon_target) . ' ' . esc_attr($icon_nofollow); ?>>
                                        <?php
                                                // Render the icon with inline color directly on the icon element
                                                \Elementor\Icons_Manager::render_icon(
                                                    $item['icon'],
                                                    [
                                                        'aria-hidden' => 'true',
                                                        'style' => $icon_color_style
                                                    ]
                                                );
                                        ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                        <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
