window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.layout = {

        isDark: function isDark() {
            return document.documentElement.getAttribute('data-bs-theme') === 'dark';
        },

        init: function init() {

            /*
             * Rows become blocks on a telephone, where each cell needs its heading beside it
             */
            $('.admin-content table').each(function() {
                window.nina.layout.labelCells(this);
            });

            $('.modal').on('loaded.bs.modal', function() {
                window.nina.layout.showEverySection(this);
            });

            /*
             * As the navigation can still be reached from one, leaving must not lose what has been typed
             */
            window.addEventListener('beforeunload', function(e) {
                if(window.nina.notification.dirty && $('.remote-modal-wide.show').length) {
                    e.preventDefault();
                }
            });

        },

        labelCells: function labelCells(table) {
            var headings = $(table).find('> thead > tr:first > th').map(function() {
                return $(this).text().trim();
            }).get();

            if(!headings.length || $(table).hasClass('table-fixed-shape')) {
                return;
            }

            $(table).addClass('table-stacks').find('> tbody > tr').each(function() {
                $(this).children('td, th').each(function(index) {
                    if(!this.hasAttribute('colspan')) {
                        $(this).attr('data-label', headings[index] || '');
                    }
                });
            });
        },

        /*
         * A form's tabs become headings down one page, so that nothing on it is hidden, with links to each
         */
        showEverySection: function showEverySection(modal) {
            $(modal).find('.modal-body > .tab-classic').each(function() {
                var form = $(this).addClass('form-sections');
                var links = form.find('> .nav-tabs a[data-bs-target]');

                links.each(function(index) {
                    var section = form.find($(this).attr('data-bs-target'));

                    section.prepend($('<h2 class="form-section-title" />').text($(this).text().trim()));

                    $(this).attr('href', $(this).attr('data-bs-target')).removeAttr('data-bs-toggle aria-controls aria-selected role')
                        .toggleClass('active', index === 0)
                        .on('click', function() {
                            links.removeClass('active');
                            $(this).addClass('active');
                            section.get(0).scrollIntoView({ block: 'start', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });

                            return false;
                        });
                });

                form.find('> .nav-tabs').attr('role', 'navigation').attr('aria-label', 'Parts of this form').find('li').removeAttr('role');
                form.removeAttr('role').find('> .tab-content > .tab-pane').removeAttr('role aria-labelledby');
            });
        }
    }

    $(function () {
        window.nina.layout.init();
    });

})(jQuery);
