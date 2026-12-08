# CampusAlert development status

**Reviewed:** December 8, 2026
**Basis:** Implemented routes, controllers, Blade views, JavaScript, and automated tests.

## Implemented features

- Public incident reporting with optional name, contact details, and photo.
- Required incident type, reporter type, description, and either a predefined location or a complete map pin.
- Submission throttling and a success message that displays the reference code and links to tracking.
- Public tracking with recorded status timestamps, including cancelled and invalid outcomes.
- Role-protected responder and admin areas.
- Responder dashboard, active incidents, history, filters, pagination, detail maps, and photos.
- Accept, Responding, Resolved, Cancel, and Invalid actions with responder ownership checks.
- Active assignment filters and admin reassignment using existing status logs, with reasons in activity logs and no reassignment notifications.
- Profile editing and password changes for responders and administrators.
- Per-responder notification inboxes, read/unread controls, and Firebase browser push integration.
- Admin dashboard totals, recent incidents and activities, status distribution, and a Chart.js daily reports chart.
- Admin incident list and details, including search, status/type filters, and date filters.
- Admin user creation, editing, password replacement, and deletion with safeguards for active assignments.
- Admin incident-type and location creation and editing.
- Database-backed activity recording and an admin activity viewer with filters and pagination.
- Privacy Policy and Terms of Use pages linked from public entry points.

## Verification

Run the existing PHP suite:

```bash
php artisan test
```

Run the JavaScript notification and admin-list regressions:

```bash
node --test tests/js/push-notification.test.mjs tests/js/admin-filters.test.mjs tests/js/incident-reassignment.test.mjs
```

Build frontend assets:

```bash
npm run build
```

Check PHP dependency advisories:

```bash
composer audit
```

Backend Firebase tests fake delivery. They do not prove system notifications work on every device.

## Known remaining limitations

The following items were deliberately excluded from the current fixes:

- Password changes do not explicitly revoke other existing sessions.
- Admin date filters still compare UTC calendar dates while timestamps are displayed in Manila time.
- Coordinate columns remain decimal(10, 2). SQLite does not enforce the scale; a MySQL deployment needs greater coordinate precision.

Deployment still needs persistent database and uploaded-file storage, HTTPS, private Firebase credentials, and verification on the intended devices. Public tracking uses sequential reference codes, and uploaded photos currently use public storage; access requirements should be reviewed before using real sensitive reports.

## Optional future work

- Resolution notes and response-time analytics.
- Responder availability and additional notification preferences.
- Automatic refresh of incident lists, tracking, and dashboard statistics.
- Queued push delivery when the number of registered browsers grows.
