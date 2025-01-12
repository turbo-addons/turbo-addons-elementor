(function ($) {
    var tradHamburgerMenu = function ($scope) {
        // Hamburger menu toggle
        $scope.find('.trad-hamburger-navmenu').on("click", function (e) {
            e.preventDefault();

            var $t = $(this);
            $t.toggleClass('trad-hamburger-active-navmenu');
            $t.closest(".trad-hamburger-main-wrapper").find('.trad-hamburger-navmenu-wrap').slideToggle('fast').toggleClass("trad-hamburger-open");
        });

        // Hide mobile menu on window resize
        $(window).on("resize", function () {
            if ($(window).width() > 1024) {
                $('.trad-hamburger-active-navmenu').removeClass('trad-hamburger-active-navmenu');
                $scope.find('.trad-hamburger-navmenu-wrap').hide().removeClass("trad-hamburger-open");
            }
        });
        // Hamburger submenu toggle
        $scope.find(".menu-item-has-children").prepend('<span class="trad-submenu-button"></span>');
        $scope.find(".trad-hamburger-navmenu-wrap .trad-submenu-button").on("click", function () {
            var $t = $(this);
            $t.toggleClass("trad-submenu-opened");
            $t.siblings("ul").slideToggle().toggleClass("trad-hamburger-open");
        });
    };
    // Bind to Elementor frontend hooks
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/trad-nav-menu.default', tradHamburgerMenu);
    });
})(jQuery);
