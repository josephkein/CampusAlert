import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';
import test from 'node:test';

const source = fs.readFileSync('resources/js/responder/push-notification.js', 'utf8')
    .replace(/^import .*;\r?\n/gm, '');
const workerSource = fs.readFileSync('public/firebase-messaging-sw.js', 'utf8');
const flush = () => new Promise(resolve => setImmediate(resolve));

function browser({ responder = true, button = true, permission = 'default', supported = true } = {}) {
    const elements = new Map();
    const listeners = new Map();
    const requests = [];
    const events = [];
    const workerMessages = [];
    const calls = { registered: 0, permission: 0, messaging: 0, support: 0 };
    const callbacks = {};

    function element(selector) {
        const item = {
            textContent: '', hidden: true, disabled: false, href: '',
            dataset: { responderId: '1' }, content: 'test-csrf',
            listeners: new Map(), classes: new Set(),
            addEventListener(name, callback) { this.listeners.set(name, callback); },
        };
        item.classList = { toggle(name, enabled) { enabled ? item.classes.add(name) : item.classes.delete(name); } };
        elements.set(selector, item);
        return item;
    }

    if (responder) element('[data-responder-id]');
    if (button) element('#enable-notifications');
    for (const selector of ['#push-permission-message', '[data-push-logout]', '#notification-toast',
        '#notification-toast-title', '#notification-toast-message', '#notification-toast-link',
        '#notification-toast-close', '[data-notification-unread-count]', '[data-notification-indicator]',
        'meta[name="csrf-token"]']) element(selector);

    const notification = {
        permission,
        async requestPermission() {
            calls.permission++;
            this.permission = 'granted';
            return 'granted';
        },
    };
    const document = {
        visibilityState: 'visible',
        querySelector: selector => elements.get(selector) ?? null,
        querySelectorAll: selector => elements.has(selector) ? [elements.get(selector)] : [],
        addEventListener: (name, callback) => listeners.set(name, callback),
        dispatchEvent: event => events.push(event.type),
    };

    vm.runInNewContext(source, {
        document, window: { isSecureContext: true, Notification: notification }, Notification: notification,
        navigator: { serviceWorker: { async getRegistrations() {
            return [{ active: { scriptURL: 'https://campusalert.test/firebase-messaging-sw.js',
                postMessage(message) { workerMessages.push(message); } } }];
        } } },
        app: {}, vapidKey: 'public-key', console: { error() {} },
        getMessaging() { calls.messaging++; return {}; },
        async isSupported() { calls.support++; return supported; },
        onRegistered(messaging, callback) { callbacks.registered = callback; },
        onMessage(messaging, callback) { callbacks.message = callback; },
        async register() { calls.registered++; await callbacks.registered('browser-fid'); },
        async fetch(url, options) {
            requests.push({ url, options });
            return { ok: true, async json() { return { success: true, user_id: 1, unread_count: 3 }; } };
        },
        CustomEvent: class { constructor(type) { this.type = type; } },
        setTimeout: () => 1, clearTimeout() {},
    });

    return { elements, listeners, requests, events, calls, callbacks, notification, document, workerMessages };
}

test('permission is requested only after a click, then the FID is saved with CSRF', async () => {
    const page = browser();
    await flush();
    assert.equal(page.calls.permission, 0);
    assert.equal(page.calls.registered, 0);

    await page.elements.get('#enable-notifications').listeners.get('click')();
    assert.equal(page.calls.permission, 1);
    assert.equal(page.calls.registered, 1);
    const request = page.requests.find(request => request.options?.method === 'POST');
    assert.equal(request.url, '/responder/notification-devices');
    assert.deepEqual(JSON.parse(request.options.body), { registration_id: 'browser-fid' });
    assert.equal(request.options.headers['X-CSRF-TOKEN'], 'test-csrf');
    assert.equal(page.elements.get('#enable-notifications').disabled, true);
});

test('already granted permission refreshes registration on a dashboard without a button', async () => {
    const page = browser({ button: false, permission: 'granted' });
    await flush();
    assert.equal(page.calls.permission, 0);
    assert.equal(page.calls.registered, 1);
    assert.equal(page.requests.length, 1);
});

test('public pages and unsupported browsers never initialize messaging', async () => {
    const publicPage = browser({ responder: false });
    const unsupportedPage = browser({ supported: false });
    await flush();
    assert.equal(publicPage.calls.support, 0);
    assert.equal(publicPage.calls.messaging, 0);
    assert.equal(unsupportedPage.calls.messaging, 0);
    assert.equal(unsupportedPage.elements.get('#enable-notifications').disabled, true);
});

test('denied permission does not prompt again or register', async () => {
    const page = browser({ permission: 'denied' });
    await flush();
    await page.elements.get('#enable-notifications').listeners.get('click')();
    assert.equal(page.calls.permission, 0);
    assert.equal(page.calls.registered, 0);
});

test('foreground messages update the toast, unread count and notification page', async () => {
    const page = browser();
    await flush();
    await page.callbacks.message({
        notification: { title: '<b>Report</b>', body: '<img src=x onerror=alert(1)>' },
        data: { user_id: '1', incident_id: '42', url: 'https://untrusted.example' },
    });
    assert.equal(page.elements.get('#notification-toast').hidden, false);
    assert.equal(page.elements.get('#notification-toast-message').textContent, '<img src=x onerror=alert(1)>');
    assert.equal(page.elements.get('#notification-toast-link').href, '/responder/active-incidents/42');
    assert.equal(page.elements.get('[data-notification-unread-count]').textContent, 3);
    assert.ok(page.events.includes('incident-notification-received'));
    assert.equal(page.workerMessages.length, 0);

    page.elements.get('#notification-toast-close').listeners.get('click')();
    assert.equal(page.elements.get('#notification-toast').hidden, true);
});

test('a hidden responder requests a system popup when a public tab receives foreground delivery', async () => {
    const page = browser({ permission: 'granted' });
    await flush();
    page.document.visibilityState = 'hidden';
    await page.callbacks.message({ notification: { title: 'New incident' }, data: { user_id: '1', incident_id: '42' } });
    assert.equal(page.workerMessages.length, 1);
    assert.equal(page.workerMessages[0].type, 'CAMPUSALERT_NOTIFICATION');
    assert.equal(page.workerMessages[0].payload.data.incident_id, '42');
});

test('a public page can relay a push for the current responder without registering or prompting', async () => {
    const page = browser({ responder: false, permission: 'granted' });
    await flush();
    assert.equal(page.calls.registered, 0);
    assert.equal(page.calls.permission, 0);

    await page.callbacks.message({ data: { user_id: '2', incident_id: '42' } });
    assert.equal(page.workerMessages.length, 0);
    await page.callbacks.message({ data: { user_id: '1', incident_id: '42' } });
    assert.equal(page.workerMessages.length, 1);
});

test('messages for another responder and registration callbacks after logout are ignored', async () => {
    const page = browser();
    await flush();
    await page.callbacks.message({ data: { user_id: '2', incident_id: '42' } });
    assert.equal(page.requests.length, 0);
    assert.equal(page.elements.get('#notification-toast').hidden, true);

    page.elements.get('[data-push-logout]').listeners.get('submit')();
    await page.callbacks.registered('browser-fid');
    assert.equal(page.requests.length, 0);
});

test('the worker avoids duplicate notification payloads and restricts click destinations', async () => {
    const callbacks = {};
    const shown = [];
    const opened = [];
    const self = {
        location: { origin: 'https://campusalert.test' },
        addEventListener(name, callback) { callbacks[name] = callback; },
        registration: { showNotification(title, options) { shown.push({ title, options }); } },
        clients: {
            async matchAll() { return []; },
            async openWindow(url) { opened.push(url); },
        },
    };
    vm.runInNewContext(workerSource, {
        self, URL, importScripts() {},
        firebase: { initializeApp() {}, messaging() { return { onBackgroundMessage(callback) { callbacks.background = callback; } }; } },
    });

    await callbacks.background({ notification: { title: 'Already displayed by Firebase' } });
    assert.equal(shown.length, 0);
    await callbacks.background({ data: { title: 'Report', incident_id: '42', url: '/responder/active-incidents/42' } });
    assert.equal(shown.length, 1);

    let pending;
    const event = link => ({
        notification: { data: { FCM_MSG: { data: { url: link } } }, close() {} },
        stopImmediatePropagation() {}, waitUntil(promise) { pending = promise; },
    });
    callbacks.notificationclick(event('https://untrusted.example/responder/active-incidents/42'));
    assert.equal(opened.length, 0);
    callbacks.notificationclick(event('/admin/dashboard'));
    assert.equal(opened.length, 0);
    callbacks.notificationclick(event('/responder/active-incidents/42'));
    await pending;
    assert.deepEqual(opened, ['https://campusalert.test/responder/active-incidents/42']);
});

test('the worker displays one popup for public-only visibility and suppresses it for visible responders', async () => {
    const callbacks = {};
    const shown = [];
    let windows = [{ url: 'https://campusalert.test/', visibilityState: 'visible' }];
    const self = {
        location: { origin: 'https://campusalert.test' },
        addEventListener(name, callback) { callbacks[name] = callback; },
        registration: {
            async getNotifications({ tag }) { return shown.filter(item => item.options.tag === tag); },
            async showNotification(title, options) { shown.push({ title, options }); },
        },
        clients: { async matchAll() { return windows; } },
    };
    vm.runInNewContext(workerSource, {
        self, URL, importScripts() {},
        firebase: { initializeApp() {}, messaging() { return { onBackgroundMessage() {} }; } },
    });

    let pending;
    const event = (incidentId, origin = 'https://campusalert.test') => ({
        source: { url: origin + '/' },
        data: { type: 'CAMPUSALERT_NOTIFICATION', payload: {
            notification: { title: 'New incident', body: 'Medical emergency' }, data: { incident_id: incidentId },
        } },
        waitUntil(promise) { pending = promise; },
    });

    callbacks.message(event('42', 'https://untrusted.example'));
    assert.equal(pending, undefined);
    callbacks.message(event('42'));
    callbacks.message(event('42')); // Two tabs can relay the same push simultaneously.
    await pending;
    assert.equal(shown.length, 1);
    assert.equal(shown[0].options.data.url, '/responder/active-incidents/42');

    callbacks.message(event('42')); // An already displayed incident is not displayed again.
    await pending;
    assert.equal(shown.length, 1);

    windows = [{ url: 'https://campusalert.test/responder/dashboard', visibilityState: 'visible' }];
    callbacks.message(event('43'));
    await pending;
    assert.equal(shown.length, 1);
});
