/* Buttons show a spinner while the page is busy, and cannot be pressed twice.
   Wording: add data-loading="Signing in…" to the button. Opt out: data-no-loading. */
(function () {
    if (window.btnLoading) return;
    var files = /export|download|\.(pdf|xlsx?|csv|docx?|zip|jpe?g|png)(\?|$)/i;

    var css = document.createElement('style');
    css.textContent = '.is-loading,.is-loading:hover{cursor:progress!important;pointer-events:none!important;opacity:.75!important}'
        + '.btn-spin{display:inline-block;width:1em;height:1em;flex:none;vertical-align:-.14em;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;animation:btn-spin .7s linear infinite!important}'
        + '.btn-spin+span{margin-left:9px}@keyframes btn-spin{to{transform:rotate(360deg)}}'
        + '@media(prefers-reduced-motion:reduce){.btn-spin{animation-duration:2.4s!important}}';
    document.head.appendChild(css);

    function start(el) {
        if (el._was !== undefined) return;
        var text = el.getAttribute('data-loading') || 'Please wait…', box = el.getBoundingClientRect();
        el.classList.add('is-loading');
        el.setAttribute('aria-busy', 'true');
        if (el.tagName === 'INPUT') { el._was = el.value; el.value = text; }
        else {
            el._was = el.innerHTML;
            el.style.minWidth = box.width + 'px';
            el.style.minHeight = box.height + 'px';
            // Small icon buttons only have room for the spinner.
            el.innerHTML = '<i class="btn-spin" aria-hidden="true"></i>';
            var label = document.createElement('span');
            label.textContent = text;
            if (box.width >= 90) el.appendChild(label);
        }
        if (el.tagName !== 'A') el.disabled = true;
    }
    function stop(el) {
        if (el._was === undefined) return;
        if (el.tagName === 'INPUT') el.value = el._was; else el.innerHTML = el._was;
        el.style.minWidth = el.style.minHeight = '';
        delete el._was;
        el.classList.remove('is-loading');
        el.removeAttribute('aria-busy');
        if (el.tagName !== 'A') el.disabled = false;
    }
    window.btnLoading = { start: start, stop: stop };

    // Registered on window so a page's own checks run first and can cancel.
    window.addEventListener('submit', function (e) {
        var form = e.target, btn = e.submitter || form.querySelector('button[type=submit],button:not([type]),input[type=submit]');
        if (e.defaultPrevented) return;
        if (form._busy) { e.preventDefault(); return; }
        if (!btn || btn.disabled || btn.hasAttribute('data-no-loading') || (form.target && form.target !== '_self') || files.test(form.getAttribute('action') || '')) return;
        form._busy = true;
        // Wait a tick: a disabled button's own name and value would not be sent.
        setTimeout(function () { start(btn); }, 0);
    });

    window.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a.btn, a.lg-btn, a[class*="btn-"]');
        if (!a || e.defaultPrevented || e.button || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        var to = a.getAttribute('href') || '';
        if (!to || a.hash || a.target || a.hasAttribute('download') || a.hasAttribute('data-no-loading') || a.hasAttribute('data-bs-toggle')
            || a.origin !== location.origin || files.test(to)) return;
        start(a);
        setTimeout(function () { stop(a); }, 12000);
    });

    // Coming back with the browser's Back button shows the page as it was left.
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('.is-loading').forEach(stop);
        Array.prototype.forEach.call(document.forms, function (f) { f._busy = false; });
    });
})();
