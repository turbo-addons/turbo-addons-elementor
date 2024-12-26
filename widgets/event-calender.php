<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Trad_Event_Calendar extends Widget_Base {
    public function get_name() {
        return 'trad-event-calendar';
    }

    public function get_title() {
        return esc_html__('Event Calendar', 'turbo-addons-elementor');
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

        // Event Start Date and Time
        $repeater->add_control(
            'event_start_datetime',
            [
                'label' => __('Event Start Date and Time', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DATE_TIME,
                'picker_options' => [
                    'enableTime' => true, // Enable time picker
                    'dateFormat' => 'Y-m-d H:i', // Date and time format
                ],
                'default' => date('Y-m-d\TH:i', time()),
            ]
        );

        // Event End Date and Time
        $repeater->add_control(
            'event_end_datetime',
            [
                'label' => __('Event End Date and Time', 'turbo-addons-elementor'),
                'type' => Controls_Manager::DATE_TIME,
                'picker_options' => [
                    'enableTime' => true, // Enable time picker
                    'dateFormat' => 'Y-m-d H:i', // Date and time format
                ],
                'default' => date('Y-m-d\TH:i', strtotime('+2 hours')),
            ]
        );

        $this->add_control(
            'calendar_events',
            [
                'label' => __('Events', 'turbo-addons-elementor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ event_title }}}',
                'default' => [
                    [
                        'event_title' => __('Default Event', 'turbo-addons-elementor'),
                        'event_description' => __('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Ipsum as their default model text, and a search for will uncover many web sites still in their infancy.', 'turbo-addons-elementor'),
                        'event_start_datetime' => date('Y-m-d\TH:i', time()),
                        'event_end_datetime' => date('Y-m-d\TH:i', strtotime('+1 day +2 hours')),
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_navigation_icons',
            [
                'label' => __('Navigation Icons', 'turbo-addons-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'prev_icon',
            [
                'label' => __('Previous Icon', 'turbo-addons-elementor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa fa-chevron-left',
                    'library' => 'solid',
                ],
            ]
        );

        $this->add_control(
            'next_icon',
            [
                'label' => __('Next Icon', 'turbo-addons-elementor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa fa-chevron-right',
                    'library' => 'solid',
                ],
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
                    'start' => $event['event_start_datetime'], // Start Date and Time
                    'end' => $event['event_end_datetime'], // End Date and Time
                ];
            }
        }
        ob_start();
        if (!empty($settings['prev_icon'])) {
            Icons_Manager::render_icon($settings['prev_icon'], [ 'aria-hidden' => 'true' ]);
        }
        $prevIconHtml = ob_get_clean();
    
        ob_start();
        if (!empty($settings['next_icon'])) {
            Icons_Manager::render_icon($settings['next_icon'], [ 'aria-hidden' => 'true' ]);
        }
        $nextIconHtml = ob_get_clean();
        ?>

        <div id="tradEventCalendar" class="trad-full-calendar-main"></div>

        <!-- Modal Overlay -->
        <div id="trad-event-modal-overlay"></div>

        <!-- Modal for Event Details -->
        <!-- Modal for Event Details -->
        <div id="trad-event-modal">
                <button id="tradCloseEventModal">
                    <span id="tradCloseIconEventCalendar">&times;</span>
                </button>
            <h1 class="trad-event-title" id="event-title">Marketing conference 2021</h1>
            <div class="trad-event-time">
                <!-- <p><strong>Start time</strong><span id="event-start-datetime">Sep 12, 5:00 PM</span></p> -->
                <!-- <p><strong>End time</strong>: <span id="event-end-datetime">Sep 15, 1:00 AM</span></p> -->
                <div class="trad-event-start-end-time">
                    <span class="trad-event-start-end-time-span">Start time</span>
                    <span class="trad-event-start-end-time-span" id="event-start-datetime">Sep 12, 5:00 PM</span>
                </div>
                <div class="trad-event-start-end-time">
                    <span class="trad-event-start-end-time-span">End time</span>
                    <span class="trad-event-start-end-time-span" id="event-end-datetime">Sep 15, 1:00 AM</span>
                </div>
            </div>
            <p id="event-description">Join industry leaders for an insightful conference.</p>
            <div class="trad-event-modal-buttons">
                <a id="trad-event-register-modal">Register</a>
            </div>
        </div>
        <script>
            jQuery(document).ready(function($) {
                const events = <?php echo json_encode($events); ?>;

                // Initialize FullCalendar
                $('#tradEventCalendar').fullCalendar({
                    themeSystem: 'jquery-ui',
                    header: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'month,agendaWeek,agendaDay,listMonth'
                    },
                    customButtons: {
                        prev: {
                            text: '',
                            click: function() {
                                $('#calendar').fullCalendar('prev');
                            }
                        },
                        next: {
                            text: '',
                            click: function() {
                                $('#calendar').fullCalendar('next');
                            }
                        }
                    },
                    editable: false,
                    events: events,
                    timeFormat: 'hh:mm A',
                    eventRender: function(event, element) {
                        // Add a custom class to event elements for styling
                        element.addClass('trad-event-caledar-event-pointer');
                    },
                    eventClick: function(event) {
                        // Format the event start datetime to a readable format (e.g., "1:00 PM, 2024-12-25")
                        // var eventStartDatetime = moment(event.start).format('hh:mm A, YYYY-MM-DD');
                        // var eventEndDatetime = moment(event.end).format('hh:mm A, YYYY-MM-DD');
                        const eventStartDatetime = moment(event.start).format('MMM D, h:mmA');
                        const eventEndDatetime = moment(event.end).format('MMM D, h:mmA');

                        // Populate modal with event details
                        $('#event-title').text(event.title);
                        $('#event-description').text(event.description);
                        $('#event-start-datetime').text(eventStartDatetime);
                        $('#event-end-datetime').text(eventStartDatetime);

                        // Show modal and overlay
                        $('#trad-event-modal-overlay').fadeIn();
                        $('#trad-event-modal').fadeIn();
                    },
                    viewRender: function(view) {
                        // Add a custom class to the FullCalendar table
                        $('.fc-view-container table').addClass('trad-full-calendar-table');
                        $('.fc-toolbar.fc-header-toolbar').addClass('trad-full-calendar-table-header-content');
                        $('.fc-left').addClass('trad-full-calendar-table-header-fc-left');
                        $('.fc-right').addClass('trad-full-calendar-table-header-fc-right');
                        $('.fc-button-group').addClass('trad-full-calendar-table-header-button-group');
                        $('.fc-prev-button').addClass('trad-full-calendar-table-header-prev-button-left');
                        $('.fc-prev-button').addClass('elementor-icon');
                        $('.fc-next-button').addClass('trad-full-calendar-table-header-next-button-right');
                        $('.fc-next-button').addClass('elementor-icon');
                        $('.fc-T-button').addClass('trad-full-calendar-table-header-button-right');
                        $('.fc-center h2').addClass('trad-full-calendar-table-header-headline');
                        $('.fc-month-button').addClass('trad-full-calendar-table-header-filter-month');
                        $('.fc-agendaWeek-button').addClass('trad-full-calendar-table-header-filter-week'); 
                        $('.fc-agendaDay-button').addClass('trad-full-calendar-table-header-filter-day');
                        $('.fc-listMonth-button').addClass('trad-full-calendar-table-header-filter-listMonth'); 
                        $('.trad-full-calendar-table thead').addClass('trad-full-calendar-table-week-header'); 
                        $('.fc-sun').addClass('trad-full-calendar-table-week-header-sun'); 
                        $('.fc-mon').addClass('trad-full-calendar-table-week-header-mon'); 
                        $('.fc-tue').addClass('trad-full-calendar-table-week-header-tue'); 
                        $('.fc-wed').addClass('trad-full-calendar-table-week-header-wed'); 
                        $('.fc-thu').addClass('trad-full-calendar-table-week-header-thu'); 
                        $('.fc-fri').addClass('trad-full-calendar-table-week-header-fri'); 
                        $('.fc-sat').addClass('trad-full-calendar-table-week-header-sat'); 
                        $('.fc-day-number').addClass('trad-full-calendar-table-day-number');
                        $('.fc-event, .fc-event-dot').addClass('trad-full-calendar-event-background');
                    }
                });

                // Add icons manually after the calendar renders
                $('.trad-full-calendar-table-header-prev-button-left').html('<?php echo $prevIconHtml; ?>');
                $('.trad-full-calendar-table-header-next-button-right').html('<?php echo $nextIconHtml; ?>');

                // Close Modal
                $('#tradCloseEventModal, #trad-event-modal-overlay').on('click', function() {
                    $('#trad-event-modal').fadeOut();
                    $('#trad-event-modal-overlay').fadeOut();
                });
            });
        </script>

        <?php
    }
}

// Register the widget with Elementor.
Plugin::instance()->widgets_manager->register_widget_type(new Trad_Event_Calendar());
