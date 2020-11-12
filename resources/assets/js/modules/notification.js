import PNotify from "./pnotify";

window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.notification = {

        stack_center: {
            "dir1": "down",
            "dir2": "right",
            "firstpos1": ($(window).height() / 2) - 100,
            "firstpos2": ($(window).width() / 2) - (Number(PNotify.defaults.width.replace(/\D/g, '')) / 2)
        },

        stack_center_block: {
            "dir1": "down",
            "dir2": "right",
            "firstpos1": ($(window).height() / 2) - 100,
            "firstpos2": ($(window).width() / 2) - (Number(PNotify.defaults.width.replace(/\D/g, '')) / 2),
            'modal': true,
            'overlayClose': true
        },

        stack_bar_top: {"dir1": "down", "dir2": "right", "push": "top", "spacing1": 0, "spacing2": 0},

        dirty: false,
        is_clicked: false,

        confirmCallback: function confirmCallback(message, cb, href) {
            var notice = PNotify.alert({
                stack: window.nina.notification.stack_center,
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
                            window.nina.notification.successNoticePopup(response.message);
                            if(typeof cb === 'function') {
                                cb(response);
                            }
                        }
                        else {
                            window.nina.notification.errorNoticePopup('An error occurred');
                        }
                    }).fail(function(response) {
                        window.nina.notification.errorResponse(response);
                    });
                }
                else {
                    cb();
                }
            });

            notice.on('pnotify.cancel', function() {
            });
        },

        confirmRedirect: function confirmRedirect(message, href) {

            var notice = PNotify.alert({
                stack: window.nina.notification.stack_center,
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
        },

        dirtyConfirmation: function dirtyConfirmation(modal, message) {
            //Make sure we don't open multiple
            if($('.ui-pnotify:visible').length == 0) {

                var notice = PNotify.alert({
                    stack: window.nina.notification.stack_center,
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
                    window.nina.notification.dirty = false;
                    window.nina.notification.is_clicked = false;
                    modal.modal('hide');
                });

                notice.on('pnotify.cancel', function() {
                });
            }

            return false;
        },

        deleteConfirmation: function deleteConfirmation(url, message, cb) {

            var notice = PNotify.alert({
                stack: window.nina.notification.stack_center,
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
                            window.nina.notification.successNoticePopup(response.message);

                            if(cb) {
                                cb(response);
                            }

                            try {
                                $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                            }
                            catch(e) {}
                        }
                        else {
                            window.nina.notification.errorNoticePopup(response.message);
                        }
                    },
                    error: function(response, text_response, xhr) {
                        if(response.message)
                            window.nina.notification.errorNoticePopup(response.message);
                        if(response.responseJSON && response.responseJSON.message)
                            window.nina.notification.errorNoticePopup(response.responseJSON.message);
                        else
                            window.nina.notification.errorNoticePopup('An error occurred');
                    }
                });
            });

            notice.on('pnotify.cancel', function() {
            });

            return false;
        },

        deleteConfirmationRedirect: function deleteConfirmationRedirect(url, message) {

            //Make sure we don't open multiple
            if($('.ui-pnotify:visible').length == 0) {
                (new PNotify({
                    stack: window.nina.notification.stack_center,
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
        },

        errorResponse: function errorResponse(response) {

            if(response.message)
                window.nina.notification.errorNoticePopup(response.message);
            else if(response.responseJSON && response.responseJSON.message)
                window.nina.notification.errorNoticePopup(response.responseJSON.message);
            else if(response.responseText) {
                var response_object = JSON.parse(response.responseText)
                if (response_object instanceof Array) {
                    window.nina.notification.errorNoticePopup(response_object.join());
                }
                else if(response_object instanceof Object) {
                    window.nina.notification.errorNoticePopup($.map(response_object, function(v) { return v; }));
                }
                else {
                    window.nina.notification.errorNoticePopup(response_object);
                }
            }
            else
                window.nina.notification.errorNoticePopup('An error occurred');
        },

        waitingNoticePopup: function waitingNoticePopup(message, persist) {
            PNotify.removeAll();

            message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

            PNotify.success({
                stack: window.nina.notification.stack_center,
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
        },

        alertNoticePopup: function alertNoticePopup(message, persist) {
            PNotify.removeAll();

            message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

            var hide = persist ? false : true;

            PNotify.alert({
                stack: window.nina.notification.stack_center,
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
        },

        errorNoticePopup: function errorNoticePopup(message, persist) {
            PNotify.removeAll();

            message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

            var hide = persist ? false : true;

            PNotify.error({
                stack: window.nina.notification.stack_center,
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
        },

        successNoticePopup: function successNoticePopup(message, persist) {
            PNotify.removeAll();

            message = $.isArray(message) ? '<ul><li>' + message.join("</li><li>") + '</li></ul>' : message;

            var hide = persist ? false : true;

            PNotify.success({
                stack: window.nina.notification.stack_center,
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
        },

        uploadPopup: function uploadPopup() {
            PNotify.removeAll();

            PNotify.success({
                stack: window.nina.notification.stack_center,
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
        },

        uploadCompletePopup: function uploadCompletePopup(name) {
            PNotify.removeAll();

            PNotify.success({
                stack: window.nina.notification.stack_center,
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
        },

        processErrorResponse: function processErrorResponse(response, text_response, xhr) {
            if(response.message) {
                window.nina.notification.errorNoticePopup(response.message);
            }
            else if(response.responseJSON) {
                if(response.responseJSON.errors) {
                    var errors = [];

                    $.each(response.responseJSON.errors, function(index, error_data) {
                        errors = errors.concat(error_data);
                    });

                    window.nina.notification.errorNoticePopup(errors);
                }
                else if(response.responseJSON.message) {
                    window.nina.notification.errorNoticePopup(response.responseJSON.message);
                }
            }
            else if(response.responseText){
                var response_object = JSON.parse(response.responseText)
                if (response_object instanceof Array) {
                    window.nina.notification.errorNoticePopup(response_object.join());
                }
                else if(response_object instanceof Object) {
                    window.nina.notification.errorNoticePopup($.map(response_object, function(v) { return v; }));
                }
                else {
                    window.nina.notification.errorNoticePopup(response_object);
                }
            }
            else {
                window.nina.notification.errorNoticePopup('An error occurred');
            }
        },

        init: function init() {

            window.onbeforeunload = function() {
                if (window.nina.notification.dirty) {
                    return 'You have unsaved changes. Are you sure you wish to continue.';
                }
            }

        }

    }

    $(function () {
        window.nina.notification.init();
    });


})(jQuery);