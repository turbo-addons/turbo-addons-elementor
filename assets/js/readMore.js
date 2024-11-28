(function ($) {

    const initializeReadMoreFunctionality = function (scope) {
        // Find all 'Read More' buttons in the given scope
        const readMoreButtons = $(scope).find('.trad-read-more-button');

        // Add click event listeners to buttons
        readMoreButtons.each(function () {
            const button = $(this);
            const parent = button.closest('.trad-read-more-description-wrapper');
            const description = parent.find('.trad-read-more-description');

            button.off('click').on('click', function () {
                const isExpanded = description.toggleClass('expanded').hasClass('expanded');

                if (isExpanded) {
                    description.text(description.data('full-text'));
                    button.html(`<i class="${button.data('less-icon')}"></i> ${button.data('less-text')}`);
                } else {
                    description.text(description.data('short-text'));
                    button.html(`<i class="${button.data('more-icon')}"></i> ${button.data('more-text')}`);
                }
            });
        });
    };

    // Bind the function to Elementor's events
    $(window).on('elementor/frontend/init', function () {
        // Run functionality when widgets are rendered or updated
        elementorFrontend.hooks.addAction('frontend/element_ready/global', initializeReadMoreFunctionality);
        elementorFrontend.hooks.addAction('frontend/element_ready/your_widget_name.default', initializeReadMoreFunctionality);
    });
})(jQuery);