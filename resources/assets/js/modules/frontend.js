import 'jquery-zoom';
import 'jqcloud2';

window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.frontend = {

        init: function init() {

            $('.sidebar-menu').on('click', '.help-close', function() {
                var trigger = $(this);

                window.nina.notification.confirmCallback('Are you sure you wish to close this ticket?', function() {
                    window.nina.app.postTo(trigger.attr('href'));
                });

                return false;
            });

            $('.sidebar-menu').on('click', '.help-reopen', function() {
                var trigger = $(this);

                window.nina.notification.confirmCallback('Are you sure you wish to reopen this ticket?', function() {
                    window.nina.app.postTo(trigger.attr('href'));
                });

                return false;
            });

            $('.zoom').each(function() {
                $(this).zoom({ url: $(this).data('url') });
            });

            // Where the pointer is over a gallery's main photo, for starting its zoom when the photo changes beneath it
            $(document).on('mousemove', '.product-gallery-main', function(event) {
                this.lastPointer = { pageX: event.pageX, pageY: event.pageY };
            });

            // nina::common.embed.product.gallery shows a chosen thumbnail in place of the main photo
            $(document).on('click', '.product-gallery-thumb', function(event) {
                var gallery = this.closest('.product-gallery');
                var main = gallery.querySelector('.product-gallery-main');
                var image = main.querySelector('img');

                event.preventDefault();
                image.srcset = this.dataset.srcset;
                image.src = this.dataset.src;
                image.alt = this.querySelector('img').alt;
                main.href = this.href;

                // The zoom follows, with the full size of the photo now shown. If the pointer is already over it once that
                // has loaded, it starts there rather than waiting for the pointer to leave and come back
                main.dataset.url = this.href;
                $(main).trigger('zoom.destroy').zoom({
                    url: this.href,
                    callback: function() {
                        if ($(main).is(':hover') && main.lastPointer) {
                            $(main).trigger($.Event('mouseenter', { pageX: main.lastPointer.pageX, pageY: main.lastPointer.pageY }));
                        }
                    }
                });

                gallery.querySelectorAll('.product-gallery-thumb').forEach(function(thumb) {
                    thumb.removeAttribute('aria-current');
                });
                this.setAttribute('aria-current', 'true');
            });

            // One of nina::common.embed.filters' lists of choices is open at a time, and clicking elsewhere closes it
            // Toggle does not bubble, so each listens for itself
            document.querySelectorAll('.record-filter').forEach(function(filter) {
                filter.addEventListener('toggle', function() {
                    if (filter.open) {
                        $('.record-filter[open]').not(filter).removeAttr('open');
                    }
                });
            });

            $(document).on('click', function(event) {
                if (!$(event.target).closest('.record-filter').length) {
                    $('.record-filter[open]').removeAttr('open');
                }
            });

        }
    }

    $(function () {
        window.nina.frontend.init();
    });

})(jQuery);