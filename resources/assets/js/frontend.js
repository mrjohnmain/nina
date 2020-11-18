require('./modules/app')
require('jquery-zoom');
require('jqcloud2');

window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.frontend = {

        init: function init() {

            $('.sidebar-menu').on('click', '.help-close', function() {
                var trigger = $(this);

                window.nina.notification.confirmCallback('Are you sure you wish to close this ticket?', function() {
                    window.location = trigger.attr('href');
                });

                return false;
            });

            $('.sidebar-menu').on('click', '.help-reopen', function() {
                var trigger = $(this);

                window.nina.notification.confirmCallback('Are you sure you wish to reopen this ticket?', function() {
                    window.location = trigger.attr('href');
                });

                return false;
            });

            $('.zoom').each(function() {
                $(this).zoom({ url: $(this).data('url') });
            });

        }
    }

    $(function () {
        window.nina.frontend.init();
    });

})(jQuery);