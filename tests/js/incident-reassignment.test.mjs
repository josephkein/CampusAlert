import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';

function openPage() {
    const elements = {};

    for (const name of ['form', 'modal', 'button', 'close', 'cancel', 'save']) {
        elements['#reassign-responder-' + name] = {
            disabled: false,
            open: false,
            listeners: {},
            action: '/admin/all-incidents/12/reassign',
            addEventListener(event, callback) { this.listeners[event] = callback; },
            reset() { this.wasReset = true; },
            showModal() { this.open = true; },
            close() { this.open = false; },
        };
    }

    const alerts = [];
    const requests = [];
    let reloads = 0;
    let respond = async () => ({ ok: true, status: 200, json: async () => ({ success: true, message: 'Reassigned.' }) });
    const context = {
        console: { error() {} },
        document: {
            body: {},
            querySelector(selector) {
                if (selector === 'meta[name="csrf-token"]') return { content: 'test-csrf' };
                return elements[selector];
            },
        },
        FormData: class {
            constructor(form) { this.form = form; }
        },
        window: { location: { reload() { reloads++; } } },
        Swal: { async fire(options) { alerts.push(options); } },
        async fetch(url, options) {
            requests.push({ url, options });
            return respond();
        },
    };

    vm.runInNewContext(fs.readFileSync('resources/js/admin/incident-details.js', 'utf8'), context);

    return {
        elements, alerts, requests,
        get reloads() { return reloads; },
        setResponse(callback) { respond = callback; },
        trigger(name, event = 'click', details = {}) {
            return elements['#reassign-responder-' + name].listeners[event]({ preventDefault() {}, ...details });
        },
    };
}

test('Reassignment: opens a fresh dialog and allows cancellation', () => {
    const page = openPage();
    page.trigger('button');
    assert.equal(page.elements['#reassign-responder-form'].wasReset, true);
    assert.equal(page.elements['#reassign-responder-modal'].open, true);
    page.trigger('cancel');
    assert.equal(page.elements['#reassign-responder-modal'].open, false);
    assert.equal(page.requests.length, 0);
});

test('Reassignment: submits the form with CSRF and refreshes after success', async () => {
    const page = openPage();
    page.trigger('button');
    await page.trigger('form', 'submit');
    assert.equal(page.requests.length, 1);
    assert.equal(page.requests[0].url, '/admin/all-incidents/12/reassign');
    assert.equal(page.requests[0].options.method, 'POST');
    assert.equal(page.requests[0].options.headers['X-CSRF-TOKEN'], 'test-csrf');
    assert.equal(page.requests[0].options.body.form, page.elements['#reassign-responder-form']);
    assert.equal(page.elements['#reassign-responder-modal'].open, false);
    assert.equal(page.alerts[0].icon, 'success');
    assert.equal(page.reloads, 1);
});

test('Reassignment: validation errors stay inside the modal and keep the form open', async () => {
    const page = openPage();
    page.setResponse(async () => ({
        ok: false, status: 422,
        json: async () => ({ message: 'Invalid input.', errors: { reason: ['A reason is required.'] } }),
    }));
    page.trigger('button');
    await page.trigger('form', 'submit');
    assert.equal(page.alerts[0].icon, 'error');
    assert.equal(page.alerts[0].target, page.elements['#reassign-responder-modal']);
    assert.equal(page.alerts[0].text, 'A reason is required.');
    assert.equal(page.elements['#reassign-responder-modal'].open, true);
    assert.equal(page.elements['#reassign-responder-save'].disabled, false);
    assert.equal(page.reloads, 0);
});

test('Reassignment: a stale form warns the admin and refreshes the current incident', async () => {
    const page = openPage();
    page.setResponse(async () => ({
        ok: false, status: 409, json: async () => ({ message: 'This incident has changed.' }),
    }));
    page.trigger('button');
    await page.trigger('form', 'submit');
    assert.equal(page.alerts[0].icon, 'warning');
    assert.equal(page.elements['#reassign-responder-modal'].open, false);
    assert.equal(page.reloads, 1);
});

test('Reassignment: prevents duplicate submits and closing while saving', async () => {
    const page = openPage();
    let resolveResponse;
    page.setResponse(() => new Promise(resolve => { resolveResponse = resolve; }));
    page.trigger('button');
    const saving = page.trigger('form', 'submit');
    await page.trigger('form', 'submit');
    assert.equal(page.requests.length, 1);
    assert.equal(page.elements['#reassign-responder-save'].disabled, true);
    assert.equal(page.elements['#reassign-responder-cancel'].disabled, true);
    let prevented = false;
    page.trigger('modal', 'cancel', { preventDefault() { prevented = true; } });
    assert.equal(prevented, true);

    resolveResponse({ ok: true, status: 200, json: async () => ({ success: true }) });
    await saving;
    assert.equal(page.elements['#reassign-responder-save'].disabled, false);
});

test('Reassignment: network failures show an error and allow retrying', async () => {
    const page = openPage();
    page.setResponse(async () => { throw new Error('Network unavailable.'); });
    page.trigger('button');
    await page.trigger('form', 'submit');
    assert.equal(page.alerts[0].text, 'Network unavailable.');
    assert.equal(page.elements['#reassign-responder-save'].disabled, false);
    assert.equal(page.elements['#reassign-responder-modal'].open, true);
    assert.equal(page.reloads, 0);
});
