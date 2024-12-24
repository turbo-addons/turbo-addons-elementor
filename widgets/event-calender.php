<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Event_Calendar extends Widget_Base {
    public function get_name() {
        return 'trad-google-event-calendar';
    }

    public function get_title() {
        return esc_html__('Google Event Calendar', 'turbo-addons-elementor');
    }

    public function get_icon() {
        return 'eicon-calendar'; // Choose an appropriate icon
    }

    public function get_categories() {
        return ['turbo-addons']; // Update to your desired category
    }

    public function get_script_depends() {
        return ['jquery', 'moment', 'fullcalendar'];
    }

    public function get_style_depends() {
        return ['fullcalendar'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_calendar',
            [
                'label' => __('Calendar Events', 'turbo-addons-elementor'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'event_title',
            [
                'label' => __('Event Title', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Event Title', 'turbo-addons-elementor'),
            ]
        );

        $repeater->add_control(
            'event_description',
            [
                'label' => __('Event Description', 'turbo-addons-elementor'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Event Description', 'turbo-addons-elementor'),
            ]
        );

        $repeater->add_control(
            'event_date',
            [
                'label' => __('Event Date', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DATE_TIME,
                'picker_options' => [
                    'enableTime' => true,
                    'dateFormat' => 'Y-m-d H:i',
                ],
            ]
        );

        $this->add_control(
            'calendar_events',
            [
                'label' => __('Events', 'turbo-addons-elementor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ event_title }}}',
            ]
        );

        $this->end_controls_section();

         // Style Section for FullCalendar Header
    $this->start_controls_section(
        'section_style_fullcalendar_header',
        [
            'label' => __('Calendar Header', 'turbo-addons'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    // Background Color
    $this->add_control(
        'header_background_color',
        [
            'label' => __('Background Color', 'turbo-addons'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [
                '{{WRAPPER}} .fc-toolbar' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    // Text Color
    $this->add_control(
        'header_text_color',
        [
            'label' => __('Text Color', 'turbo-addons'),
            'type' => Controls_Manager::COLOR,
            'default' => '#333333',
            'selectors' => [
                '{{WRAPPER}} .fc-toolbar h2, 
                 {{WRAPPER}} .fc-toolbar button' => 'color: {{VALUE}};',
            ],
        ]
    );

    // Typography
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'header_typography',
            'label' => __('Typography', 'turbo-addons'),
            'selector' => '{{WRAPPER}} .fc-toolbar h2, 
                           {{WRAPPER}} .fc-toolbar button',
        ]
    );

    // Button Background Color
    $this->add_control(
        'header_button_background',
        [
            'label' => __('Button Background Color', 'turbo-addons'),
            'type' => Controls_Manager::COLOR,
            'default' => '#f4f4f4',
            'selectors' => [
                '{{WRAPPER}} .fc-toolbar button' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    // Button Hover Background Color
    $this->add_control(
        'header_button_hover_background',
        [
            'label' => __('Button Hover Background', 'turbo-addons'),
            'type' => Controls_Manager::COLOR,
            'default' => '#cccccc',
            'selectors' => [
                '{{WRAPPER}} .fc-toolbar button:hover' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    // Button Text Color
    $this->add_control(
        'header_button_text_color',
        [
            'label' => __('Button Text Color', 'turbo-addons'),
            'type' => Controls_Manager::COLOR,
            'default' => '#333333',
            'selectors' => [
                '{{WRAPPER}} .fc-toolbar button' => 'color: {{VALUE}};',
            ],
        ]
    );

    $this->end_controls_section();
    }

    public function render() {
        $settings = $this->get_settings_for_display();

        // Collect events for the calendar
        $events = [];
        if (!empty($settings['calendar_events'])) {
            foreach ($settings['calendar_events'] as $event) {
                $events[] = [
                    'title' => $event['event_title'],
                    'description' => $event['event_description'],
                    'start' => $event['event_date'],
                ];
            }
        }
        ?>

        <div id="calendar"></div>

        <!-- Modal Overlay -->
        <div id="event-modal-overlay"></div>

        <!-- Modal for Event Details -->
        <div id="event-modal">
            <h3 id="event-title"></h3>
            <p id="event-description"></p>
            <button id="close-modal">Close</button>
        </div>

        <style>
        /* Modal Styles */
        #event-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9998;
        }

        #event-modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            padding: 20px;
            z-index: 9999;
            width: 80%;
            max-width: 500px;
        }

        #event-modal h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        #event-modal p {
            font-size: 16px;
            line-height: 1.5;
        }

        #event-modal #close-modal {
            display: inline-block;
            margin-top: 20px;
            background: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        #event-modal #close-modal:hover {
            background: #d32f2f;
        }
        .fc-event-pointer {
            cursor: pointer;
        }
        .trad-full-calendar-table {
            margin-block-end: 0px;
        }
        </style>

        <script>
        jQuery(document).ready(function($) {
            const events = <?php echo json_encode($events); ?>;

            // Initialize FullCalendar
            $('#calendar').fullCalendar({
                themeSystem: 'jquery-ui',
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay,listMonth'
                },
                editable: false,
                events: events,
                eventRender: function(event, element) {
                    // Add a custom class to event elements for styling
                    element.addClass('fc-event-pointer');
                },
                eventClick: function(event) {
                    // Populate modal with event details
                    $('#event-title').text(event.title);
                    $('#event-description').text(event.description);

                    // Show modal and overlay
                    $('#event-modal-overlay').fadeIn();
                    $('#event-modal').fadeIn();
                },
                viewRender: function(view) {
                    // Add a custom class to the FullCalendar table
                    $('.fc-view-container table').addClass('trad-full-calendar-table');
                }
            });

            // Close Modal
            $('#close-modal, #event-modal-overlay').on('click', function() {
                $('#event-modal').fadeOut();
                $('#event-modal-overlay').fadeOut();
            });
        });
        </script>

        <?php
    }
}

// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type(new Trad_Event_Calendar());
