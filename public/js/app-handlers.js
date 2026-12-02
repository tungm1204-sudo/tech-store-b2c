(function () {
    'use strict';

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || typeof form.getAttribute !== 'function') {
            return;
        }
        var msg = form.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) {
            event.preventDefault();
        }
    });

    document.addEventListener('click', function (event) {
        var target = event.target;
        if (!target || typeof target.closest !== 'function') {
            return;
        }
        var trigger = target.closest('[data-confirm-click]');
        if (!trigger) {
            return;
        }
        var msg = trigger.getAttribute('data-confirm-click');
        if (msg && !window.confirm(msg)) {
            event.preventDefault();
        }
    });

    document.addEventListener('change', function (event) {
        var el = event.target;
        if (!el || typeof el.getAttribute !== 'function') {
            return;
        }
        if (el.getAttribute('data-auto-submit') === 'true' && el.form) {
            el.form.submit();
        }
    });
})();
