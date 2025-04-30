(function($) {
    $(document).ready(function() {
        $('.trad-text-animation-widget .trad-text').each(function() {
            var $this = $(this);

            // Get data attributes safely
            var rawStrings = $this.attr('data-strings');
            var strings = ['Default Text']; // Safe fallback
            try {
                if (rawStrings) {
                    var parsed = JSON.parse(rawStrings);
                    if (Array.isArray(parsed)) {
                        strings = parsed;
                    }
                }
            } catch (error) {
                console.error('Invalid JSON in data-strings:', error);
            }

            var typeSpeed = parseInt($this.attr('data-type-speed'), 10);
            typeSpeed = isNaN(typeSpeed) ? 100 : typeSpeed;

            var backSpeed = parseInt($this.attr('data-back-speed'), 10);
            backSpeed = isNaN(backSpeed) ? 40 : backSpeed;

            var loop = $this.attr('data-loop') === 'true';

            // Initialize Typed.js safely
            var options = {
                strings: strings,
                typeSpeed: typeSpeed,
                backSpeed: backSpeed,
                loop: loop,
            };

            new Typed(this, options);
        });
    });
})(jQuery);
