(function () {
    var sidebar = document.getElementById('sidebar');
    var menu = document.querySelector('.menu-button');

    menu.addEventListener('click', function () {
        var open = sidebar.classList.toggle('open');
        menu.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.querySelector('.theme-button').addEventListener('click', function () {
        var dark = document.documentElement.dataset.theme
            ? document.documentElement.dataset.theme === 'dark'
            : matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = dark ? 'light' : 'dark';
        document.documentElement.dataset.theme = theme;
        try { localStorage.setItem('nina-docs-theme', theme); } catch (e) {}
    });

    var current = sidebar.querySelector('[aria-current]');
    if (current) current.scrollIntoView({ block: 'nearest' });

    document.querySelectorAll('.content table').forEach(function (table) {
        var wrap = document.createElement('div');
        wrap.className = 'table-wrap';
        table.parentNode.insertBefore(wrap, table);
        wrap.appendChild(table);

        if (table.rows.length > 12) {
            var filter = document.createElement('input');
            filter.className = 'filter';
            filter.type = 'search';
            filter.placeholder = 'Filter this table';
            filter.setAttribute('aria-label', 'Filter this table');
            wrap.parentNode.insertBefore(filter, wrap);
            filter.addEventListener('input', function () {
                var term = filter.value.toLowerCase();
                Array.prototype.forEach.call(table.tBodies[0].rows, function (row) {
                    row.hidden = term !== '' && row.textContent.toLowerCase().indexOf(term) === -1;
                });
            });
        }
    });

    document.querySelectorAll('pre').forEach(function (block) {
        if (!navigator.clipboard) return;
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'copy';
        button.textContent = 'Copy';
        button.addEventListener('click', function () {
            navigator.clipboard.writeText(block.querySelector('code').textContent).then(function () {
                button.textContent = 'Copied';
                setTimeout(function () { button.textContent = 'Copy'; }, 1500);
            }, function () {
                getSelection().selectAllChildren(block.querySelector('code'));
            });
        });
        block.appendChild(button);
    });

    var input = document.getElementById('search');
    var results = document.getElementById('results');
    var active = -1;

    function escapeHtml(text) {
        var element = document.createElement('div');
        element.textContent = text;
        return element.innerHTML;
    }

    function score(page, words) {
        var title = page.t.toLowerCase();
        var text = page.x.toLowerCase();
        var total = 0;
        var heading = null;

        for (var i = 0; i < words.length; i++) {
            var word = words[i];
            var found = 0;
            if (title.indexOf(word) !== -1) found += 20;
            page.h.forEach(function (item) {
                if (item[0].toLowerCase().indexOf(word) !== -1) {
                    found += 8;
                    if (!heading) heading = item;
                }
            });
            if (text.indexOf(word) !== -1) found += 2;
            if (!found) return null;
            total += found;
        }

        return { score: total, heading: heading };
    }

    function snippet(page, word) {
        var at = page.x.toLowerCase().indexOf(word);
        if (at === -1) return page.x.slice(0, 90);
        return (at > 30 ? '... ' : '') + page.x.slice(Math.max(0, at - 30), at + 70) + ' ...';
    }

    function show() {
        var words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
        active = -1;

        if (!words.length) {
            results.hidden = true;
            return;
        }

        var found = (window.NINA_DOCS_SEARCH || []).map(function (page) {
            var match = score(page, words);
            return match ? { page: page, match: match } : null;
        }).filter(Boolean).sort(function (a, b) { return b.match.score - a.match.score; }).slice(0, 10);

        results.innerHTML = found.length ? found.map(function (item) {
            var heading = item.match.heading;
            return '<li><a href="' + item.page.p + (heading ? '#' + heading[1] : '') + '"><strong>' + escapeHtml(item.page.t) + (heading ? ' &rsaquo; ' + escapeHtml(heading[0]) : '') + '</strong><small>' + escapeHtml(snippet(item.page, words[0])) + '</small></a></li>';
        }).join('') : '<li><a><small>Nothing found</small></a></li>';
        results.hidden = false;
    }

    input.addEventListener('input', show);
    input.addEventListener('focus', show);

    input.addEventListener('keydown', function (event) {
        var links = results.querySelectorAll('a[href]');
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            active = (active + (event.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
            links.forEach(function (link, index) { link.classList.toggle('active', index === active); });
        } else if (event.key === 'Enter' && links.length) {
            links[Math.max(active, 0)].click();
        } else if (event.key === 'Escape') {
            results.hidden = true;
            input.blur();
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.search')) results.hidden = true;
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === '/' && !/INPUT|TEXTAREA/.test(document.activeElement.tagName)) {
            event.preventDefault();
            input.focus();
        }
    });
})();
