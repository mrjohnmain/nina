window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.control = {

        init: function init() {

            /*
             * Toggle delivery address
             */
            $(document).on('change', '.use-address-billing', function(e) {
                if($(this).is(':checked')) {
                    $('.address-delivery').addClass('hidden');
                }
                else {
                    $('.address-delivery').removeClass('hidden');
                }
            });

        }
    }

    $(function () {
        window.nina.control.init();
    });

})(jQuery);