/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

window._ = require( 'lodash' );;
window.$ = window.jQuery = require( 'jquery' );;
window.Popper = require('popper.js').default;

require('./bootstrap');
require('./vendor/datepicker'); //Only way I can get this to work
require('jquery-ui-sortable-npm');
require('chosen-js');
require('jqcloud2');
require('bootstrap4-toggle');

import moment from 'moment';
window.moment = moment;

require('tempusdominus-bootstrap-4');

$.fn.dataTable = require( 'datatables.net-bs4' );
require('startbootstrap-sb-admin-2/js/sb-admin-2.min.js');

import autosize from 'autosize';
global.autosize = autosize;

import PNotify from 'pnotify/dist/es/PNotify';
import PNotifyButtons from 'pnotify/dist/es/PNotifyButtons';
import PNotifyCallbacks from 'pnotify/dist/es/PNotifyCallbacks';
import PNotifyConfirm from 'pnotify/dist/es/PNotifyConfirm';

//window.Vue = require('vue');

PNotify.defaults.width = '360px;';
PNotify.defaults.styling = 'bootstrap4';

$.fn.datepicker.defaults.format = "mm/dd/yyyy";

$.fn.datetimepicker.Constructor.Default = $.extend({}, $.fn.datetimepicker.Constructor.Default, {
            icons: {
                time: 'far fa-clock',
                date: 'far fa-calendar',
                up: 'fas fa-arrow-up',
                down: 'fas fa-arrow-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'far fa-calendar-check',
                clear: 'fas fa-trash',
                close: 'fas fa-times'
            } });

var stack_center = {
        "dir1": "down",
        "dir2": "right",
        "firstpos1": ($(window).height() / 2) - 100,
        "firstpos2": ($(window).width() / 2) - 180
};

var stack_bar_top = { "dir1": "down", "dir2": "right", "push": "top", "spacing1": 0, "spacing2": 0 };

window.PNotify = PNotify;
window.stack_center = stack_center;
window.stack_bar_top = stack_bar_top;

window.dirty = false;
window.is_clicked = false;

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
    //errorNoticePopup('Your session has timed-out. Please login again.');
};

$.fn.redraw = function() {
    return this.hide(0, function() {
        $(this).show();
    });
};

$().ready(function() {

    $.postJSON = function(url, data, func, fail) { $.post(url, data, func, 'json').fail(fail); }
    $.putJSON = function(url, data, func, fail) {
        $.ajax({
           type: 'PUT',
           url: url,
           data: data,
           success: func,
           fail: fail
       });
    }

    $('.btn').on('click', function (e) {         
        if ($(this).prop('disabled')) {
            e.stopPropagation();
            return false;
        }

        return true;
    });

    $(window).on('focus', function() {
        $.getJSON('/ajax/ping', function() {});
    });

    $(document).ajaxError(function(event, jqxhr, settings, exception) {
        if(jqxhr.status == 401) {
            $('#ajax-login').modal('show');
        }
        else if(jqxhr.status == 403) {
            errorNoticePopup('You do not have the necessary permissions to perform that action');
        }
        else if(jqxhr.status >= 500) {
            errorNoticePopup('An error occurred');
        }
    });

    // Send CSRF token with AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('keydown', 'form', function(event) {
        return event.keyCode != 13 || event.target.localName == 'textarea';
    });

    /*
     * Basically this is so that the change listener isn't active until at least one element has been clicked on as a modal launch triggers the change event
     */
    $(document).on('click', '.modal input, .modal select, .modal textarea', function(e) {
        if(!$(e.target).is('.file_import')) {
            is_clicked = true;
        }
    });

    /*
     * Catch navigation away
     */
    $(document).on('change', '.modal input, .modal select, .modal textarea', function(e) {
        if(is_clicked && !$(e.target).is('.file_import')) {
            dirty = true;
        }
    });


    $('.modal').not('.login-modal').on('hide.bs.modal', function(e) {
        //Prevent data picker submits from trying to close parent modals
        if($(e.target).hasClass('date-box'))
            return false;

        if($(this).find('form').length > 0) {
            if(dirty) {
                dirtyConfirmation($(this), 'You have unsaved changes. Are you sure you wish to close this dialog?');
                return false;
            }
        }

        return true;
    });

    /*
     * Resets dirty flag
     */
    $('.modal').on('shown.bs.modal', function (e) {
        is_clicked = false;
        dirty = false;

        $('input[type=checkbox][data-toggle=toggle]').bootstrapToggle();
    });

    /*
     * Handles ajax form submission
     */
    $('body').on('submit', '.ajax-form', function() {
        var form = $(this);

        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response, text_response, xhr) {
                if(xhr.status == 200 || response.success) {
                    successNoticePopup(response.message);

                    dirty = false;
                    is_clicked = false;

                    form.parents('.modal').modal('hide');

                    try {
                        $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                    }
                    catch(e) {}

                    if(form.data('load')) {
                        $.each(form.data('load').split(' '), function(index, selector) {
                            loadAjax($(selector), function() {
                                $('.admin-table').dataTable();
                            });
                        });
                    }
                }
                else {
                    errorResponse(response);
                }
            },
            error: function(response, text_response, xhr) {
                processErrorResponse(response, text_response, xhr);
            }
        });

        return false;
    });

    /*
     * Handles ajax link
     */
    $(document).on('click', '.ajax-link', function() {

        $.getJSON($(this).attr('href'), function(response) {
            if(response.success) {
                successNoticePopup(response.message);
            }
            else {
                errorResponse(response);
            }
        });

        return false;
    });

    /*
     * Handles widget form submission
     */
    $('body').on('submit', '.widget-form', function() {
        var form = $(this);
        var container = $(this).parents('.widget');

        form.find('input[type=submit]').prop('disabled', true);

        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response, text_response, xhr) {
                if(xhr.status == 200 || response.success) {
                    if(form.data('reset-form')) {
                        form.trigger('reset');
                    }

                    if(form.data('hide-form')) {
                        form.remove();
                    }

                    if(form.data('hide-modal')) {
                        form.parents('.modal').modal('hide');
                    }

                    if(form.data('message-inline')) {
                        container.append($('<div>').addClass('message').append(response.message));
                    }
                    else {
                        successNoticePopup(response.message);
                    }

                    if(form.data('load')) {
                        $.each(form.data('load').split(' '), function(index, selector) {
                            loadAjax($(selector), function() {
                                $('.admin-table').dataTable();
                            });
                        });
                    }
                }
                else {
                    errorResponse(response);
                }

                form.find('input[type=submit]').prop('disabled', false);
            },
            error: function(response, text_response, xhr) {
                processErrorResponse(response, text_response, xhr);

                form.find('input[type=submit]').prop('disabled', false);
            }
        });

        return false;
    });

    /*
     * Handles cancels
     */
    $('body').on('click', '.cancel', function() {
        var trigger = $(this);
        confirmCallback('Are you sure you wish to cancel this action?', function() {
            window.location = trigger.attr('href');
        });

        return false;
    });

    /*
     * Handles deletes
     */
    $('body').on('click', '.delete', function() {
        var trigger = $(this);
        var url = trigger.attr('href');
        var type = trigger.data('type') ? trigger.data('type') : 'record';
        deleteConfirmation(url, 'Are you sure you wish to delete this ' + type + '?', function() {
            if(trigger.data('redirect')) {
                window.location = trigger.data('redirect');
            }
            else {
                trigger.parents('.record-container').remove();
            }
        });

        return false;
    });

    $('.remote-modal').on('show.bs.modal', function (e) {
        var trigger = $(e.relatedTarget);
        var modal = $(this);

        if(!trigger.attr('href'))
            return;

        $(this).find('.modal-content').load(trigger.attr('href'), function() {
            modal.trigger('loaded.bs.modal', []);
        });
    });

    $('.remote-modal').on('hidden.bs.modal', function () {
        if($(this).hasClass('remote-modal') && !$(this).hasClass('no-clear')) {
            $(this).removeData('bs.modal');
            $(this).find('.modal-content').empty();
        }

        if($('.modal:visible').length > 0) {
            $('body').addClass('modal-open');
        }
    });

    autosize($('textarea'));

    $('.cloud').each(function() {
        var parent = $(this);

        if($(this).data('url')) {
            $.getJSON($(this).data('url'), function(response) {
                var width = parent.data('width') ? parent.data('width') : 200;
                var height = parent.data('height') ? parent.data('height') : 200;
                parent.jQCloud(response.data, { width: width, height: height, 'steps': response.steps });
            });
        }
    });

    $(document).on('click', '.jqcloud-word', function() {
        if($(this).data('url'))
            window.location = $(this).data('url');

        return false;
    })
});

window.confirmCallback = function (message, cb, href) {
    var notice = PNotify.alert({
        stack: stack_center,
        title: 'Confirmation Needed',
        text: message,
        icon: 'fas fa-question-circle',
        hide: false,
        modules: {
            Confirm: {
                confirm: true
            },
            Buttons: {
                closer: false,
                sticker: false
            },
            History: {
                history: false
            }
        }
    });

    notice.on('pnotify.confirm', function() {
        if(typeof href !== 'undefined') {
            $.getJSON(href, function(response) {
                if(response.success) {
                    successNoticePopup(response.message);
                    if(typeof cb === 'function') {
                        cb(response);
                    }
                }
                else {
                    errorNoticePopup('An error occurred');
                }
            }).fail(function(response) {
                errorResponse(response);
            });
        }
        else {
            cb();
        }
    });

    notice.on('pnotify.cancel', function() {
    });
};

window.confirmRedirect = function(message, href) {

    var notice = PNotify.alert({
        stack: stack_center,
        title: 'Confirmation Needed',
        text: message,
        icon: 'fas fa-question-circle',
        animation: 'none',
        hide: false,
        modules: {
            Confirm: {
                confirm: true
            },
            Buttons: {
                closer: false,
                sticker: false
            },
            History: {
                history: false
            }
        }
    });

    notice.on('pnotify.confirm', function() {
        window.location = href;
    });

    notice.on('pnotify.cancel', function() {
    });

    return false;
};


window.dirtyConfirmation = function(modal, message) {
    //Make sure we don't open multiple
    if($('.ui-pnotify:visible').length == 0) {

        var notice = PNotify.alert({
            stack: stack_center,
            title: 'Confirmation Needed',
            text: message,
            icon: 'fas fa-question-circle',
            animation: 'none',
            hide: false,
            modules: {
                Confirm: {
                    confirm: true
                },
                Buttons: {
                    closer: false,
                    sticker: false
                },
                History: {
                    history: false
                }
            }
        });

        notice.on('pnotify.confirm', function() {
            dirty = false;
            is_clicked = false;
            modal.modal('hide');
        });

        notice.on('pnotify.cancel', function() {
        });
    }

    return false;
}

window.deleteConfirmation = function (url, message, cb) {

    var notice = PNotify.alert({
        stack: stack_center,
        title: 'Confirmation Needed',
        text: message,
        icon: 'fas fa-question-circle',
        animation: 'none',
        hide: false,
        modules: {
            Confirm: {
                confirm: true
            },
            Buttons: {
                closer: false,
                sticker: false
            },
            History: {
                history: false
            }
        }
    });

    notice.on('pnotify.confirm', function() {

        $.ajax({
            type: 'DELETE',
            url: url,
            success: function(response, text_response, xhr) {
                if(xhr.status == 200 || response.success) {
                    successNoticePopup(response.message);

                    if(cb) {
                        cb(response);
                    }

                    try {
                        $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                    }
                    catch(e) {}
                }
                else {
                    errorNoticePopup(response.message);
                }
            },
            error: function(response, text_response, xhr) {
                if(response.message)
                    errorNoticePopup(response.message);
                if(response.responseJSON && response.responseJSON.message)
                    errorNoticePopup(response.responseJSON.message);
                else
                    errorNoticePopup('An error occurred');
            }
        });
    });

    notice.on('pnotify.cancel', function() {
    });

    return false;
};

window.deleteConfirmationRedirect = function (url, message) {
    //Make sure we don't open multiple
    if($('.ui-pnotify:visible').length == 0) {
        (new PNotify({
            stack: stack_center,
            title: 'Confirmation Needed',
            text: message,
            icon: 'fas fa-question-circle',
            animation: 'none',
            hide: false,
            confirm: {
                confirm: true
            },
            buttons: {
                closer: false,
                sticker: false
            },
            history: {
                history: false
            }
        })).get().on('pnotify.confirm', function() {
            $('body').append($('<form />').attr('method', 'POST').attr('action', url).addClass('delete-trigger').append($('<input />').attr('type', 'hidden').attr('name', '_method').val('DELETE')));

            $('.delete-trigger').submit();
        }).on('pnotify.cancel', function() {
        });
    }

    return false;
};

window.errorResponse = function (response) {
    if(response.message)
        errorNoticePopup(response.message);
    else if(response.responseJSON && response.responseJSON.message)
        errorNoticePopup(response.responseJSON.message);
    else if(response.responseText) {
        var response_object = JSON.parse(response.responseText)
        if (response_object instanceof Array) {
            errorNoticePopup(response_object.join());
        }
        else if(response_object instanceof Object) {
            errorNoticePopup($.map(response_object, function(v) { return v; }));
        }
        else {
            errorNoticePopup(response_object);
        }
    }
    else
        errorNoticePopup('An error occurred');
};

window.waitingNoticePopup = function (message, persist) {
    PNotify.removeAll();

    message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

    PNotify.success({
        stack: stack_center,
        delay: 4000,
        hide: false,
        mouse_reset: false,
        title: 'Please Wait',
        text: message,
        textTrusted: true,
        animation: 'none',
        icon: 'fas fa-spinner fa-pulse',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.alertNoticePopup = function (message, persist) {
    PNotify.removeAll();

    message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

    var hide = persist ? false : true;

    PNotify.alert({
        stack: stack_center,
        delay: 4000,
        hide: hide,
        mouse_reset: false,
        title: 'Alert',
        text: message,
        textTrusted: true,
        animation: 'none',
        icon: 'fas fa-exclamation-triangle',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.errorNoticePopup = function (message, persist) {
    PNotify.removeAll();

    message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

    var hide = persist ? false : true;

    PNotify.error({
        stack: stack_center,
        delay: 4000,
        hide: hide,
        mouse_reset: false,
        title: 'Error',
        text: message,
        textTrusted: true,
        animation: 'none',
        icon: 'fas fa-skull-crossbones',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.successNoticePopup = function (message, persist) {
    PNotify.removeAll();

    message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

    var hide = persist ? false : true;

    PNotify.success({
        stack: stack_center,
        delay: 4000,
        hide: hide,
        mouse_reset: false,
        title: 'Thank You',
        text: message,
        textTrusted: true,
        animation: 'none',
        icon: 'fas fa-check',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.loadAjax = function (selector, cb) {
    $.each(selector, function() {
        var container = $(this);

        if(container.data('url')) {
            var url = container.data('url');

            if(container.data('qs')) {
                var joiner = url.indexOf('?') >= 0 ? '&' : '?';
                url = url + joiner + container.data('qs');
            }

            if(container.data('anchor')) {
                url = url + '#' + container.data('anchor');
            }

            container.load(url, function(response, text_response, xhr) {
                if(xhr.status == 200) {
                    if(typeof cb === 'function') {
                        cb();
                    }
                }
                else {
                    var json_response = $.parseJSON(response);

                    if(json_response && json_response.message)
                        errorNoticePopup(json_response.message);
                    else if(json_response && json_response.responseJSON && json_response.responseJSON.message)
                        errorNoticePopup(json_response.responseJSON.message);
                    else
                        errorNoticePopup('An error occurred');
                }
            });
        }
    });
};

window.uploadPopup = function () {
    PNotify.removeAll();

    PNotify.success({
        stack: stack_center,
        mouse_reset: false,
        title: 'Uploading...',
        text: 'Upload in progress',
        animation: 'none',
        hide: false,
        icon: 'fas fa-sync fa-spin',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.uploadCompletePopup = function (name) {
    PNotify.removeAll();

    PNotify.success({
        stack: stack_center,
        mouse_reset: false,
        title: 'Upload Complete',
        text: name + ' uploaded successfully. File will be attached once the record is saved.',
        animation: 'none',
        delay: 4000 ,
        icon: 'fas fa-check',
        buttons: {
            closer_hover: false,
            sticker: false
        }
    });
};

window.onbeforeunload = function() {
    if (dirty) {
        return 'You have unsaved changes. Are you sure you wish to continue.';
    }
};

window.processErrorResponse = function(response, text_response, xhr) {
    if(response.message) {
        errorNoticePopup(response.message);
    }
    else if(response.responseJSON) {
        if(response.responseJSON.errors) {
            var errors = [];

            $.each(response.responseJSON.errors, function(index, error_data) {
                errors = errors.concat(error_data);
            });

            errorNoticePopup(errors);
        }
        else if(response.responseJSON.message) {
            errorNoticePopup(response.responseJSON.message);
        }
    }
    else if(response.responseText){
        var response_object = JSON.parse(response.responseText)
        if (response_object instanceof Array) {
            errorNoticePopup(response_object.join());
        }
        else if(response_object instanceof Object) {
            errorNoticePopup($.map(response_object, function(v) { return v; }));
        }
        else {
            errorNoticePopup(response_object);
        }
    }
    else {
        errorNoticePopup('An error occurred');
    }
}