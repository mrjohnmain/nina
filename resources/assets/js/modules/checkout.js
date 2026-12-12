window.nina = window.nina || {};

(function ($) {
    'use strict';

    // The checkout works without any of this, as the server adds everything up again
    window.nina.checkout = {

        init: function init() {

            /*
             * Show what the order comes to with the chosen delivery
             */
            $(document).on('change', '.checkout-delivery', function() {
                $('.order-total-delivery').text($(this).data('delivery'));
                $('.order-total').text($(this).data('total'));
                $('.order-total-vat').text($(this).data('vat'));
            });

            /*
             * Show what a product costs with the options chosen so far
             */
            $(document).on('change', '.product-option', function() {
                var container = $(this).closest('.product-buy-container');
                var choices = container.find('.product-option');
                var chosen = choices.filter(function() { return $(this).val(); });

                // Until everything is chosen, it is still the least that it could be
                if(chosen.length < choices.length) {
                    return;
                }

                var cost = container.data('cost');

                chosen.find('option:selected').each(function() {
                    cost += $(this).data('difference');
                });

                var places = Math.pow(10, container.data('decimals'));
                var price = Math.round(Number((cost * container.data('multiplier') * places).toFixed(6))) / places;

                container.find('.product-price-from').remove();
                container.find('.product-price-amount').text(container.data('symbol') + price.toLocaleString('en-GB', {
                    minimumFractionDigits: container.data('decimals'),
                    maximumFractionDigits: container.data('decimals')
                }));
            });

            /*
             * Rule out options that have sold out together with those already chosen
             */
            $(document).on('change', '.product-option', function() {
                var container = $(this).closest('.product-buy-container');
                var combinations = container.data('combinations');

                if(!combinations) {
                    return;
                }

                container.find('.product-option').each(function() {
                    var others = container.find('.product-option').not(this).map(function() {
                        return $(this).val() ? Number($(this).val()) : null;
                    }).get();

                    $(this).find('option[value!=""]').each(function() {
                        var wanted = others.concat(Number($(this).val()));
                        var possible = combinations.some(function(combination) {
                            return wanted.every(function(id) { return combination.includes(id); });
                        });

                        if(!$(this).data('label')) {
                            $(this).data('label', $(this).text());
                        }

                        var label = $(this).data('label');

                        $(this).prop('disabled', !possible).text(possible || label.endsWith(', sold out') ? label : label + ', sold out with your other choice');
                    });
                });
            });

            /*
             * Change currency as soon as one is chosen
             */
            $('.currency-submit').addClass('d-none');

            $(document).on('change', '.currency-form select', function() {
                $(this).closest('form').trigger('submit');
            });

            /*
             * Offer only the ways of delivering that go to the chosen country
             */
            var matchCountry = function() {
                var type = $('#use-address-billing').is(':checked') ? 'billing' : 'delivery';
                var country = $('[name="country[' + type + ']"]').val();

                $('.checkout-delivery-method').each(function() {
                    var countries = $(this).data('countries');
                    var goes = !countries || countries.split(' ').includes(country);

                    $(this).toggleClass('d-none', !goes).find('input').prop('disabled', !goes);
                });

                var offered = $('.checkout-delivery:enabled');

                $('.checkout-delivery-none').toggleClass('d-none', offered.length > 0);

                if(offered.length && !offered.filter(':checked').length) {
                    offered.first().prop('checked', true).trigger('change');
                }
            };

            if($('.checkout-delivery').length) {
                $(document).on('change', '.checkout-form [name^="country["], #use-address-billing', matchCountry);
                matchCountry();
            }

            /*
             * Stop a second click from placing a second order
             */
            $(document).on('submit', '.checkout-form', function() {
                $(this).find('.checkout-submit').prop('disabled', true);
            });

            /*
             * Coming back with the browser's button can restore the page as it was left
             */
            $(window).on('pageshow', function() {
                $('.checkout-submit').prop('disabled', false);
            });

        }
    }

    $(function () {
        window.nina.checkout.init();
    });

})(jQuery);
