import './jquery-setup';
import 'bootstrap';
import 'admin-lte/dist/js/adminlte.min.js';
import bsCustomFileInput from 'bs-custom-file-input';
import 'summernote/dist/summernote-lite.min.js';
import select2 from 'select2';
import $ from 'jquery';

select2(window, $);

$(function () {
    bsCustomFileInput.init();

    if ($('#summernote').length) {
        $('#summernote').summernote({
            height: 300,
        });
    }

    if ($('#tag_ids').length) {
        $('#tag_ids').select2({
            theme: 'bootstrap4',
            placeholder: 'Выберите теги',
            allowClear: true,
            width: '100%',
        });
    }
});
