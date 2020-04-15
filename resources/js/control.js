$().ready(function() {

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
});