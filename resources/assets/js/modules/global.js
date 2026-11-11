import $ from 'jquery';
import autosize from 'autosize';
import dayjs from 'dayjs';

window.$ = window.jQuery = $;
window.autosize = autosize;
window.dayjs = dayjs;

// Function to detect touch devices
function is_touch_device() {
    return 'ontouchstart' in window // works on most browsers
        || 'onmsgesturechange' in window; // works on ie10
};

window.addEventListener("dragover", function(e){
  e = e || event;
  e.preventDefault();
},false);

window.addEventListener("drop", function(e){
  e = e || event;
  e.preventDefault();
},false);

$.fn.dataTable.ext.errMode = function (e, settings, techNote, message ) {
    //window.nina.notification.errorNoticePopup('Your session has timed-out. Please login again.');
};

$.fn.redraw = function() {
    return this.hide(0, function() {
        $(this).show();
    });
};