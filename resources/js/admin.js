$.fn.dataTable.ext.errMode = function (e, settings, techNote, message ) {
    //errorNoticePopup('Your session has timed-out. Please login again.');
};

$().ready(function() {

    $('.hover-collapse').hover(
        function() {
            $(this).find('.collapse').collapse('show');
        }, function() {
            $(this).find('.collapse').collapse('hide');
        }
    );
});