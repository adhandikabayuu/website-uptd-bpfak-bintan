(function () {
    'use strict';
    document.querySelectorAll('form[data-konfirmasi]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!window.confirm(f.dataset.konfirmasi)) e.preventDefault();
        });
    });

    if (!window.CKEDITOR) return;
    var C = window.CKEDITOR;
    document.querySelectorAll('textarea.editor').forEach(function (el) {
        C.ClassicEditor.create(el, {
            licenseKey: 'GPL',
            plugins: [C.Essentials, C.Paragraph, C.Heading, C.Bold, C.Italic, C.Underline, C.Link, C.List, C.BlockQuote, C.Table, C.TableToolbar, C.PasteFromOffice],
            toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'link', '|', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
            heading: { options: [
                { model: 'paragraph', title: 'Paragraf', class: 'ck-heading_paragraph' },
                { model: 'heading2', view: 'h2', title: 'Judul', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Subjudul', class: 'ck-heading_heading3' }
            ] },
            table: { contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'] }
        }).catch(function (err) { console.error(err); });
    });
})();
