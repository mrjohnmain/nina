import DataTable from 'datatables.net-bs5';
import 'datatables.net-responsive-bs5';
import 'datatables.net-plugins/sorting/natural';

import Dropzone from 'dropzone';
import TomSelect from 'tom-select';
import flatpickr from 'flatpickr';

import 'tom-select/dist/css/tom-select.bootstrap5.css';
import 'dropzone/dist/dropzone.css';

// Admin libraries and plugins
import 'jquery-ui/ui/version';
import 'jquery-ui/ui/widget';
import 'jquery-ui/ui/widgets/mouse';
import 'jquery-ui/ui/widgets/sortable';

window.DataTable = DataTable;
window.dataTable = DataTable;

$.fn.dataTable.ext.errMode = (event, settings, techNote, message) => console.error(message);

// TinyMCE core, theme, icons, model and configured plugins.

window.Dropzone = Dropzone;
Dropzone.autoDiscover = false;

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

            window.nina.admin.prepareDropzone();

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

            $('.admin-table').not('.dataTable').dataTable();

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

            $('.page-update').on('change', '.template', function() {
                var url = '/admin/page/section-count/' + $(this).val();

                $.getJSON(url, function (response) {
                    var section_count = response.data;

                    for(var i = 1; i <= 4; i++) {
                        if(i <= section_count) {
                            $('.page-update .content-' + i).show();
                        }
                        else {
                            $('.page-update .content-' + i).hide();
                        }
                    }
                });
            });

            $('.sortable').sortable({
                start: function (event, ui) {
                    $(ui.item).addClass('modal-inhibit');

                },
                update: function (event, ui) {

                    var data = $(this).sortable('serialize');

                    $.ajax({
                        data: data,
                        type: 'POST',
                        url: $(this).data('url'),
                        success: function() {
                            $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                        }
                    });

                    return false;
                }
            });

            /*
             * Add category
             */
            $('form').off('click').on('click', '.category-add', function () {
                $.get($(this).data('url'), function(response) {
                    $('.category-list').append(response);
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Delete category
             */
            $('form').on('click', '.category-delete', function () {
                window.nina.notification.confirmCallback('Are you sure you wish to remove this category?', ()=> {
                    $(this).parents('.category-select-container').remove();
                });
            });

            /*
             * Add tag
             */
            $('form').off('click').on('click', '.tag-add', function () {
                $.get($(this).data('url'), function(response) {
                    $('.tag-list').append(response);
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            $('form').on('click', '.media-featured-select', function(e) {

                if($(this).hasClass('selected')) {
                    $(this).removeClass('selected');
                    $('.featured_media_id').val('');
                }
                else {
                    $('.media-featured-select').removeClass('selected');

                    $(this).addClass('selected');
                    $('.featured_media_id').val($(this).data('id'));
                }

                return false;

            });
        },

        prepareDropzone: function prepareDropzone() {
            $('.file-input-image').not('.dz-clickable').each(function() {
                var parent = $(this).parents('form');
                var id = $(this).data('id');
                var type = $(this).data('type');
                var single = $(this).data('single') ? true : false;
                var max_files = $(this).attr('data-max-files') || 100;
                var index = 1;
                var accepted_files = '.png, .gif, .jpg, .jpeg, .tif, .tiff, .ico';
                var existing_url = $(this).data('existing');

                $(this).dropzone({
                    url: $(this).data('url'),
                    createImageThumbnails: true,
                    addRemoveLinks: true,
                    maxFiles: max_files,
                    acceptedFiles: accepted_files,
                    dictDefaultMessage: "Drop files here to upload",
                    dictFallbackMessage: "Your browser does not support drag and drop file uploads",
                    dictFallbackText: "Please use the simple file uploader below to upload your files",
                    dictFileTooBig: "File is too big ({{filesize}}MB). Max filesize: {{maxFilesize}}MB",
                    dictInvalidFileType: "You cannot upload files of this type.",
                    dictRemoveFileConfirmation: 'Are you sure you wish to remove this file?',
                    renameFile: function (file) {
                        return id + '-' + file.name;
                    },
                    init: function() {
                        var dz = this;

                        if(id && existing_url) {
                            $.getJSON(existing_url, function (response) {
                                $.each(response.data, function(index, image) {
                                    image.accepted = true;
                                    image.preloaded = true;

                                    dz.files.push(image);
                                    dz.emit('addedfile', image);

                                    dz.createThumbnailFromUrl(
                                        image,
                                        dz.options.thumbnailWidth, 
                                        dz.options.thumbnailHeight,
                                        dz.options.thumbnailMethod, true, function (thumbnail) {
                                            dz.emit('thumbnail', image, thumbnail);
                                        }
                                    );

                                    dz.emit('complete', image);
                                });
                            });
                        }

                        this.on('sending', function(e) {
                            window.nina.notification.uploadPopup();
                            $('input[type=submit]').prop('disabled', true);
                        });
                        this.on('complete', function(e) {
                            $('input[type=submit]').prop('disabled', false);
                        });
                        this.on('addedfile', function(file) {

                            if(single && this.files.length > 1) {
                                this.removeFile(this.files[0]);
                            }

                            if(file.preloaded) {
                                $(file.previewElement).data('id', file.id);
                            }
                            else {
                                $(file.previewElement).data('id', id + '-' + file.name);
                            }

                            $(file.previewElement).data('index', index++);
                        });
                        this.on('success', function(file, response) {
                            window.nina.notification.uploadCompletePopup(file.name);

                            var filename = id + '-' + file.name;
                            var reference = $(file.previewElement).data('id');
                            var image_index = $(file.previewElement).data('index');

                            parent.append($('<input />').attr('type', 'hidden').attr('name', 'image-' + type + '[' + id + '][]').addClass('image-' + image_index).val(filename));
                            window.nina.notification.dirty = true;
                        });
                        this.on('removedfile', function(file) {
                            var reference = $(file.previewElement).data('id');
                            var image_index = $(file.previewElement).data('index');

                            parent.find('.image-' + image_index).remove();
                            parent.append($('<input />').attr('type', 'hidden').attr('name', 'image-' + type + '-delete[' + id + '][]').val(reference));
                            window.nina.notification.dirty = true;
                        });
                        this.on('error', function(file, response) {
                            if(response.message) {
                                window.nina.notification.errorNoticePopup(response.message);
                            }
                            else {
                                window.nina.notification.errorNoticePopup(response);
                            }

                            this.removeFile(file);
                        });
                        this.on('maxfilesexceeded', function(file) {
                            if(max_files == 1) {
                                window.nina.notification.errorNoticePopup('You may only attach one image');
                            }
                            else {
                                window.nina.notification.errorNoticePopup('You have reached the attachment limit. You may attach up to ' + max_files + ' images');
                            }
                        });
                    }
                });
            });

            $('.file-input-file').not('.dz-clickable').each(function() {
                var parent = $(this).parents('form');
                var id = $(this).data('id');
                var type = $(this).data('type');
                var max_files = $(this).attr('data-max-files') || 100;
                var index = 1;
                var accepted_files = '.doc, .docx, .pdf, .xls, .xlsx, .ppt, .pptx, .txt, .rtf, .zip';
                var existing_url = $(this).data('existing');

                $(this).dropzone({
                    url: $(this).data('url'),
                    createImageThumbnails: true,
                    addRemoveLinks: true,
                    maxFiles: max_files,
                    acceptedFiles: accepted_files,
                    dictDefaultMessage: "Drop files here to upload",
                    dictFallbackMessage: "Your browser does not support drag and drop file uploads",
                    dictFallbackText: "Please use the simple file uploader below to upload your files",
                    dictFileTooBig: "File is too big ({{filesize}}MB). Max filesize: {{maxFilesize}}MB",
                    dictInvalidFileType: "You cannot upload files of this type.",
                    dictRemoveFileConfirmation: 'Are you sure you wish to remove this file?',
                    renameFile: function (file) {
                        return id + '-' + file.name;
                    },
                    init: function() {
                        var dz = this;

                        if(id && existing_url) {
                            $.getJSON(existing_url, function (response) {
                                $.each(response.data, function(index, file) {
                                    file.accepted = true;
                                    file.preloaded = true;

                                    dz.files.push(file);
                                    dz.emit('addedfile', file);

                                    dz.emit('complete', file);
                                });
                            });
                        }

                        this.on('sending', function(e) {
                            window.nina.notification.uploadPopup();
                            $('input[type=submit]').prop('disabled', true);
                        });
                        this.on('complete', function(e) {
                            $('input[type=submit]').prop('disabled', false);
                        });
                        this.on('addedfile', function(file) {
                            if(file.preloaded) {
                                $(file.previewElement).data('id', file.id);
                            }
                            else {
                                $(file.previewElement).data('id', id + '-' + file.name);
                            }

                            $(file.previewElement).data('index', index++);
                        });
                        this.on('success', function(file, response) {
                            window.nina.notification.uploadCompletePopup(file.name);
                            var filename = id + '-' + file.name;
                            var reference = $(file.previewElement).data('id');
                            var file_index = $(file.previewElement).data('index');

                            parent.append($('<input />').attr('type', 'hidden').attr('name', 'file-' + type + '[' + id + '][]').addClass('file-' + file_index).val(filename));
                            window.nina.notification.dirty = true;
                        });
                        this.on('removedfile', function(file) {
                            var reference = $(file.previewElement).data('id');
                            var file_index = $(file.previewElement).data('index');

                            parent.find('.file-' + file_index).remove();
                            parent.append($('<input />').attr('type', 'hidden').attr('name', 'file-' + type + '-delete[' + id + '][]').val(reference));
                            window.nina.notification.dirty = true;
                        });
                        this.on('error', function(file, response) {
                            if(response.message)
                                window.nina.notification.errorNoticePopup(response.message);
                            else
                                window.nina.notification.errorNoticePopup(response);

                            this.removeFile(file);
                        });
                        this.on('maxfilesexceeded', function(file) {
                            if(max_files == 1)
                                window.nina.notification.errorNoticePopup('You may only attach one file');
                            else
                                window.nina.notification.errorNoticePopup('You have reached the attachment limit. You may attach up to ' + max_files + ' files');
                        });
                    }
                });
            });
        },

        init: function init() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.hover-collapse').hover(
                function() {
                    $(this).find('.collapse').each(function() { bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).show(); });
                }, function() {
                    $(this).find('.collapse').each(function() { bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide(); });
                }
            );

            $(document).on('keyup', '.key', function(e){ 
                var replaced = $(this).val().toLowerCase().replace(/[^a-z0-9\-]/, '-').replace(/\-+/, '-');
                $(this).val(replaced);
            });

            /*
             * Triggers observers on modals
             */
            $('.modal').on('shown.bs.modal', function (e) {

                window.nina.admin.initialiseSelects(this);

            });

            $('.tab-classic').on('shown.bs.tab', function() {

                window.nina.admin.prepareDropzone();

            });

            /*
             * Triggers observers on modals
             */
            $('.modal').on('loaded.bs.modal', function () {
                window.nina.admin.prepareDropzone();
                window.nina.admin.observe();
            });

            /*
             * Add related product
             */
            $('.modal').on('click', '.related-product-add', function () {
                $.get($(this).data('url'), function(response) {
                    $('.category-list').append(response);
                    window.nina.admin.observe();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Delete related product
             */
            $('.modal').on('click', '.related-product-delete', function () {
                window.nina.notification.confirmCallback('Are you sure you wish to remove this related product?', ()=> {
                    $(this).parents('.related-product-select-container').remove();
                });
            });


            /*
             * Add purchase url
             */
            $('.modal').on('click', '.purchase-url-add', function () {
                var index = $('.purchase-url-list .purchase-url').length;
                $.get($(this).data('url') + '?index=' + index, function(response) {
                    $('.purchase-url-list').append(response);
                    window.nina.admin.observe();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Add product attribute
             */
            $('.modal').on('click', '.product-attribute-add', function () {
                var index = $('.product-attribute-list .product-attribute').length;
                $.get($(this).data('url') + '?index=' + index, function(response) {
                    $('.product-attribute-list').append(response);
                    window.nina.admin.observe();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Add product option
             */
            $('.modal').on('click', '.product-option-add', function () {
                var index = $('.product-option-list .product-option').length;
                $.get($(this).data('url') + '?index=' + index, function(response) {
                    $('.product-option-list').append(response);
                    window.nina.admin.prepareDropzone();
                    window.nina.admin.observe();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Remove purchase URL
             */
            $('.modal').on('click', '.purchase-url-remove', function () {
                var parent = $(this).parents('form');
                var container = $(this).parents('.purchase-url');
                var id = $(this).data('id');

                window.nina.notification.confirmCallback('Are you sure you wish to remove this purchase url?', ()=> {
                    container.remove();
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'purchase_url_delete[]').addClass('purchase-url-delete-' + id).val(id));
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Remove product attribute
             */
            $('.modal').on('click', '.product-attribute-remove', function () {
                var parent = $(this).parents('form');
                var container = $(this).parents('.product-attribute');
                var id = $(this).data('id');

                window.nina.notification.confirmCallback('Are you sure you wish to remove this attribute?', ()=> {
                    container.remove();
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'product_attribute_delete[]').addClass('product-attribute-delete-' + id).val(id));
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Remove product option
             */
            $('.modal').on('click', '.product-option-remove', function () {
                var parent = $(this).parents('form');
                var container = $(this).parents('.product-option');
                var id = $(this).data('id');

                window.nina.notification.confirmCallback('Are you sure you wish to remove this option?', ()=> {
                    container.remove();
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'product_option_delete[]').addClass('product-option-delete-' + id).val(id));

                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Remove product category
             */
            $('.modal').on('click', '.product-category-remove', function () {
                var container = $(this).parents('.product-category');

                window.nina.notification.confirmCallback('Are you sure you wish to remove this category?', ()=> {
                    container.remove();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Add product option type value
             */
            $('.modal').on('click', '.product-option-type-value-add', function () {
                var index = $('.product-option-type-value-list .product-option-type-value').length;
                $.get($(this).data('url') + '?index=' + index, function(response) {
                    $('.product-option-type-value-list').append(response);
                    window.nina.admin.observe();
                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Remove product option type value
             */
            $('.modal').on('click', '.product-option-type-value-remove', function () {
                var parent = $(this).parents('form');
                var container = $(this).parents('.product-option-type-value');
                var id = $(this).data('id');

                window.nina.notification.confirmCallback('Are you sure you wish to remove this value?', ()=> {
                    container.remove();
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'product_option_type_value_delete[]').addClass('product-option-type-value-delete-' + id).val(id));

                    window.nina.notification.dirty = true;
                });

                return false;
            });

            /*
             * Add blacklist
             */
            $('.modal').on('click', '.form-blacklist-add', function () {
                $.get($(this).attr('href'), function(response) {
                    $('.blacklist-list').append(response)
                });

                return false;
            });

            /*
             * Remove blacklist
             */
            $('.modal').on('click', '.form-blacklist-remove', function () {
                window.nina.notification.confirmCallback('Are you sure you wish to remove this blacklist pattern?', ()=> {
                    $(this).parents('li').remove();
                });

                return false;
            });

            $('.modal').on('click', '.media-thumbnail', function(e) {

                $('.media-thumbnail.highlight').removeClass('highlight');
                $(this).addClass('highlight');

                $('.media-detail').data('url', $(this).attr('href'));
                window.nina.app.loadAjax($('.media-detail'));
                return false;

            });

            $('.modal').on('click', '.media-thumbnail-select', function(e) {

                if($(this).hasClass('selected')) {
                    $(this).removeClass('selected');

                    $('.media-embed .media-id-' + $(this).data('id')).remove();
                }
                else {
                    $(this).addClass('selected');

                    var input = $('<input />').attr('type', 'hidden').attr('name', 'media_id[]').addClass('media-id-' + $(this).data('id')).val($(this).data('id'));
                    $('.media-embed').append(input);
                }

                return false;

            });

            $('.modal').on('click', '.media-name-edit .submit', function(e) {

                var form = $(this).parents('.media-name-edit');
                var name = form.find('.name').val();
                var id = form.data('id');

                $.putJSON(form.data('url'), { 'name': name }, function(response) {

                    $('.media-name-' + id).html(name);

                    if(response.success) {
                        window.nina.notification.successNoticePopup(response.message);
                        $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                    }
                    else {
                        window.nina.notification.errorResponse(response);
                    }
                });

                return false;
            });

            /*
             * Media embed submit catch
             */
            $('.modal').on('submit', '.media-embed', function() {
                window.nina.notification.dirty = true;
                return true;
            });

            $('.admin-table').dataTable();

            window.nina.admin.showTab($('.search-tabs .nav-tabs li:first a').get(0));


            /*
             * Handles ajax form submission
             */
            $(document).on('submit', '.ajax-form-admin', function() {
                var form = $(this);

                $.ajax({
                    type: $(this).attr('method'),
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(response, text_response, xhr) {

                        if(xhr.status == 200 || response.success) {

                            window.nina.notification.successNoticePopup(response.message);

                            try {
                                $('.dataTable').not('.simple').dataTable().api().ajax.reload(null, false);
                            }
                            catch(e) {}

                            if(form.data('load')) {
                                $.each(form.data('load').split(' '), function(index, selector) {
                                    window.nina.app.loadAjax($(selector), function() {
                                        window.nina.admin.observe();
                                    });
                                });
                            }
                        }
                        else {
                            window.nina.notification.errorResponse(response);
                        }
                    },
                    error: function(response, text_response, xhr) {
                        window.nina.notification.errorResponse(response, text_response, xhr);
                    }
                });

                return false;
            });

            /*
             * Select all checkboxes in this group
             */
            $(document).on('click', 'input.select-all', function() {
                var checked = $(this).is(':checked');

                if($(this).data('select-all-target')) {
                    $.each($(this).parents('.select-all-container').find($(this).data('select-all-target')), function(id, checkbox) {
                        if(!$(checkbox).is(':disabled'))
                            $(checkbox).prop('checked', checked);
                    });
                }
                else {
                    $.each($(this).parents('.select-all-container').find('input[type=checkbox]:not(.select-all-ignore)'), function(id, checkbox) {
                        if(!$(checkbox).is(':disabled'))
                            $(checkbox).prop('checked', checked);
                    });
                }
            });

            /*
             * Select all checkboxes in this group
             */
            $(document).on('click', 'a.select-all', function() {
                $.each($(this).parents('.select-all-container').find('input[type=checkbox]:not(.select-all-ignore)'), function(id, checkbox) {
                    if(!$(checkbox).is(':disabled'))
                        $(checkbox).prop('checked', true);
                });

                return false;
            });
            
            /*
             * Deselect all checkboxes in this group
             */
            $(document).on('click', 'a.deselect-all', function() {
                $.each($(this).parents('.select-all-container').find('input[type=checkbox]'), function(id, checkbox) {
                    if(!$(checkbox).is(':disabled'))
                        $(checkbox).prop('checked', false);
                });

                return false;
            });
            
            /*
             * Toggle parent categories
             */
            $(document).on('change', '.category-select', function() {
                if($(this).is(':checked')) {
                    if($(this).data('parent-reference')) {

                        if(isNaN($(this).data('parent-reference'))) {
                            var ids = $(this).data('parent-reference').split('-');

                            $.each(ids, function(index, id) {
                                $('#category-' + id).prop('checked', true);
                            });
                        }
                        else {
                            $('#category-' + $(this).data('parent-reference')).prop('checked', true);
                        }
                    }
                }
                else {
                    $(this).parents('li:first').find('input[type=checkbox]').prop('checked', false);
                }
            });

            /*
             * User level logic
             */
            $(document).on('change', '.user-level', function() {
                if(parseInt($(this).val()) > 1) {
                    $('.user-admin-notifications').show();
                }
                else {
                    $('.user-admin-notifications').hide();
                }
            });

            /*
             * All categories logic
             */
            $(document).on('change', '.all-categories', function() {
                if($(this).is(':checked')) {
                    $('.category-container').slideUp();
                }
                else {
                    $('.category-container').slideDown();
                }
            });

            /*
             * Google container visibility
             */
            $(document).on('change', '.google-toggle', function() {
                if($(this).is(':checked')) {
                    $('.google-container').show();
                }
                else {
                    $('.google-container').hide();
                }
            });

            /*
             * Submit catch
             */
            $(document).on('submit', '.full-screen-edit', function() {

                if($(this)[0].checkValidity()) {
                    window.nina.notification.dirty = false;
                    window.nina.notification.is_clicked = false;
                    return true;
                }

                return false;
            });

            $(document).on('submit', '.image-modifier-create', function(e) {
                $(this).find('.btn').prop('disabled', true);
                window.nina.notification.successNoticePopup('Processing...');

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(response, text_response, xhr) {
                        if(xhr.status == 200) {
                            window.nina.notification.dirty = false;

                            $('.modifier-container').html(response);
                        }
                        else {
                            window.nina.notification.errorNoticePopup('Unable to modify images');
                        }
                    },
                    error: function(response, text_response, xhr) {
                        window.nina.notification.errorResponse(response);
                    }
                });

                return false;
            });


            $(document).on('submit', '.core-search', function(e) {
                
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(response, text_response, xhr) {
                        if(xhr.status == 200) {
                            $('.core-search-container').html(response);

                            window.nina.admin.showTab($('.search-tabs .nav-tabs li:first a').get(0));

                            if($('.search-tabs table').length) {
                                $('.search-tabs table').dataTable();
                            }
                        }
                        else {
                            window.nina.notification.errorResponse('Unable to load search results');
                        }
                    },
                    error: function(response, text_response, xhr) {
                        window.nina.notification.errorResponse(response);
                    }
                });

                return false;
            });

            $('.core-search').on('click', '.clear', function(e) {
                $.post($(this).attr('href'), function() {
                    $('.core-search .search-term').val('');
                    $('.core-search-container').empty();
                })

                return false;
            });

            $('.registration-token-list').on('click', '.resend', function() {
                var url = $(this).attr('href');

                window.nina.notification.confirmCallback('Are you sure you wish to resend this registration token?', function() {
                    $.post(url, function() {
                        window.nina.app.loadAjax($('.registration-token-list'));
                    });
                });

                return false;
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