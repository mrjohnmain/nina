$.fn.dataTable.ext.errMode = function (e, settings, techNote, message ) {
    //errorNoticePopup('Your session has timed-out. Please login again.');
};

require('select2/dist/js/select2.full.min.js');

Dropzone.autoDiscover = false;

import Admin from './components/Admin'

$().ready(function() {

    $('.hover-collapse').hover(
        function() {
            $(this).find('.collapse').collapse('show');
        }, function() {
            $(this).find('.collapse').collapse('hide');
        }
    );

    /*
     * Triggers observers on modals
     */
    $('.modal').on('shown.bs.modal', function () {
        prepareDropzone();
        autosize($('textarea'));
        $('select').select2();

        $('.tab-auto a:first').tab('show');
    });

    if($('#dashboard').length) {

        new Vue({
          el: '#dashboard',
          data: {
            title: 'This is the Admin Dashboard',
            totals: [
              { name: 'Products', count: 2 },
              { name: 'Categories', count: 5 },
              { name: 'Users', count: 3  }
            ]
          },
          template: '<Admin />',
          components: {
            Admin
          }
        });
    }

    /*
     * Add product option
     */
    $('.modal').on('click', '.product-attribute-add', function () {
        var index = $('.product-attribute-list .product-attribute').length;
        $.get($(this).data('url') + '?index=' + index, function(response) {
            $('.product-attribute-list').append(response);
            autosize($('textarea'));
            $('select').select2();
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
            autosize($('textarea'));
            $('select').select2();
        });

        return false;
    });

    prepareDropzone();
});


window.prepareDropzone = function () {
    $('.file-input').not('dz-clickable').each(function() {
        var parent = $(this).parents('form');
        var reference = $(this).data('id') + '-file';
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
            init: function() {

                if(Number.isInteger(reference)) {
                    $.getJSON(existing_url, function (response) {
                        $.each(response.data.images, function(image) {
                            var file = { name: image.name, size: image.size }
                            this.displayExistingFile(file, image.url, null, null, false);
                        });
                    });
                }

                this.on('sending', function(e) {
                    uploadPopup();
                    $('input[type=submit]').prop('disabled', true);
                });
                this.on('complete', function(e) {
                    $('input[type=submit]').prop('disabled', false);
                });
                this.on('success', function(file, response) {
                    uploadCompletePopup(file.name);
                    var id = reference + '-' + index++;

                    $(file.previewElement).attr('rel', id);
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'file_upload[]').addClass('file-upload-' + id).val(file.name));
                });
                this.on('removedfile', function(file) {
                    var id = $(file.previewElement).attr('rel');

                    parent.find('.file-upload-' + id).remove();
                    parent.append($('<input />').attr('type', 'hidden').attr('name', 'file_clear[]').addClass('file-clear-' + id).val(file.name));
                });
                this.on('error', function(file, response) {
                    if(response.message)
                        errorNoticePopup(response.message);
                    else
                        errorNoticePopup(response);

                    this.removeFile(file);
                });
                this.on('maxfilesexceeded', function(file) {
                    if(max_files == 1)
                        errorNoticePopup('You may only attach one file');
                    else
                        errorNoticePopup('You have reached the attachment limit. You may attach up to ' + max_files + ' files');
                });
            }
        });
    });
}