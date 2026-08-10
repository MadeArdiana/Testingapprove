document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-dismiss-alert]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var alert = btn.closest('.alert');
            if (alert) alert.remove();
        });
    });

    document.querySelectorAll('[data-reject-btn]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.closest('form').querySelectorAll('[data-barcode-file]').forEach(function (input) {
                input.disabled = true;
            });
        });
    });
});