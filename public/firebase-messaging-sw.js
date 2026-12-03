// Apply updated notification handling without waiting for every tab to close.
self.addEventListener('install', function (event) {
    event.waitUntil(self.skipWaiting());
});

let pendingNotifications = new Set();

// Firebase forwards pushes to pages whenever ANY CampusAlert tab is visible.
// A public reporting tab should not prevent a responder's Windows notification.
self.addEventListener('message', function (event) {
    if (event.data?.type !== 'CAMPUSALERT_NOTIFICATION') return;
    if (!event.source?.url || new URL(event.source.url).origin !== self.location.origin) return;

    let payload = event.data.payload;
    let incidentId = payload?.data?.incident_id;
    if (!/^\d+$/.test(incidentId ?? '')) return;

    let tag = 'incident-' + incidentId;
    if (pendingNotifications.has(tag)) return;
    pendingNotifications.add(tag);

    event.waitUntil((async function () {
        try {
            let windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
            let responderVisible = windows.some(client =>
                client.visibilityState === 'visible' && new URL(client.url).pathname.startsWith('/responder/')
            );
            if (responderVisible) return;

            let existing = await self.registration.getNotifications({ tag: tag });
            if (existing.length > 0) return;

            await self.registration.showNotification(payload.notification?.title ?? 'New incident reported', {
                body: payload.notification?.body ?? 'A new campus incident is ready for review.',
                tag: tag,
                data: { url: '/responder/active-incidents/' + incidentId },
            });
        }
        finally {
            pendingNotifications.delete(tag);
        }
    })());
});

// Register click handling before Firebase's own notification click listener.
self.addEventListener('notificationclick', function (event) {
    let notificationData = event.notification.data;
    let link = notificationData?.FCM_MSG?.data?.url ?? notificationData?.url;
    if (!link) return;

    let url = new URL(link, self.location.origin);
    if (url.origin !== self.location.origin) return;
    if (!/^\/responder\/(active-incidents|incident-history)\/\d+$/.test(url.pathname)) return;

    event.stopImmediatePropagation();
    event.notification.close();

    event.waitUntil((async function () {
        let windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        for (let client of windows) {
            if (new URL(client.url).origin === url.origin) {
                await client.navigate(url.href);
                return client.focus();
            }
        }
        return self.clients.openWindow(url.href);
    })());
});

// Public scripts are not processed by Vite, so use Firebase's browser compat files.
importScripts('https://www.gstatic.com/firebasejs/13.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/13.0.0/firebase-messaging-compat.js');

// Keep this public configuration in sync with resources/js/firebase.js.
firebase.initializeApp({
    apiKey: 'AIzaSyBch92nGpItFK53VjQ7duWqJmFtQNgm57Y',
    authDomain: 'campusalert-fa71c.firebaseapp.com',
    projectId: 'campusalert-fa71c',
    storageBucket: 'campusalert-fa71c.firebasestorage.app',
    messagingSenderId: '326735141467',
    appId: '1:326735141467:web:5bb84a2c044ea615b2fd7e',
});

let messaging = firebase.messaging();

messaging.onBackgroundMessage(function (payload) {
    // Firebase automatically displays messages that already have a notification payload.
    if (payload.notification) return;

    return self.registration.showNotification(payload.data?.title ?? 'New incident reported', {
        body: payload.data?.body ?? 'Open CampusAlert to review the new report.',
        tag: 'incident-' + (payload.data?.incident_id ?? 'new'),
        data: { url: payload.data?.url },
    });
});
