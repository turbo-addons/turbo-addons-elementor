jQuery(document).ready(function($) {
    // Tab switching logic
    $('.tab-link').on('click', function(e) {
        e.preventDefault();

        // Remove active class from all tabs and content
        $('.tab-link').removeClass('active');
        $('.tab-content').removeClass('active');

        // Add active class to the clicked tab and corresponding content
        $(this).addClass('active');
        $('#' + $(this).data('tab')).addClass('active');
    });
});
