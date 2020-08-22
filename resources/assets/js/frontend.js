require('jquery-zoom');

$().ready(function() {
    $('.sidebar-menu').on('click', '.help-close', function() {
        var trigger = $(this);

        confirmCallback('Are you sure you wish to close this ticket?', function() {
            window.location = trigger.attr('href');
        });

        return false;
    });

    $('.sidebar-menu').on('click', '.help-reopen', function() {
        var trigger = $(this);

        confirmCallback('Are you sure you wish to reopen this ticket?', function() {
            window.location = trigger.attr('href');
        });

        return false;
    });

    $('.zoom').each(function() {
        $(this).zoom({ url: $(this).data('url') });
    });

});