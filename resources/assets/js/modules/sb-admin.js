window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.sbadmin = {

        init: function init() {

            // Toggle the side navigation
            $('.sidebar-toggle, .sidebar-toggle-top').on('click', function(e) {

                $('body').toggleClass('sidebar-toggled');
                $('.sidebar').toggleClass('toggled');

                $('.sidebar-toggle .indicator').toggleClass('fa-angle-left');
                $('.sidebar-toggle .indicator').toggleClass('fa-angle-right');
                $('.nav-item .nav-link span').toggle();

                if ($('.sidebar').hasClass('toggled')) {
                    $('.sidebar .collapse').each(function() { bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide(); });
                }

            });

            // Close any open menu accordions when window is resized below 768px
            $(window).resize(function() {

                if ($(window).width() < 768) {
                    $('.sidebar .collapse').each(function() { bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide(); });
                };

                // Toggle the side navigation when window is resized below 480px
                if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
                    $("body").addClass("sidebar-toggled");
                    $(".sidebar").addClass("toggled");
                    $('.sidebar .collapse').each(function() { bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide(); });
                };
            });

            // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
            $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {

                if ($(window).width() > 768) {
                    var e0 = e.originalEvent,
                    delta = e0.wheelDelta || -e0.detail;
                    this.scrollTop += (delta < 0 ? 1 : -1) * 30;
                    e.preventDefault();
                }
            });

            // Scroll to top button appear
            $(document).on('scroll', function() {

                var scrollDistance = $(this).scrollTop();

                if (scrollDistance > 100) {
                    $('.scroll-to-top').fadeIn();
                } else {
                    $('.scroll-to-top').fadeOut();
                }
            });

            // Smooth scrolling using jQuery easing
            $(document).on('click', 'a.scroll-to-top', function(e) {
 
                var anchor = $(this);
 
                $('html, body').stop().animate({
                    scrollTop: ($(anchor.attr('href')).offset().top)
                }, 1000);
                e.preventDefault();
            });

        }
    }

    $(function () {
        window.nina.sbadmin.init();
    });

})(jQuery);
