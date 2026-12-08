import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';

// Small browser mocks let us exercise the real page scripts without a server.
function element() {
    let text = '';

    return {
        value: '',
        disabled: false,
        innerHTML: '',
        listeners: {},
        addEventListener(type, callback) {
            this.listeners[type] = callback;
        },
        appendChild() {},
        set textContent(value) {
            text = String(value ?? '');
            this.innerHTML = text.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
        },
        get textContent() {
            return text;
        },
    };
}

const pages = [
    {
        name: 'All incidents',
        file: 'resources/js/admin/all-incidents.js',
        endpoint: '/admin/all-incidents',
        selectors: ['#all-incident', '#admin-incident-search', '#admin-incident-status', '#admin-incident-type', '#admin-incident-from', '#admin-incident-to', '#admin-incident-previous', '#admin-incident-next', '#admin-tbody', '#pageNo', '#showingPageNo'],
        filters: ['#admin-incident-status', '#admin-incident-type', '#admin-incident-from', '#admin-incident-to'],
        previous: '#admin-incident-previous',
        next: '#admin-incident-next',
        tbody: '#admin-tbody',
    },
    {
        name: 'Activity logs',
        file: 'resources/js/admin/activity-logs.js',
        endpoint: '/admin/activity-logs',
        selectors: ['#activity-logs', '#admin-activity-role', '#admin-activity-from', '#admin-activity-to', '#admin-activity-previous', '#admin-activity-next', '#activity-tbody', '#pageOf', '#pageShowing'],
        filters: ['#admin-activity-role', '#admin-activity-from', '#admin-activity-to'],
        previous: '#admin-activity-previous',
        next: '#admin-activity-next',
        tbody: '#activity-tbody',
    },
    {
        name: 'Active incidents',
        file: 'resources/js/responder/active-incidents.js',
        endpoint: '/responder/active-incidents',
        selectors: ['#incidents-active', '#incident-search', '#incident-status', '#incident_type', '#incident-assignment', '#active-previous', '#active-next', '#incident-length', '#total_incident', '#active-page-number'],
        filters: ['#incident-status', '#incident_type', '#incident-assignment'],
        previous: '#active-previous',
        next: '#active-next',
        tbody: '#incidents-active',
    },
];

function pageResponse(page, number = 1, rows = []) {
    const pagination = {
        current_page: number,
        last_page: 3,
        data: rows,
        total: 15,
        from: rows.length ? 1 : null,
        to: rows.length ? rows.length : null,
    };

    return page.name !== 'Activity logs'
        ? { success: true, incidents: pagination }
        : pagination;
}

function row(page, label) {
    if (page.name !== 'Activity logs') {
        return { id: 1, reference_code: label, created_at: '2026-12-03T01:00:00Z' };
    }

    return { id: 1, user_id: null, user: null, action: label, description: '', created_at: '2026-12-03T01:00:00Z' };
}

async function openPage(page, search = '') {
    const elements = Object.fromEntries(page.selectors.map(selector => [selector, element()]));
    const requests = [];
    const alerts = [];
    let handler = params => pageResponse(page, Number(params.get('page')));
    const context = {
        URLSearchParams,
        window: { location: { search: search } },
        console: { log() {}, error() {} },
        Swal: { fire: options => alerts.push(options) },
        setTimeout(callback) { callback(); return 1; },
        clearTimeout() {},
        document: {
            querySelector: selector => elements[selector],
            createElement: element,
        },
        async fetch(url) {
            if (url === '/incidentTypes') {
                return { ok: true, json: async () => [] };
            }

            const params = new URL('http://test' + url).searchParams;
            requests.push(params);
            const data = await handler(params);
            return { ok: true, json: async () => data };
        },
    };

    vm.runInNewContext(fs.readFileSync(page.file, 'utf8'), context);

    async function settle() {
        for (let turn = 0; turn < 25; turn++) {
            await Promise.resolve();
        }
    }

    await settle();

    return {
        elements, requests, alerts, settle,
        setHandler(callback) { handler = callback; },
        async trigger(selector, event = 'change') {
            elements[selector].listeners[event]();
            await settle();
        },
    };
}

for (const page of pages) {
    test(page.name + ': loads once and resets every filter to page one', async () => {
        const browser = await openPage(page);
        assert.equal(browser.requests.length, 1);

        for (const filter of page.filters) {
            await browser.trigger(page.next, 'click');
            assert.equal(browser.requests.at(-1).get('page'), '2');
            browser.elements[filter].value = 'test';
            await browser.trigger(filter);
            assert.equal(browser.requests.at(-1).get('page'), '1');
        }

        if (page.name === 'All incidents') {
            await browser.trigger(page.next, 'click');
            browser.elements['#admin-incident-search'].value = ' CA-2026-0001 ';
            await browser.trigger('#admin-incident-search', 'input');
            assert.equal(browser.requests.at(-1).get('page'), '1');
            assert.equal(browser.requests.at(-1).get('search'), 'CA-2026-0001');
        }
    });

    test(page.name + ': ignores an older response that arrives after a newer filter', async () => {
        const browser = await openPage(page);
        const waiting = [];
        browser.setHandler(() => new Promise(resolve => waiting.push(resolve)));
        await browser.trigger(page.filters[0]);
        await browser.trigger(page.filters[0]);

        waiting[1](pageResponse(page, 1, [row(page, 'NEW RESULT')]));
        await browser.settle();
        waiting[0](pageResponse(page, 1, [row(page, 'OLD RESULT')]));
        await browser.settle();

        assert.match(browser.elements[page.tbody].innerHTML, /NEW RESULT/);
        assert.doesNotMatch(browser.elements[page.tbody].innerHTML, /OLD RESULT/);
    });

    test(page.name + ': recovers when a requested page no longer exists', async () => {
        const browser = await openPage(page);
        browser.setHandler(params => {
            const data = pageResponse(page, Number(params.get('page')));
            const pagination = data.incidents ?? data;
            pagination.last_page = 1;
            return data;
        });

        await browser.trigger(page.next, 'click');
        assert.equal(browser.requests.at(-2).get('page'), '2');
        assert.equal(browser.requests.at(-1).get('page'), '1');
        assert.equal(browser.elements[page.previous].disabled, true);
        assert.equal(browser.elements[page.next].disabled, true);
        assert.match(browser.elements[page.tbody].innerHTML, /No .* found/);
    });

    test(page.name + ': escapes fetched text before inserting HTML', async () => {
        const browser = await openPage(page);
        browser.setHandler(() => pageResponse(page, 1, [row(page, '<script>alert(1)</script>')]));
        await browser.trigger(page.filters[0]);

        assert.match(browser.elements[page.tbody].innerHTML, /&lt;script&gt;/);
        assert.doesNotMatch(browser.elements[page.tbody].innerHTML, /<script>/);
    });
}

test('Activity logs: public reporters and unavailable users have readable labels', async () => {
    const page = pages[1];
    const browser = await openPage(page);
    browser.setHandler(() => pageResponse(page, 1, [row(page, 'Submitted Incident'), row(page, 'Logged In')]));
    await browser.trigger(page.filters[0]);

    assert.match(browser.elements[page.tbody].innerHTML, /Guest Reporter/);
    assert.match(browser.elements[page.tbody].innerHTML, /User unavailable/);
});

test('Active incidents: assignment is restored from the URL and preserved on the next page', async () => {
    const page = pages[2];
    const browser = await openPage(page, '?assignment=mine&status=accepted&page=2');
    assert.equal(browser.elements['#incident-assignment'].value, 'mine');
    assert.equal(browser.requests.at(-1).get('assignment'), 'mine');
    assert.equal(browser.requests.at(-1).get('status'), 'accepted');
    assert.equal(browser.requests.at(-1).get('page'), '2');

    await browser.trigger(page.next, 'click');
    assert.equal(browser.requests.at(-1).get('assignment'), 'mine');
    assert.equal(browser.requests.at(-1).get('page'), '3');

    browser.elements['#incident-assignment'].value = 'unassigned';
    await browser.trigger('#incident-assignment');
    assert.equal(browser.requests.at(-1).get('assignment'), 'unassigned');
    assert.equal(browser.requests.at(-1).get('page'), '1');
});

