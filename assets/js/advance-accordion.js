(function($){
    "use strict";

    function setAccordionHeight($item, open) {
        var $content = $item.find('.trad-advanceaccordion-content');
        if (open) {
            $content.css('max-height', $content.prop('scrollHeight') + 20 + "px");
            $item.addClass('trad-open');
        } else {
            $content.css('max-height', 0);
            $item.removeClass('trad-open');
        }
    }

    $(document).on('click', '.trad-advance-accordion-title', function(){
        var $item = $(this).closest('.trad-advance-accordion-item');
        var $title = $(this); // Reference to the clicked title
        
        // Toggle active class for the title
        $title.toggleClass('trad-advance-accordion-title-active'); // Add or remove active class
        
        if ($item.hasClass('trad-open')) {
            setAccordionHeight($item, false);
        } else {
            // Close others
            $item.siblings('.trad-advance-accordion-item').each(function(){
                setAccordionHeight($(this), false);
                $(this).find('.trad-advance-accordion-title').removeClass('trad-advance-accordion-title-active'); // Remove active class from other titles
            });
            // Open this
            setAccordionHeight($item, true);
        }
    });

    // ✅ Initialize default open smoothly (for dynamic items)
    $(window).on('load', function(){
        $('.trad-advance-accordion-item.trad-open').each(function(){
            setAccordionHeight($(this), true);
        });
    });

    // ✅ Recalc height on resize (for dynamic content)
    $(window).on('resize', function(){
        $('.trad-advance-accordion-item.trad-open .trad-advanceaccordion-content').each(function(){
            $(this).css('max-height', $(this).prop('scrollHeight') + "px");
        });
    });

})(jQuery);
