/* Admin shell: mobile menu, and phone-friendly tables. */
(function () {
    var body = document.body, opener = document.querySelector('[data-adm-open]'), side = document.getElementById('adm-side');

    function menu(open) {
        body.classList.toggle('adm-open', open);
        if (opener) opener.setAttribute('aria-expanded', open);
        if (open && side) side.querySelector('[data-adm-close]').focus();
        if (!open && opener && side && side.contains(document.activeElement)) opener.focus();
    }
    if (opener) opener.addEventListener('click', function () { menu(true); });
    document.querySelectorAll('[data-adm-close]').forEach(function (el) {
        el.addEventListener('click', function () { menu(false); });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && body.classList.contains('adm-open')) menu(false);
    });

    var current = side && side.querySelector('a.on[aria-current]');
    if (current) side.querySelector('nav').scrollTop = Math.max(0, current.offsetTop - 300);

    // On a phone each row becomes a card, with the column heading above each value.
    window.admStack = function (root) {
        root.querySelectorAll('table').forEach(function (t) {
            var heads = t.querySelectorAll('thead tr:last-child th');
            if (!heads.length || t.classList.contains('adm-stack')) return;
            t.classList.add('adm-stack');
            t.querySelectorAll('tbody tr').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) {
                    if (td.colSpan !== 1 || !heads[i] || (!td.children.length && !td.textContent.trim())) return;
                    var label = heads[i].textContent.replace(/\s+/g, ' ').trim();
                    td.setAttribute('data-label', label);
                    if (label.length > 18) td.classList.add('adm-long');
                });
            });
        });
    };
    var content = document.querySelector('.content');
    if (content) admStack(content);

    // Dialogs inside a scrolling table would be trapped in it.
    document.querySelectorAll('.table-responsive .modal').forEach(function (m) { body.appendChild(m); });
})();
