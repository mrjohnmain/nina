window.nina = window.nina || {};

(function ($) {
    'use strict';

    // Every value is also in the chart's table, so nothing depends on this
    window.nina.chart = {

        init: function init() {

            $(document).on('pointerenter', '.chart [data-tip]', function() {
                window.nina.chart.show($(this));
            });

            $(document).on('pointerleave', '.chart-marks', function() {
                window.nina.chart.hide($(this).closest('.chart'));
            });

            /*
             * One stop for the keyboard on each chart, and then its arrows move between marks
             */
            $(document).on('focus', '.chart-marks', function() {
                if(this.matches(':focus-visible')) {
                    window.nina.chart.show($(this).find('[data-tip]').first());
                }
            });

            $(document).on('blur', '.chart-marks', function() {
                window.nina.chart.hide($(this).closest('.chart'));
            });

            $(document).on('keydown', '.chart-marks', function(e) {
                var step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];

                // Links inside keep their own keys
                if(!step || e.target !== this) {
                    return;
                }

                var marks = $(this).find('[data-tip]');
                var next = marks.index(marks.filter('.active')) + step;

                window.nina.chart.show(marks.eq(Math.max(0, Math.min(marks.length - 1, next))));
                e.preventDefault();
            });

        },

        show: function show(mark) {
            var chart = mark.closest('.chart');
            window.nina.chart.hide(chart);

            if(!mark.length) {
                return;
            }

            mark.addClass('active');

            var tip = $('<div class="chart-tip" role="status" />')
                .append($('<strong />').text(mark.attr('data-tip')))
                .append($('<span />').text(mark.attr('data-tip-label')))
                .appendTo(chart);

            var from = chart[0].getBoundingClientRect();
            var to = mark[0].getBoundingClientRect();
            var left = to.left - from.left + to.width / 2 - tip.outerWidth() / 2;

            tip.css({
                left: Math.max(0, Math.min(left, from.width - tip.outerWidth())),
                top: to.top - from.top - tip.outerHeight() - 4
            });
        },

        hide: function hide(chart) {
            chart.find('.active').removeClass('active');
            chart.find('.chart-tip').remove();
        }
    }

    $(function () {
        window.nina.chart.init();
    });

})(jQuery);
