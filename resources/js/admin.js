$.fn.dataTable.ext.errMode = function (e, settings, techNote, message ) {
    //errorNoticePopup('Your session has timed-out. Please login again.');
};

require('select2/dist/js/select2.full.min.js');
require('dropzone/dist/min/dropzone.min.js');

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

        $('.tab-auto a:first').tab('show');
    });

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

    prepareDropzone();
});


function prepareDropzone() {
    $('.file-input:visible').each(function() {
        if(!$(this).hasClass('dz-clickable')) {
            var preview_container = '#file-preview-' + $(this).data('id');
            var parent = $(this).parents('form');
            var reference = $(this).data('id') + '-file';
            var max_files = $(this).attr('data-max-files') || 100;
            var index = 1;
            var accepted_files = '.png, .gif, .jpg, .jpeg, .tif, .tiff, .ico';

            $(this).dropzone({
                url: $(this).attr('href'),
                createImageThumbnails: false,
                maxFiles: max_files,
                acceptedFiles: accepted_files,
                dictDefaultMessage: "Drop files here to upload",
                dictFallbackMessage: "Your browser does not support drag and drop file uploads",
                dictFallbackText: "Please use the simple file uploader below to upload your files",
                dictFileTooBig: "File is too big ({{filesize}}MB). Max filesize: {{maxFilesize}}MB",
                dictInvalidFileType: "You cannot upload files of this type.",
                dictRemoveFileConfirmation: 'Are you sure you wish to clear this file?',
                previewTemplate: "<table class=\"dz-preview dz-file-preview\">\n  <tr class=\"dz-details\">\n    <td class=\"dz-filename\"><span data-dz-name></span></td>\n    <td class=\"dz-size\"><span data-dz-size></span></td>\n<td><a href=\"#\" class=\"dz-remove\" data-dz-remove=\"\">clear</a></td>  </tr>\n <tr><td colspan=\"3\" class=\"dz-progress\"><span class=\"dz-upload\" data-dz-uploadprogress></span></td></tr>\n  <tr><td colspan=\"3\" class=\"dz-error-message\"><span data-dz-errormessage></span></td></tr>\n</table>",
                init: function() {
                    this.on('sending', function(e) {
                        uploadPopup();
                        $('button[type=submit]').prop('disabled', true);
                    });
                    this.on('complete', function(e) {
                        $('button[type=submit]').prop('disabled', false);
                    });
                    this.on('success', function(file, response) {
                        uploadCompletePopup(file.name);
                        id = reference + '-' + index++;

                        $(file.previewElement).attr('rel', id);
                        parent.append($('<input />').attr('type', 'hidden').attr('name', 'file_upload[]').addClass('file-upload-' + id).val(file.name));
                    });
                    this.on('removedfile', function(file) {
                        id = $(file.previewElement).attr('rel');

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
                    this.on("maxfilesexceeded", function(file) {
                        if(max_files == 1)
                            errorNoticePopup('You may only attach one file');
                        else
                            errorNoticePopup('You have reached the attachment limit. You may attach up to ' + max_files + ' files');
                    });
                }
            });
        }
    });
}