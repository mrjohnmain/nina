/** For the admin pages that a site adds with Blade views. NINA's own are Vue ones, in ../panel */
import TomSelect from 'tom-select';
import flatpickr from 'flatpickr';

import 'tom-select/dist/css/tom-select.bootstrap5.css';

window.nina = window.nina || {};

(function ($) {
    'use strict';

    window.nina.admin = {

        initialiseSelects: function initialiseSelects(root = document) {
            root.querySelectorAll('select:not(.select-plain, .select-tags, .form-select)').forEach((select) => {
                if (select.tomselect) return;

                new TomSelect(select, {
                    create: false,
                    plugins: select.multiple ? ['remove_button'] : []
                });
            });
        },

        // Bootstrap 5 requires a real DOM element when creating a component.
        showTab: function showTab(element) {
            if (!element || !window.bootstrap?.Tab) {
                return;
            }

            window.bootstrap.Tab.getOrCreateInstance(element).show();
        },

        observe: function observe() {

            $('.tab-auto').each(function(tab) {
                if($(this).find('a.nav-link.active').length == 0) {
                    window.nina.admin.showTab($(this).find('a.nav-link:first').get(0));
                }
            });

            autosize($('textarea'));

            //Switch tab state
            if (window.location.hash) {
                const targetTab = document.querySelector("a[data-bs-target='" + window.location.hash + "']");
                const hrefTab = document.querySelector("a[href='" + window.location.hash + "']");

                if (targetTab) {
                    window.nina.admin.showTab(targetTab);
                }

                if (hrefTab) {
                    window.nina.admin.showTab(hrefTab);
                }
            }

            //Remember tab state
            $('ul.nav-tabs.state-save > li > a').on('shown.bs.tab', function(e) {
                e.preventDefault();

                if($(e.target).attr('data-bs-target')) {
                    //window.location.hash = $(e.target).attr('data-target');
                    history.replaceState({}, '', $(e.target).attr('data-bs-target'));
                }
                else if($(e.target).attr('href')) {
                    //window.location.hash = $(e.target).attr('href');
                    history.replaceState({}, '', $(e.target).attr('href'));
                }
            });

            window.nina.admin.initialiseSelects(document);

            // TinyMCE 8 no longer uses the old jQuery integration. Initialise
            // each textarea through the supported tinymce.init({ target }) API.
            const startEditors = (tinyMce) => {
                const editorPlugins = [
                    'advlist', 'anchor', 'autolink', 'charmap', 'code',
                    'directionality', 'emoticons', 'fullscreen', 'image',
                    'insertdatetime', 'link', 'lists', 'media', 'pagebreak',
                    'preview', 'searchreplace', 'visualblocks', 'visualchars',
                    'wordcount'
                ];

                const editorCommonOptions = {
                    license_key: window.NINA_TINYMCE_LICENSE_KEY || 'gpl',
                    plugins: editorPlugins,
                    invalid_elements: 'script',
                    font_size_formats: '8pt 9pt 10pt 11pt 12pt 13pt 14pt 15pt 16pt 17pt 18pt 20pt 22pt 24pt 36pt',
                    skin: window.nina.layout.isDark() ? 'oxide-dark' : 'oxide',
                    skin_url: '/vendor/mrjohnmain/nina/tinymce/skins/ui/' + (window.nina.layout.isDark() ? 'oxide-dark' : 'oxide'),
                    base_url: '/vendor/mrjohnmain/nina/tinymce',
                    height: 1000,
                    forced_root_block: 'p'
                };

                const initialiseEditors = (selector, options = {}) => {
                    document.querySelectorAll(selector).forEach((textarea) => {
                        if (textarea.dataset.tinymceInitialised === 'true') return;

                        const editorOptions = typeof options === 'function' ? options(textarea) : options;
                        tinyMce.init({
                            ...editorCommonOptions,
                            target: textarea,
                            ...editorOptions
                        });

                        textarea.dataset.tinymceInitialised = 'true';
                    });
                };

                initialiseEditors('textarea.editor', {
                    toolbar: 'preview | undo redo | styles fontfamily fontsize | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor emoticons | media link image | code'
                });

                initialiseEditors('textarea.editor-image', (textarea) => ({
                    toolbar: 'preview | undo redo | styles fontfamily fontsize | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor emoticons | media link image | code',
                    automatic_uploads: true,
                    images_upload_url: textarea.dataset.url,
                    images_reuse_filename: true,
                    relative_urls: false,
                    remove_script_host: false,
                    convert_urls: true
                }));

                initialiseEditors('textarea.editor-minimal', {
                    height: 380,
                    toolbar: 'styles | fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | link image'
                });

                initialiseEditors('textarea.editor-minimal-image', (textarea) => ({
                    height: 380,
                    toolbar: 'styles | fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | link image',
                    automatic_uploads: true,
                    images_upload_url: textarea.dataset.url,
                    images_reuse_filename: true,
                    relative_urls: false,
                    remove_script_host: false,
                    convert_urls: true
                }));
            };

            // The editor is the admin area's largest library, and many pages have none
            if (document.querySelector('textarea.editor, textarea.editor-image, textarea.editor-minimal, textarea.editor-minimal-image')) {
                import('./tinymce.js').then(() => startEditors(window.tinymce));
            }

            // Flatpickr replaces the old Bootstrap Datepicker and Tempus Dominus widgets.
            $('.datepicker input').each(function() {
                if (!this._flatpickr) {
                    flatpickr(this, {
                        dateFormat: 'd/m/Y',
                        allowInput: true,
                        disableMobile: true,
                        locale: { firstDayOfWeek: 1 }
                    });
                }
            });

            $('.datetimepicker-input').each(function() {
                if (!this._flatpickr) {
                    flatpickr(this, {
                        enableTime: true,
                        time_24hr: true,
                        dateFormat: 'd/m/Y H:i',
                        minuteIncrement: 5,
                        allowInput: true,
                        disableMobile: true
                    });
                }
            });

            $('.datepicker .input-group-text, .datetimepicker .input-group-text').off('click.ninaPicker').on('click.ninaPicker', function() {
                $(this).closest('.input-group').find('input').get(0)?._flatpickr?.open();
            });

            $('.reference-source').on('change keyup', function() {
                var container = $(this).parents('.reference-source-container');

                if(container.find('.reference-generate').length) {
                    var reference = $.map(container.find('.reference-source'), function(source) {
                        return $(source).val();
                    }).join('-').toLowerCase().replace(/[^a-z0-9\-]/gi, '-').replace(/\-+/gi, '-').replace(/^\-+|\-+$/g, '');

                    container.find('.reference-generate').val(reference);
                }
            });
        },

        init: function init() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /*
             * Triggers observers on modals
             */
            $('.modal').on('shown.bs.modal', function (e) {

                window.nina.admin.initialiseSelects(this);

            });

            /*
             * Triggers observers on modals
             */
            $('.modal').on('loaded.bs.modal', function () {
                window.nina.admin.observe();
            });

            // Prevent Bootstrap dialog from blocking focusin
            document.addEventListener('focusin', (e) => {
                if (e.target.closest(".tox-tinymce-aux, .moxman-window, .tam-assetmanager-root") !== null) {
                    e.stopImmediatePropagation();
               }
            });

            window.nina.admin.observe();

        }
    }

    $(function () {
        window.nina.admin.init();
    });

})(jQuery);