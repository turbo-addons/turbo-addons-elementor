(function($){
    "use strict";

    function setAccordionHeight($item, open) {
        var $content = $item.find('.trad-advanceaccordion-content');
        if (open) {
            // Measure full content height
            var fullHeight = $content[0].scrollHeight;

            // Start from current height
            $content.css('max-height', $content[0].offsetHeight + "px");

            // Force reflow (flush styles)
            $content[0].offsetHeight; 

            // Animate to full height
            $content.css('max-height', fullHeight + "px");

            $item.addClass('trad-advance-accordion-open');
        } else {
            // Collapse to zero
            $content.css('max-height', $content[0].scrollHeight + "px");

            // Force reflow
            $content[0].offsetHeight;

            // Animate to 0
            $content.css('max-height', 0);

            $item.removeClass('trad-advance-accordion-open');
        }
    }

    // Click event
    $(document).on('click', '.trad-advance-accordion-title', function(){
        var $item = $(this).closest('.trad-advance-accordion-item');
        var $title = $(this); 

        $title.toggleClass('trad-advance-accordion-title-active');

        if ($item.hasClass('trad-advance-accordion-open')) {
            setAccordionHeight($item, false);
        } else {
            $item.siblings('.trad-advance-accordion-item').each(function(){
                setAccordionHeight($(this), false);
                $(this).find('.trad-advance-accordion-title').removeClass('trad-advance-accordion-title-active');
            });
            setAccordionHeight($item, true);
        }
    });

    // Initialize default open smoothly
    $(window).on('load', function(){
        $('.trad-advance-accordion-item.trad-advance-accordion-open').each(function(){
            setAccordionHeight($(this), true);
        });
    });

    // Recalc height on resize
    $(window).on('resize', function(){
        $('.trad-advance-accordion-item.trad-advance-accordion-open .trad-advanceaccordion-content').each(function(){
            var $content = $(this);
            $content.css('max-height', $content[0].scrollHeight + "px");
        });
    });

})(jQuery);
