# Firebase responder notifications

The application keeps saved notifications in its existing `notifications` table. Firebase Cloud Messaging (FCM) delivers an alert to each registered responder browser. No service class or Laravel Notification channel is used.

## Server setup

1. Run `composer install` to install Google's PHP authentication library.
2. Run `php artisan migrate` to create `fcm_devices`.
3. In the Firebase project `campusalert-fa71c`, open Project settings > Service accounts and generate a service-account JSON key. Make sure the Firebase Cloud Messaging API is enabled and the account has permission to send FCM messages.
4. Save the JSON as `storage/app/private/firebase-service-account.json`. That directory is excluded from Git. Never put this JSON in `public/` or frontend JavaScript.
5. Alternatively, set `FIREBASE_CREDENTIALS` in `.env` to its absolute path. Set `FIREBASE_PROJECT_ID` if using another project. Run `php artisan config:clear` after changing configuration.
6. Run `npm run dev`, or run `npm run build` for a production build.

The Firebase web configuration and public VAPID key live in `resources/js/firebase.js`. The service worker has the same public Firebase configuration and uses pinned Firebase 13.0.0 compat scripts. If switching projects, update both files and the VAPID key.

## Browser setup

Use HTTPS for deployment. Localhost or 127.0.0.1 can be used during development. An HTTP custom domain such as `campusalert.test` is not a secure context; enable HTTPS for it.

Log in as a responder, open Notifications, and click **Enable notifications**. Permission is requested only after clicking. Once permission is already granted, all responder pages refresh the browser's registration automatically.

`register()` and `onRegistered()` use Firebase Installation IDs (FIDs). The existing `registration_id` column stores an FID; the backend sends it in the FCM `fid` field. Do not replace this with token-based APIs without updating both registration and sending.

## Code flow

- `push-notification.js` checks browser support, listens for FCM messages, and saves registrations through `NotificationController`.
- `NotificationController::registerDevice()` associates the current installation with `Auth::id()` and remembers it in the session. No user ID is accepted from the browser.
- After the incident transaction commits, `IncidentController::sendIncidentPush()` obtains a cached OAuth access token through Google's library and sends a message to each responder registration.
- Foreground messages show a shared toast, refresh the unread indicator, and refresh the saved notification list if it is open. Payload text is inserted through `textContent`.
- Firebase treats any visible same-origin tab as foreground, including the public reporting page. Public pages with existing permission can relay messages for the authenticated responder to the worker without registering a new device. The worker displays a system notification if no responder page is visible, and deduplicates messages relayed by multiple tabs. Visible responder pages keep the in-page toast.
- `firebase-messaging-sw.js` initializes messaging for background delivery. Firebase automatically displays notification payloads; the fallback handler displays data-only messages. Clicking an alert opens its incident details using a same-origin incident URL.
- Logout removes the browser identifier remembered in the session, while preserving the responder's other devices. Already delivered notifications are not recalled.
- FCM `UNREGISTERED` responses remove stale database registrations. Other delivery failures are logged and do not roll back saved incidents.

## Verification

1. Confirm registering creates one `fcm_devices` record with the correct responder ID; revisiting should not create duplicates.
2. Submit a report in another browser while the responder tab is focused: expect a toast, updated unread indicator, and updated notification list.
3. Repeat with the responder tab in the background: expect one browser notification. Click it to open the incident.
   Also test submitting from a public tab in the same Chrome profile while the responder tab is hidden. Expect one system notification. After updating worker code, reload both tabs to use the updated scripts.
4. Log out on one browser: its registration should disappear while other devices remain.
5. Test denied permission: saved notification fetching should still work.

Run `php artisan test --filter=FirebaseNotificationTest` for HTTP-faked backend tests. They verify ownership, logout cleanup, sending after the transaction commits, responder-only delivery, stale registration removal, and saved reports surviving delivery failures. They do not contact Google. Real delivery requires the service-account credentials and a browser registration.

Run `node --test tests/js/push-notification.test.mjs` to check permission handling, foreground updates, same-profile public-tab delivery, notification deduplication, and safe incident click links without contacting Firebase.

Sending currently runs synchronously, with timeouts for each device. For a larger responder team, a queued job is the next improvement so the reporting response does not wait for every delivery. The database inbox is the record of notifications; push delivery is best effort.
