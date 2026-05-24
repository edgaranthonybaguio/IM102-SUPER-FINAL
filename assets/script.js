/* assets/script.js */
(function () {
    function createWrapper(node, className) {
        if (!node || node.parentElement?.classList.contains(className)) return null;
        var wrapper = document.createElement('div');
        wrapper.className = className;
        node.parentNode.insertBefore(wrapper, node);
        wrapper.appendChild(node);
        return wrapper;
    }

    function alignForms() {
        document.querySelectorAll('form').forEach(function (form) {
            form.classList.add('aligned-form');
            if (!form.closest('.form-card')) {
                createWrapper(form, 'form-card');
            }
        });
    }

    function alignTables() {
        document.querySelectorAll('table').forEach(function (table) {
            if (!table.closest('.table-wrapper')) {
                createWrapper(table, 'table-wrapper');
            }
            table.classList.add('aligned-table');
        });
    }

    function insertPageHeaders() {
        var headings = Array.from(document.querySelectorAll('h1, h2, h3'));
        if (headings.length === 0) return;
        headings.forEach(function (heading) {
            heading.style.marginTop = '0';
            heading.style.marginBottom = '18px';
        });
    }

    function init() {
        document.body.classList.add('js-enabled');
        alignForms();
        alignTables();
        insertPageHeaders();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
