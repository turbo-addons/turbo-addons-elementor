<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Trad_Category_Post_Widget extends Widget_Base {
    public function get_name() {
        return 'trad-category-post-widget';
    }

    public function get_title() {
        return esc_html__('Category Post Widget', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-folder'; // Elementor icon
    }

    public function get_categories() {
        return ['turbo-addons'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'turbo-addons-elementor'),
            ]
        );

        // Add title control
        $this->add_control(
            'question_title',
            [
                'label' => esc_html__('Title', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('What is your industry? Question 1 of 2', 'turbo-addons-elementor'),
            ]
        );

        // Add second question title control
        $this->add_control(
            'question_title_2',
            [
                'label' => esc_html__('Second Question Title', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('What is your business need? Question 2 of 2', 'turbo-addons-elementor'),
            ]
        );

        // Fetch post categories
        $categories = get_categories(['hide_empty' => false]);
        $category_options = [];
        foreach ($categories as $category) {
            $category_options[$category->term_id] = $category->name;
        }

        // Multi-select control for categories
        $this->add_control(
            'selected_categories',
            [
                'label' => esc_html__('Select Categories', 'turbo-addons-elementor'),
                'type' => Controls_Manager::SELECT2,
                'options' => $category_options,
                'multiple' => true,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $selected_categories = $settings['selected_categories'];
        ?>
        <div class="trad-category-widget">
            <h2 class="trad-question-title"><?php echo esc_html($settings['question_title']); ?></h2>
            <div class="trad-category-list">
                <?php
                if (!empty($selected_categories)) {
                    foreach ($selected_categories as $category_id) {
                        $category = get_term($category_id);
                        if ($category) {
                            echo '<button class="trad-category-btn" data-category-id="' . esc_attr($category->term_id) . '">' . esc_html($category->name) . '</button>';
                        }
                    }
                }
                ?>
            </div>
            <div class="trad-subcategory-section" style="display: none;"></div>
            <div class="trad-post-list" style="display: none;">
                <div class="trad-loader" style="display: none;">
                    <div class="spinner"></div>
                    <div class="spinner"></div>
                    <div class="spinner"></div>
                    <div class="spinner"></div>
                    <div class="spinner"></div>
                </div>
            </div>
        </div>

        <style>
        @keyframes rotate {
            from {
                transform: rotate(0deg) translate(-9px) rotate(0deg);
            }
            to {
                transform: rotate(360deg) translate(-9px) rotate(-360deg);
            }
        }
        .spinner {
            position: relative;
            top: 10px;
            left: 10px;
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: #000;
            border-radius: 3px;
            animation: rotate infinite linear;
            animation-duration: .5s;
            animation-delay: .1s;
        }
        .spinner ~ .spinner { margin-left: -10px; }
        .spinner:nth-child(2) { opacity: .80; animation-delay: .2s; }
        .spinner:nth-child(3) { opacity: .60; animation-delay: .3s; }
        .spinner:nth-child(4) { opacity: .35; animation-delay: .4s; }
        .spinner:nth-child(5) { opacity: .10; animation-delay: .5s; }
        </style>

        <script>
        jQuery(document).ready(function($) {
            $('.trad-category-btn').on('click', function() {
                var categoryId = $(this).data('category-id');
                $('.trad-question-title').hide();
                $('.trad-category-list').hide();
                $('.trad-subcategory-section').html('<h2><?php echo esc_html($settings['question_title_2']); ?></h2>').show();
                $('.trad-post-list').hide();
                $.ajax({
                    url: '<?php echo admin_url("admin-ajax.php"); ?>',
                    type: 'POST',
                    data: {
                        action: 'fetch_subcategories',
                        category_id: categoryId
                    },
                    success: function(response) {
                        $('.trad-subcategory-section').append(response);
                    }
                });
            });

            $(document).on('click', '.trad-subcategory-btn', function() {
                var subCategoryId = $(this).data('subcategory-id');
                $('.trad-subcategory-section').hide();
                $('.trad-post-list').show();
                $('.trad-loader').show(); // Show loader before fetching posts
                $.ajax({
                    url: '<?php echo admin_url("admin-ajax.php"); ?>',
                    type: 'POST',
                    data: {
                        action: 'fetch_posts',
                        subcategory_id: subCategoryId
                    },
                    success: function(response) {
                        $('.trad-loader').hide(); // Hide loader after fetching
                        $('.trad-post-list').append(response);
                    }
                });
            });
        });
        </script>
        <?php
    }
}

// Register widget
Plugin::instance()->widgets_manager->register_widget_type(new Trad_Category_Post_Widget());