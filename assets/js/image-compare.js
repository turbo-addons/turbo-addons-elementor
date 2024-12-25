(function ($) {
    var enteraddonsImageCompare = function ($scope) {
        $(document).ready(function () {
            var s = $scope.find(".cd-image-container"),
                o = s.data('orientation'),
                ot = s.data('original-text'),
                mt = s.data('modified-text');

            s.twentytwenty({
                orientation: o, // Orientation of the before and after images ('horizontal' or 'vertical')
                before_label: ot, // Set a custom before label
                after_label: mt // Set a custom after label
            });
        });
    };

    // Initialize on page load for specific scope (e.g., document body or widgets)
    $(function () {
        $('.your-scope-selector').each(function () {
            enteraddonsImageCompare($(this));
        });
    });
})(jQuery);
