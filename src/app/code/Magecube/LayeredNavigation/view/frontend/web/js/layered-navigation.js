(function () {
    const SELECTORS = {
        nav: '#magecube-layered-navigation',
        list: '#product-list',
        empty: '.message.info.empty',
        sidebar: '.sidebar-main'
    };

    function closestFilterLink(target) {
        return target.closest('[data-magecube-filter], .swatch-option, .pages a, .toolbar a, .modes a, .sorter a');
    }

    function replaceFromDocument(doc) {
        const nextNav = doc.querySelector(SELECTORS.nav);
        const currentNav = document.querySelector(SELECTORS.nav);
        if (nextNav && currentNav) {
            currentNav.replaceWith(nextNav);
        }

        const nextList = doc.querySelector(SELECTORS.list);
        const currentList = document.querySelector(SELECTORS.list);
        const nextEmpty = doc.querySelector(SELECTORS.empty);
        const currentEmpty = document.querySelector(SELECTORS.empty);

        if (nextList && currentList) {
            currentList.replaceWith(nextList);
        } else if (nextList && currentEmpty) {
            currentEmpty.replaceWith(nextList);
        } else if (nextEmpty && currentList) {
            currentList.replaceWith(nextEmpty);
        } else if (nextEmpty && currentEmpty) {
            currentEmpty.replaceWith(nextEmpty);
        }

        executeScripts(document.querySelector(SELECTORS.nav));
        executeScripts(document.querySelector(SELECTORS.list));

        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            const nav = document.querySelector(SELECTORS.nav);
            const list = document.querySelector(SELECTORS.list);
            if (nav) window.Alpine.initTree(nav);
            if (list) window.Alpine.initTree(list);
        }
    }

    function executeScripts(root) {
        if (!root) return;
        root.querySelectorAll('script').forEach((oldScript) => {
            const script = document.createElement('script');
            [...oldScript.attributes].forEach((attr) => script.setAttribute(attr.name, attr.value));
            script.textContent = oldScript.textContent;
            oldScript.replaceWith(script);
        });
    }

    async function loadUrl(url, push) {
        const status = document.getElementById('magecube-layered-status');
        document.body.classList.add('magecube-layered-loading');
        if (status) status.textContent = 'Updating products';
        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            replaceFromDocument(doc);
            if (push) {
                history.pushState({ magecubeLayered: true }, '', url);
            }
            const list = document.querySelector(SELECTORS.list);
            if (list) list.focus({ preventScroll: true });
            if (status) status.textContent = 'Products updated';
        } catch (e) {
            window.location.href = url;
        } finally {
            document.body.classList.remove('magecube-layered-loading');
        }
    }

    document.addEventListener('click', function (event) {
        if (!document.querySelector(SELECTORS.nav)) return;
        const link = closestFilterLink(event.target);
        if (!link || !link.href) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        loadUrl(link.href, true);
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-magecube-filter]')) return;
        event.preventDefault();
        const url = new URL(form.action || window.location.href, window.location.origin);
        const data = new FormData(form);
        data.forEach((value, key) => {
            if (key === 'price_from' || key === 'price_to') return;
            if (value) url.searchParams.set(key, String(value));
        });
        loadUrl(url.toString(), true);
    });

    document.addEventListener('change', function (event) {
        const field = event.target;
        if (!(field instanceof HTMLSelectElement)) return;
        if (!field.closest('.toolbar, .sorter, .limiter')) return;
        const url = new URL(window.location.href);
        if (field.name) {
            url.searchParams.set(field.name, field.value);
            loadUrl(url.toString(), true);
        }
    });

    window.addEventListener('popstate', function () {
        if (!document.querySelector(SELECTORS.nav)) return;
        loadUrl(window.location.href, false);
    });
})();
