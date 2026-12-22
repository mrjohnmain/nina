import $ from 'jquery';
import * as bootstrap from 'bootstrap';

import autosize from 'autosize';
import dayjs from 'dayjs';
import TomSelect from 'tom-select';
import flatpickr from 'flatpickr';
import '@fortawesome/fontawesome-free/css/all.min.css';

window.$ = window.jQuery = $;
window.bootstrap = bootstrap;
window.autosize = autosize;
window.dayjs = dayjs;
window.TomSelect = TomSelect;
window.flatpickr = flatpickr;


// These modules rely on the globals above and install the shared NINA helpers.
import './global.js';
import './accessibility.js';
import './notification.js';
import './control.js';

window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.app = {

        data_target_index: 1,

        init: function init() {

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
                if(jqxhr.status == 401 && $('#ajax-login').length > 0) {
                    bootstrap.Modal.getOrCreateInstance(document.querySelector('#ajax-login')).show();
                }
                else if(jqxhr.status == 403) {
                    window.nina.notification.errorNoticePopup('You do not have the necessary permissions to perform that action');
                }
                else if(jqxhr.status >= 500) {
                    window.nina.notification.errorNoticePopup('An error occurred');
                }
            });

            // Send CSRF token with AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('keydown', 'form', function(event) {
                if($(this).hasClass('auth')) {
                    return true;
                }

                return event.keyCode != 13 || event.target.localName == 'textarea' || !(event.target.localName == 'input' && $(event.target).attr('type') == 'text');
            });

            /*
             * Basically this is so that the change listener isn't active until at least one element has been clicked on as a modal launch triggers the change event
             */
            $(document).on('click', '.modal input, .modal select, .modal textarea, .full-edit-container input, .full-edit-container select, .full-edit-container textarea', function(e) {
                if(!$(e.target).is('.file_import')) {
                    window.nina.notification.is_clicked = true;
                }
            });

            /*
             * Catch navigation away
             */
            $(document).on('change', '.modal input, .modal select, .modal textarea, .full-edit-container input, .full-edit-container select, .full-edit-container textarea', function(e) {
                if(window.nina.notification.is_clicked && !$(e.target).is('.file_import')) {
                    window.nina.notification.dirty = true;
                }
            });

            $('.modal').not('.login-modal').on('hide.bs.modal', function(e) {
                //Prevent data picker submits from trying to close parent modals
                if($(e.target).hasClass('date-box')) {
                    return false;
                }

                //Sub-modals don't interfere with validation on parent
                if($(this).data('sub-modal')) {
                    return true;
                }

                if($(this).find('form').length > 0) {
                    if(window.nina.notification.dirty) {
                        window.nina.notification.dirtyConfirmation($(this), 'You have unsaved changes. Are you sure you wish to close this dialog?');
                        return false;
                    }
                }

                return true;
            });

            $(document).on('click', '.modal-toggle', function(e) {

                //Prevents actions triggered by things under the trigger
                e.preventDefault();
                e.stopPropagation();

                if($(this).hasClass('modal-inhibit')) {
                    $(this).removeClass('modal-inhibit');
                    return false;
                }

                var target_prefix = $(this).data('wide') ? '#remote-modal-wide' : '#remote-modal';

                for(var i = 1; i <= 3; i++) {
                    var target = target_prefix + '-' + i;

                    var normal_target = '#remote-modal-' + i;
                    var wide_target = '#remote-modal-wide-' + i;

                    if(!$(normal_target).hasClass('show') && !$(wide_target).hasClass('show')) {

                        const element = document.querySelector(target);

                        if (!element) {
                            console.error('Remote modal element not found:', target);
                            return false;
                        }

                        element.setAttribute('href', $(this).attr('href'));
                        $(element).data('full-width', $(this).data('full-width'));
                        $(element).data('sub-modal', $(this).data('sub-modal'));

                        bootstrap.Modal.getOrCreateInstance(element).show();

                        return false;
                    }
                }

                return false;
            });

            /*
             * Handles navigation on non-link elements
             */
            $(document).on('click', '.navigate', function() {
                window.location = $(this).attr('href');
            });

            $('.remote-modal').on('show.bs.modal', function (e) {
                var modal = $(this);

                if(!$(this).attr('href'))
                    return;

                $(this).find('.modal-content').load($(this).attr('href'), function() {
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

            /*
             * Resets window.nina.notification.dirty flag
             */
            $('.modal').on('shown.bs.modal', function (e) {

                if(!$(this).data('sub-modal')) {
                    window.nina.notification.is_clicked = false;
                    window.nina.notification.dirty = false;
                }

                // The admin module is only loaded on admin pages
                window.nina.admin?.showTab($(this).find('.tab-auto a:first').get(0));

                var dialog = $(this).find('.modal-dialog');

                if($(this).data('full-width')) {
                    dialog.addClass('full-width');
                    dialog.find('.full-width-toggle').html('&gt;&lt;');
                }
                else {
                    dialog.removeClass('full-width');
                    dialog.find('.full-width-toggle').html('&lt;&gt;');
                }
            });

            /*
             * Triggers observers on modals
             */
            $('.modal').on('loaded.bs.modal', function () {

                if($(this).find('.modal-dialog').hasClass('full-width')) {
                    $(this).find('.modal-dialog .full-width-toggle').html('&gt;&lt;');
                }
            });

            /*
             * Toggle full width
             */
            $('.modal').on('click', '.full-width-toggle', function() {
                var dialog = $(this).parents('.modal-dialog');

                if(dialog.hasClass('full-width')) {
                    dialog.removeClass('full-width');
                    dialog.find('.full-width-toggle').html('&lt;&gt;');
                }
                else {
                    dialog.addClass('full-width');
                    dialog.find('.full-width-toggle').html('&gt;&lt;');
                }
            });

            /*
             * Handles main form submission
             */
            $('body').on('submit', '.nina-form', function() {
                if($(this)[0].checkValidity()) {
                    window.nina.notification.dirty = false;
                    window.nina.notification.is_clicked = false;
                }
            });

            /*
             * Handles ajax form submission
             */
            $('body').on('submit', '.ajax-form', function() {
                var form = $(this);
                var modal = form.parents('.modal');

                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response, text_response, xhr) {
                        if(xhr.status == 200 || response.success) {
                            window.nina.notification.successNoticePopup(response.message);

                            if(!modal.data('sub-modal')) {
                                window.nina.notification.dirty = false;
                                window.nina.notification.is_clicked = false;
                            }

                            if (modal.length) {
                                bootstrap.Modal.getOrCreateInstance(modal.get(0)).hide();
                            }

                            if(form.data('load')) {
                                $.each(form.data('load').split(' '), function(index, selector) {
                                    window.nina.app.loadAjax($(selector));
                                });
                            }

                            if(form.data('reload')) {
                                window.location.reload();
                            }

                            // Keep the persistent success notice visible. The
                            // administrator can reload deliberately after reading it.
                        }
                        else {
                            window.nina.notification.errorResponse(response);
                        }
                    },
                    error: function(response, text_response, xhr) {
                        window.nina.notification.errorResponse(response);
                    }
                });

                return false;
            });

            /*
             * Handles ajax link
             */
            $(document).on('click', '.post-link', function() {
                window.nina.app.postTo($(this).attr('href'));

                return false;
            });

            $(document).on('click', '.ajax-link', function() {

                var trigger = $(this);

                if(trigger.data('confirmation')) {
                    window.nina.notification.confirmCallback($(this).data('confirmation'), function() {
                        window.nina.app.triggerHandle(trigger);
                    });

                    return false;
                }

                window.nina.app.triggerHandle(trigger);

                return false;
            });

            /*
             * Handles widget form submission
             */
            $('body').on('submit', '.widget-form', function() {
                var form = $(this);
                var container = $(this).parents('.widget');

                form.find('[type=submit]').prop('disabled', true);

                if(form.data('image')) {
                    $.ajax({ 
                        type: $(this).attr('method'),
                        url: $(this).attr('action'),
                        data: $(this).serialize(),
                        processData : false,
                        success: function(response, text_response, xhr) {
                            if(xhr.status == 200 || response.success) {

                                if(form.data('reset-form')) {
                                    form.trigger('reset');
                                }

                                if(form.data('hide-form')) {
                                    form.remove();
                                }

                                var img = $('<img />').attr('src', 'data:image/png;base64,'+response).attr('alt', form.find('.url').val()).addClass('img-fluid');

                                container.find('.widget-image-container h3').text(form.find('.url').val());
                                container.find('.widget-image-container .widget-image').html(img);

                                container.find('.widget-image-container').removeClass('d-none');
                            }
                            else {
                                window.nina.notification.errorResponse(response);
                            }

                            form.find('[type=submit]').prop('disabled', false);
                        },
                        error: function(response, text_response, xhr) {
                            window.nina.notification.errorResponse(response, text_response, xhr);

                            form.find('[type=submit]').prop('disabled', false);
                        }
                    });
                }
                else {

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
                                    bootstrap.Modal.getOrCreateInstance(form.parents('.modal').get(0)).hide();
                                }

                                if(form.data('load')) {
                                    $.each(form.data('load').split(' '), function(index, selector) {
                                        window.nina.app.loadAjax($(selector));
                                    });
                                }

                                if(form.data('message-inline')) {
                                    // Inside the app's body, for a widget that has one
                                    (container.find('.nina-app-body').first().length ? container.find('.nina-app-body').first() : container).append($('<div>').addClass('message').text(response.message));
                                }
                                else {
                                    window.nina.notification.successNoticePopup(response.message);
                                }

                            }
                            else {
                                window.nina.notification.errorResponse(response);
                            }

                            form.find('[type=submit]').prop('disabled', false);
                        },
                        error: function(response, text_response, xhr) {
                            window.nina.notification.errorResponse(response, text_response, xhr);

                            form.find('[type=submit]').prop('disabled', false);
                        }
                    });
                }

                return false;
            });

            /*
             * Handles cancels
             */
            $('body').on('click', '.cancel', function() {
                var trigger = $(this);
                window.nina.notification.confirmCallback('Are you sure you wish to cancel this action?', function() {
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
                window.nina.notification.deleteConfirmation(url, 'Are you sure you wish to delete this ' + type + '?', function() {
                    if(trigger.data('redirect')) {
                        window.location = trigger.data('redirect');
                    }
                    else {
                        trigger.parents('.record-container').remove();
                    }
                });

                return false;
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
            });

        },

        loadAjax: function loadAjax(selector, cb) {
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
                                window.nina.notification.errorNoticePopup(json_response.message);
                            else if(json_response && json_response.responseJSON && json_response.responseJSON.message)
                                window.nina.notification.errorNoticePopup(json_response.responseJSON.message);
                            else
                                window.nina.notification.errorNoticePopup('An error occurred');
                        }
                    });
                }
            });
        },

        /*
         * Follow a link that changes something, which must be a POST so that
         * another site cannot trigger it, and carry the CSRF token
         */
        postTo: function postTo(url) {
            $('<form method="post" />').attr('action', url)
                .append($('<input type="hidden" name="_token" />').val($('meta[name="csrf-token"]').attr('content')))
                .appendTo('body')
                .trigger('submit');
        },

        triggerHandle: function triggerHandle(trigger) {

            $.post(trigger.attr('href'), function(response) {

                if(response.success) {

                    window.nina.notification.successNoticePopup(response.message);

                    if(trigger.data('reload')) {
                        window.location.reload();
                    }
                }
                else {
                    window.nina.notification.errorResponse(response);
                }
            }).fail(function(response) {
                // Other failures are already reported for every request
                if(response.status == 422) {
                    window.nina.notification.errorResponse(response);
                }
            });
        }

    }

    // Most pages have none of these, so each widget's script only loads on pages that have it
    const widgetScripts = {
        '[data-nina-calendar]': () => import('./calendar.js'),
        '[data-nina-timer]': () => import('./timer.js'),
        '[data-nina-dice]': () => import('./dice.js'),
        '[data-nina-checklist]': () => import('./checklist.js'),
        '[data-nina-notes]': () => import('./notes.js'),
        '[data-nina-countdown], [data-nina-countdowns]': () => import('./countdown.js'),
        '[data-nina-hours]': () => import('./hours.js'),
        '[data-nina-poll]': () => import('./poll.js'),
    };

    window.nina.calendar = widgetScripts['[data-nina-calendar]'];
    window.nina.timer = widgetScripts['[data-nina-timer]'];

    /*
     * Start the widgets inside an element, such as one added to the page after it loaded
     */
    window.nina.widgets = function(root = document) {
        Object.entries(widgetScripts).forEach(([selector, script]) => {
            if(root.matches?.(selector) || root.querySelector(selector)) {
                script().then((widget) => widget.mountAll(root));
            }
        });
    };

    $(function () {
        window.nina.app.init();
        window.nina.widgets();

        // Widgets added to the page later, such as in a modal, start by themselves too
        new MutationObserver((changes) => changes.forEach((change) => change.addedNodes.forEach((node) => {
            if(node.nodeType === Node.ELEMENT_NODE) {
                window.nina.widgets(node);
            }
        }))).observe(document.body, { childList: true, subtree: true });
    });

})(jQuery);
