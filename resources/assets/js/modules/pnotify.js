const PNotify = require('pnotify/dist/umd/PNotify');
require('pnotify/dist/umd/PNotifyButtons');
require('pnotify/dist/umd/PNotifyHistory');
require('pnotify/dist/umd/PNotifyConfirm');

PNotify.defaults.styling = 'bootstrap4';
PNotify.defaults.icons = 'fontawesome5';

/*
import assign from 'lodash/assign';

assign(PNotify.styling.bootstrap4, {
    actionBar: 'ui-pnotify-confirm-ml',
    promptBar: 'ui-pnotify-confirm-ml',
    btn: 'btn btn-secondary btn-sm mx-1',
    btnPrimary: 'btn btn-primary btn-sm mx-1',
    input: 'form-control'
});
*/

export default PNotify;
