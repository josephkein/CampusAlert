import { app, vapidKey } from '../firebase.js';
import { getMessaging, isSupported, register, onRegistered, onMessage } from '@firebase/messaging';

// The shared sidebar identifies authenticated responder pages.
let responderPage = document.querySelector('[data-responder-id]');

async function requestSystemNotification(payload) {
    if (Notification.permission !== 'granted') return;

    let workers = await navigator.serviceWorker.getRegistrations();
    let worker = workers.find(item => item.active?.scriptURL.includes('/firebase-messaging-sw.js'));

    // Let the worker check all tabs and avoid showing the same incident twice.
    if (worker?.active) {
        worker.active.postMessage({ type: 'CAMPUSALERT_NOTIFICATION', payload: payload });
    }
}

if (responderPage) {
    let enableButton = document.querySelector('#enable-notifications');
    let permissionMessage = document.querySelector('#push-permission-message');
    let logoutForm = document.querySelector('[data-push-logout]');
    let toast = document.querySelector('#notification-toast');
    let messaging;
    let toastTimer;
    let isLoggingOut = false;
    let isRegistering = false;

    function showPermissionMessage(message) {
        if (permissionMessage) {
            permissionMessage.textContent = message;
        }
    }

    async function saveDevice(registrationId) {
        if (isLoggingOut) return;

        let response = await fetch('/responder/notification-devices', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ registration_id: registrationId }),
        });

        let data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to save browser registration.');
        }
    }

    async function registerBrowser() {
        if (!messaging || isRegistering || isLoggingOut) return;

        isRegistering = true;
        if (enableButton) enableButton.disabled = true;
        showPermissionMessage('Registering your browser...');

        try {
            // The identifier arrives through onRegistered(), not as a return value.
            await register(messaging, { vapidKey: vapidKey });
        }
        catch (error) {
            console.error(error);
            isRegistering = false;
            if (enableButton) enableButton.disabled = false;
            showPermissionMessage('Unable to register your browser. Please try again.');
        }
    }

    async function refreshUnreadCount() {
        let response = await fetch('/responder/notifications/unread-count', {
            headers: { 'Accept': 'application/json' },
        });
        if (!response.ok) return false;

        let data = await response.json();

        // Another tab may have logged out or switched accounts.
        if (!data.success || String(data.user_id) !== responderPage.dataset.responderId) {
            return false;
        }

        document.querySelectorAll('[data-notification-unread-count]').forEach(element => {
            element.textContent = data.unread_count;
        });
        document.querySelectorAll('[data-notification-indicator]').forEach(element => {
            element.classList.toggle('hidden', data.unread_count === 0);
            element.classList.toggle('flex', data.unread_count > 0);
        });
        return true;
    }

    function showToast(payload) {
        let incidentId = payload.data?.incident_id;
        if (!toast || !/^\d+$/.test(incidentId ?? '')) return;

        document.querySelector('#notification-toast-title').textContent =
            payload.notification?.title ?? 'New incident reported';
        document.querySelector('#notification-toast-message').textContent =
            payload.notification?.body ?? 'A new campus incident is ready for review.';
        document.querySelector('#notification-toast-link').href =
            '/responder/active-incidents/' + encodeURIComponent(incidentId);

        clearTimeout(toastTimer);
        toast.hidden = false;
        toastTimer = setTimeout(() => { toast.hidden = true; }, 10000);
    }

    async function initializePush() {
        if (enableButton) enableButton.disabled = true;

        if (!window.isSecureContext || !('Notification' in window) || !await isSupported()) {
            showPermissionMessage('Live notifications need a supported browser and HTTPS (or localhost for development).');
            return;
        }

        messaging = getMessaging(app);

        onRegistered(messaging, async function (registrationId) {
            try {
                await saveDevice(registrationId);
                if (isLoggingOut) return;

                showPermissionMessage('Live notifications enabled.');
                if (enableButton) {
                    enableButton.textContent = 'Notifications enabled';
                    enableButton.disabled = true;
                }
            }
            catch (error) {
                console.error(error);
                showPermissionMessage('Unable to save browser registration. Please try again.');
                if (enableButton) enableButton.disabled = false;
            }
            finally {
                isRegistering = false;
            }
        });

        onMessage(messaging, async function (payload) {
            if (isLoggingOut) return;
            if (String(payload.data?.user_id) !== responderPage.dataset.responderId) return;

            try {
                if (!await refreshUnreadCount()) return;
                showToast(payload);
                if (document.visibilityState !== 'visible') {
                    await requestSystemNotification(payload);
                }
                document.dispatchEvent(new CustomEvent('incident-notification-received'));
            }
            catch (error) {
                console.error('Unable to refresh live notifications.', error);
            }
        });

        if (enableButton) {
            enableButton.disabled = false;
            enableButton.addEventListener('click', async function () {
                try {
                    let permission = Notification.permission;

                    // Request permission only after this deliberate click.
                    if (permission === 'default') {
                        permission = await Notification.requestPermission();
                    }

                    if (permission === 'granted') {
                        await registerBrowser();
                    }
                    else if (permission === 'denied') {
                        showPermissionMessage('Notifications are blocked. Allow them in your browser site settings.');
                    }
                    else {
                        showPermissionMessage('No permission was granted. You can try again when ready.');
                    }
                }
                catch (error) {
                    console.error(error);
                    showPermissionMessage('Unable to enable live notifications.');
                }
            });
        }

        // Refresh the saved registration on every responder page if already allowed.
        if (Notification.permission === 'granted') {
            await registerBrowser();
        }
        else if (Notification.permission === 'denied') {
            showPermissionMessage('Notifications are blocked. Allow them in your browser site settings.');
        }
    }

    if (toast) {
        document.querySelector('#notification-toast-close').addEventListener('click', function () {
            clearTimeout(toastTimer);
            toast.hidden = true;
        });
    }

    if (logoutForm) {
        logoutForm.addEventListener('submit', function () {
            isLoggingOut = true;
            // Laravel removes this browser using the identifier saved in the session.
        });
    }

    // Catch up if messages arrived while this tab was in the background.
    document.addEventListener('visibilitychange', async function () {
        if (document.visibilityState !== 'visible' || isLoggingOut) return;
        try {
            if (await refreshUnreadCount()) {
                document.dispatchEvent(new CustomEvent('incident-notification-received'));
            }
        }
        catch (error) {
            console.error('Unable to refresh unread notifications.', error);
        }
    });

    initializePush().catch(error => {
        console.error(error);
        showPermissionMessage('Unable to initialize live notifications.');
    });
}
else if (window.isSecureContext && 'Notification' in window && Notification.permission === 'granted') {
    // A visible public reporting tab also makes Firebase use foreground delivery.
    // Listen without asking permission or registering a new browser on public pages.
    async function listenOnPublicPage() {
        if (!await isSupported()) return;

        let messaging = getMessaging(app);
        onMessage(messaging, async function (payload) {
            try {
                let response = await fetch('/responder/notifications/unread-count', {
                    headers: { 'Accept': 'application/json' },
                });
                if (!response.ok) return;

                let data = await response.json();
                if (!data.success || String(data.user_id) !== String(payload.data?.user_id)) return;

                await requestSystemNotification(payload);
            }
            catch (error) {
                console.error('Unable to display a background incident notification.', error);
            }
        });
    }

    listenOnPublicPage().catch(error => console.error(error));
}
