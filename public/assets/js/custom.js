/*
 * Coasterra site behaviour that is not part of the template's script.js:
 * donation amount buttons, copy buttons and drag-and-drop upload boxes.
 */
(function () {
    'use strict';

    function rupiah(n) {
        return 'Rp ' + (Number(n) || 0).toLocaleString('id-ID');
    }

    // Donation amount presets fill the amount input.
    var amountInput = document.getElementById('donation-amount');
    var totalLabel = document.getElementById('donation-total');
    function syncTotal() {
        if (totalLabel && amountInput) totalLabel.textContent = rupiah(amountInput.value);
        document.querySelectorAll('.ct-amount').forEach(function (b) {
            b.classList.toggle('is-active', amountInput && String(b.dataset.amount) === String(amountInput.value));
        });
    }
    document.querySelectorAll('.ct-amount').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!amountInput) return;
            amountInput.value = btn.dataset.amount;
            syncTotal();
        });
    });
    if (amountInput) amountInput.addEventListener('input', syncTotal);

    // Copy buttons outside the share page (e.g. bank account number).
    if (!window.CT_CERT) {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.ct-copy[data-copy]');
            if (!btn) return;
            var el = document.querySelector(btn.dataset.copy);
            if (!el || !navigator.clipboard) return;
            navigator.clipboard.writeText(el.textContent.trim()).then(function () {
                var old = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(function () { btn.textContent = old; }, 1500);
            });
        });
    }

    // Bottom-left "X just donated" notification, cycling through recent
    // confirmed donations. Closing it hides it for the rest of the visit.
    (function () {
        var toast = document.getElementById('ct-donation-toast');
        var items = window.CT_DONATION_TOASTS || [];
        if (!toast || !items.length) return;
        try { if (sessionStorage.getItem('ct-toast-off') === '1') return; } catch (e) {}

        var title = toast.querySelector('.ct-toast-title');
        var text = toast.querySelector('.ct-toast-text');
        var when = toast.querySelector('.ct-toast-when');
        var link = toast.querySelector('.ct-toast-body');
        var i = 0, timer;

        function show() {
            var d = items[i % items.length];
            i++;
            title.textContent = d.name + ' donated ' + d.amount;
            text.textContent = d.campaign ? 'to ' + d.campaign : '';
            when.textContent = d.when || '';
            link.href = d.url || '#';
            toast.hidden = false;
            requestAnimationFrame(function () { toast.classList.add('is-visible'); });
            timer = setTimeout(hide, 6000);
        }
        function hide() {
            toast.classList.remove('is-visible');
            timer = setTimeout(function () { toast.hidden = true; timer = setTimeout(show, 9000); }, 400);
        }

        toast.querySelector('.ct-toast-close').addEventListener('click', function () {
            clearTimeout(timer);
            toast.classList.remove('is-visible');
            toast.hidden = true;
            try { sessionStorage.setItem('ct-toast-off', '1'); } catch (e) {}
        });

        timer = setTimeout(show, 4000);
    })();

    // Upload boxes: show the chosen file name(s) and highlight on drag.
    document.querySelectorAll('.ct-upload').forEach(function (box) {
        var input = box.querySelector('input[type="file"]');
        var text = box.querySelector('.ct-upload-text');
        if (!input || !text) return;
        var original = text.textContent;

        input.addEventListener('change', function () {
            var names = Array.prototype.map.call(input.files, function (f) { return f.name; });
            text.textContent = names.length ? names.join(', ') : original;
            box.classList.toggle('has-file', names.length > 0);
        });
        ['dragenter', 'dragover'].forEach(function (ev) {
            box.addEventListener(ev, function () { box.classList.add('is-dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            box.addEventListener(ev, function () { box.classList.remove('is-dragover'); });
        });
    });
})();
