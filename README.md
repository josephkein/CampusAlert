<div align="center">

# 🚨 CampusAlert

### Campus incident reporting and response management with live alerts

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase-FCM-FFCA28?style=for-the-badge&logo=firebase&logoColor=black)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

**CampusAlert** is a campus incident reporting and response platform. It stores reports and status history in a relational database and uses Firebase Cloud Messaging to alert registered responder browsers about new reports.

</div>

---

## ✨ Overview

CampusAlert allows users to quickly submit incident reports while authorized responders receive and manage those reports through a dedicated dashboard.

The system focuses on a simple response workflow:

```text
Report
   ↓
Accept
   ↓
Respond
   ↓
Resolve
```

Incidents can include their category, location, description, reporter details, and an optional photo. The success message displays the reference code and a tracking link. Reports require a description and either a predefined location or a valid map pin; names, contact details, and photos remain optional. Report submission is limited to five attempts per minute per visitor key. Reporters can look up an incident using its reference code.

Public reporting, tracking, responder workflows, and the planned admin management features have backend implementations. Admin dashboards and charts use database data, and the activity-log viewer supports filters and pagination. This is a project/demo application that still needs final deployment and device verification.

---

## 🚀 Features

* Public incident reporting without a reporter account
* Predefined incident categories and campus locations
* Map pins and optional browser location detection using Leaflet and OpenStreetMap
* Optional reporter name, contact number, and photo upload
* Reference-code incident tracking and status history
* Session-based login with responder and admin roles
* Responder dashboard with database counts and recent incidents
* Active incidents and incident history with search, status/type filters, and pagination
* Incident and history details with maps, photos, and status timelines
* Accept, Responding, Resolved, Cancel, and Invalid actions
* Responder profile editing and password changes with current-password verification
* Saved notifications for newly reported incidents, with read/unread filters and pagination
* Mark one or all notifications as read, and delete individual notifications
* Firebase Cloud Messaging alerts for registered responder browsers
* In-page notification toasts and background system notifications on supported browsers
* Fetch-based interactions and responsive Blade/Tailwind layouts
* Public Privacy Policy and Terms of Use pages, linked from login and report submission
* Database-backed activity recording with an optional acting user, short action label, description, and timestamps
* Database-backed admin dashboard with a Chart.js daily report chart
* Admin incident list/details and user, incident-type, and location management
* Admin activity-log viewer with filters and pagination
* Admin profile editing and password changes

---

## 🔄 Incident Workflow

### 1. Reported

A new incident is submitted and becomes available to responders.

```text
Status: Reported
```

### 2. Accepted

A responder accepts responsibility for handling the incident.

```text
Reported → Accepted
```

### 3. Responding

The responder begins responding to or handling the incident.

```text
Accepted → Responding
```

### 4. Resolved

Once the situation has been handled, the responder resolves the incident.

```text
Responding → Resolved
```

### Other outcomes and action rules

A reported incident can also be closed as **Cancelled** or **Invalid**:

```text
Reported → Cancelled
Reported → Invalid
```

After acceptance, only the responder handling the incident can move it to Responding and then Resolved. Each successful action inserts a new status-log record with the acting user and timestamps. The initial Reported log has no acting user because public reporters do not log in.

Active incidents include Reported, Accepted, and Responding. History includes Resolved, Cancelled, and Invalid. The backend validates transitions; the UI displays the available actions for the current status. Resolution notes are not currently implemented.

---

## 👥 User Types

### Reporter

Reporters do not need an account.

They can:

* Submit incidents
* Select an incident category
* Provide the incident location
* Describe what happened
* Provide contact information
* Upload an optional photo
* Track an incident using its reference code

### Responder

Responders are authenticated users responsible for handling reported incidents.

They can:

* Receive incident alerts
* View active incidents
* View incident details
* Accept incidents
* Start responding
* Resolve incidents
* Cancel or mark a reported incident as invalid
* Search and filter active incidents and history
* Filter active incidents by All active incidents, Assigned to me, or Unassigned
* View incident history and status timelines
* Manage their saved notifications and enable browser push alerts
* Edit their profile and change their password

### Admin

Admins can log in and access role-protected pages for:

* Dashboard
* All incidents
* Users management (responders and administrators)
* Incident types
* Locations
* Activity logs
* Profile

These pages use database data. Administrators can add, edit, and delete users, replace account passwords, add/edit incident types and locations, view location maps, review activity logs, and edit their own profile and password. The dashboard displays current totals, recent records, status distribution, and daily report counts.

Admins can reassign Accepted or Responding incidents from All incidents → View. The modal excludes the current responder and administrator accounts and requires a reason of up to 140 characters. Reassignment appends a status log with the same status and the new responder's user ID; older logs and their normal timeline labels remain unchanged. The latest status log controls ownership and the Assigned to me filter. An activity log records the acting admin, incident reference, previous/new responder IDs, and reason. Both writes share a transaction, and stale forms are rejected. This uses the existing tables and does not create or send notifications.

### Activity Logging

Implemented controller actions explicitly create records in `activity_logs` using the `ActivityLog` model. Current recording covers:

* Successful logins and logouts
* Public incident submissions and responder status changes
* Profile updates and password changes
* Marking notifications as read, marking all unread notifications as read, and deleting notifications
* Registering or removing a browser for push notifications
* User management, incident-type creation/updates, and location creation/updates

Each record contains a nullable `user_id`, a short `action` such as `Logged In` or `Incident Accepted`, an optional `description`, and timestamps. Public incident submissions use a null user ID because reporters do not sign in. Passwords and browser registration identifiers are not included in log descriptions.

Unchanged profile saves, already-read notifications, and unchanged browser registrations do not produce duplicate activity records. Read-only page requests are not logged. Operations wrapped in database transactions save their data changes and activity records together, rolling back both if the transaction fails.

Activity logs record system actions. Incident status logs remain separate and continue to provide each incident's response timeline and current status.

`ActivityLogController::index()` retrieves logs with their related users. The admin Activity logs page fetches these records and supports role/date filters and pagination. Public submissions display Guest Reporter; staff records whose users are unavailable display User unavailable.

---

## 🛠️ Tech Stack

| Technology           | Purpose                             |
| -------------------- | ----------------------------------- |
| **Laravel**          | Backend framework                   |
| **PHP**              | Server-side logic                   |
| **Blade**            | Server-rendered views               |
| **JavaScript**       | Frontend interaction                |
| **AJAX / Fetch API** | Asynchronous requests               |
| **Tailwind CSS**     | Styling and responsive UI           |
| **Firebase FCM**     | New-report browser push alerts      |
| **SQLite**           | Local relational database           |
| **Vite**             | Frontend asset bundling             |
| **Leaflet / OpenStreetMap** | Incident maps and map tiles   |
| **Google Auth PHP**  | Server authentication for FCM       |
| **SweetAlert2**      | Feedback and action confirmations   |

---

## 🔥 Notification Architecture

Laravel stores the application data in its database. Firebase Cloud Messaging delivers alerts about newly reported incidents; it does not synchronize the application's database.

The current flow is:

```text
Reporter submits incident
        ↓
Laravel saves the reporter, incident, and initial status log
        ↓
Laravel creates unread responder notifications and an activity log
        ↓
The database transaction commits
        ↓
Laravel sends an FCM message to each registered responder browser
        ↓
The browser displays an in-page toast or a background notification
```

On responder pages, incoming messages refresh the unread indicator and reload the notification list if it is open. System notification display depends on permission, browser support, and which tabs are visible.

Dashboard counts, incident lists, and public tracking statuses are not automatically refreshed through FCM. Status actions save a log and redirect the acting responder to the updated details page; other open pages need to be refreshed to see those changes.

Sending runs synchronously after the report is committed. Delivery failures are logged without rolling back the saved report or inbox notifications. Push delivery is best effort.

See [Firebase responder notification setup](docs/firebase-notifications.md) for service-account configuration, browser permissions, registration, logout handling, and device testing.

---

## 🗃️ Core Data Structure

The main database relationships are:

```text
Reporters ──────< Incidents ──────< Incident Status Logs >────── Users
Incident Types ─< Incidents
Locations ──────< Incidents
Users ──────────< Notifications >────── Incidents
Users ──────────< FCM Devices
Users ──────────< Activity Logs
```

`<` and `>` mark the many side of a relationship. Location is optional when a report uses coordinates. Public submissions create the initial status log without an acting user.

| Entity | Purpose |
| --- | --- |
| Users | Authenticated responder and admin accounts |
| Reporters | Details supplied by public reporters, separate from login accounts |
| Incidents | Reference code, type, location/coordinates, reporter, description, and photo path |
| Incident Types | Predefined report categories |
| Locations | Campus locations and their coordinates |
| Incident Status Logs | Status changes, acting users, and timestamps |
| Notifications | Per-user incident alerts and their read/unread state |
| FCM Devices | Browser registration identifiers associated with users |
| Activity Logs | Optional acting user, short action label, description, and timestamps for recorded system actions |

Each user can have many activity logs through `User::activityLogs()`. Each log can reference its acting user through `ActivityLog::user()`; public submissions have no authenticated acting user.

The `incidents` table has no current-status column. `Incident::latestStatusLogs()` uses `latestOfMany()` to retrieve the newest related log by its primary key. That log determines whether an incident appears in the active list or history.

Example:

```text
10:31 AM — Reported
10:32 AM — Accepted
10:34 AM — Responding
10:41 AM — Resolved
```

---

## 🎨 Design System

CampusAlert uses a minimal, warm, and modern visual identity.

### Primary Background

```text
#F8F4E3
```

### Primary Dark Color

```text
#252a3d
```

### Primary Action Color

```text
#606993
```

### Typography

**Bricolage Grotesque**

The UI is designed around:

* generous whitespace
* subtle geometric patterns
* thin borders
* minimal shadows
* clear typography
* simple status indicators
* responsive layouts

---

## ⚙️ Installation

### Requirements

* PHP 8.4 (used by the current locked development and test dependencies)
* Composer 2
* Node.js 22.12 or later and npm, compatible with the installed Vite version
* PHP extensions required by Composer, including PDO SQLite for the default database

### 1. Clone the repository

```bash
git clone https://github.com/josephkein/CampusAlert.git
```

Then enter the project:

```bash
cd CampusAlert
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Create your environment file

#### Windows CMD

```bash
copy .env.example .env
```

#### PowerShell

```powershell
Copy-Item .env.example .env
```

#### macOS / Linux

```bash
cp .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

---

## 🗄️ Database Setup

CampusAlert uses SQLite by default.

Create the database file if it does not exist. From the project root:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Then run:

```bash
php artisan migrate --seed
```

`DatabaseSeeder` currently runs `UserSeeder`, `LocationSeeder`, and `IncidentTypeSeeder`. It does not run the incident, notification, or activity seeders automatically. The seeded accounts are demonstration accounts defined in `database/seeders/UserSeeder.php`; use test data with them.

For additional local demo data, after the initial migration and seeding:

```bash
php artisan db:seed --class=IncidentSeeder
php artisan db:seed --class=NotificationSeeder
php artisan db:seed --class=ActivitySeeder
```

`NotificationSeeder` creates unread notifications for currently Reported incidents for user ID `1`, the responder created first by the demo user seeder. These seeders populate database data; they do not send live FCM alerts.

`ActivitySeeder` inserts sample activity records using existing admin and responder accounts, plus a public submission with no acting user. These are demonstration records and do not represent actual actions performed by their named accounts. Running this seeder again inserts another set of samples. Actual activity recording runs from the implemented controller actions without needing this seeder.

### Uploaded photos

Create Laravel's public storage link locally so saved incident photos can be displayed:

```bash
php artisan storage:link
```

Photos are stored under `storage/app/public/incident_images` and served through `public/storage`. Hosting environments that do not support symlinks need an alternative public-file mapping.

---

## ▶️ Running CampusAlert

Start Laravel:

```bash
php artisan serve
```

Start Vite in another terminal:

```bash
npm run dev
```

Then visit:

```text
http://127.0.0.1:8000
```

For a compiled frontend build, run `npm run build` instead of keeping Vite's development server running. The PHP application server is still required.

To test push alerts, configure the private Firebase service account using the [notification setup guide](docs/firebase-notifications.md), log in as a responder, open Notifications, and click **Enable notifications**. Use a supported browser and HTTPS when deployed; localhost is supported for development. The saved notification inbox remains available without push permission.

---

## 🔐 Environment Configuration

Sensitive configuration should be stored inside:

```text
.env
```

Never commit your `.env` file or private credentials.

Examples of sensitive values include:

* `APP_KEY`
* database credentials
* Private API credentials and access tokens
* Firebase service-account credentials

Use `.env.example` to document required configuration without exposing actual secrets.

Firebase's browser configuration and public VAPID key are in `resources/js/firebase.js`; the service worker also contains public Firebase configuration. The private service-account JSON belongs in `storage/app/private/firebase-service-account.json`, or at the path configured by `FIREBASE_CREDENTIALS`. It must remain outside public assets and Git.

Set `APP_URL` to the application's actual URL. The `.env.example` defaults to SQLite and database-backed sessions, cache, and queues. New-report FCM sending currently executes during the request and does not require a queue worker.

---

## 📁 Project Structure

```text
CampusAlert/
├── app/
│   ├── Http/
│   ├── Models/
│   ├── Policies/
│   └── Providers/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── firebase.js
│   │   └── responder/
│   │
│   └── views/
│       ├── components/
│       ├── auth/
│       ├── admin/
│       ├── responder/
│       ├── welcome.blade.php
│       ├── tracking-result.blade.php
│       ├── privacy-policy.blade.php
│       └── terms-of-use.blade.php
│
├── routes/
│   └── web.php
│
├── public/
│   ├── images/
│   └── firebase-messaging-sw.js
│
├── docs/
│   └── firebase-notifications.md
│
└── tests/
    ├── Feature/
    ├── Unit/
    └── js/
```

---

## 🧪 Verification

Run the PHP test suite:

```bash
php artisan test
```

Run the browser-notification logic tests using Node's test runner:

```bash
node --test tests/js/push-notification.test.mjs tests/js/admin-filters.test.mjs tests/js/incident-reassignment.test.mjs
```

Check that frontend assets compile:

```bash
npm run build
```

The tests cover responder actions, notification ownership, password changes, filters, history access, public legal pages, push-notification logic, activity recording, transaction rollback on activity-log failures, and admin incident-detail access. Firebase requests are faked in backend tests, and the JavaScript tests use browser mocks. Actual system notification delivery and mobile layouts need manual checks on the intended devices; see the [notification verification steps](docs/firebase-notifications.md#verification).

---

## 🧭 Roadmap

Checked items have implementations in this repository; they do not indicate that every browser or deployment has been verified.

* [x] New-report alerts through Firebase Cloud Messaging
* [x] In-page and background browser notification handling
* [x] Incident image uploads
* [x] Reference-code incident tracking page
* [x] Incident search, filters, and pagination
* [x] Basic responder dashboard counts and recent reports
* [x] Incident maps and location selection
* [x] Responder status actions and incident history
* [x] Responder profile editing and password changes
* [x] Responsive layouts for public and responder pages
* [x] Public Privacy Policy and Terms of Use pages
* [x] Admin management pages with database fetching and add/edit modals
* [x] Database-backed admin dashboard summary counts and incident list/detail views
* [x] Activity-log recording for implemented controller actions
* [x] Database-backed admin dashboard charts and recent-record widgets
* [x] Admin user, incident-type, and location management
* [x] Admin activity-log viewer, filters, and pagination
* [x] Admin profile backend
* [ ] Resolution notes
* [ ] Responder availability status
* [ ] Response-time analytics
* [ ] More notification preferences
* [ ] Automatic refresh of dashboard counts, incident lists, and tracking statuses
* [ ] Queued push sending for larger responder teams
* [ ] Broader device and deployment verification

---

## 🤝 Contributions

CampusAlert is currently a personal project, but suggestions, bug reports, and improvements are welcome.

Feel free to open an issue or submit a pull request.

---

## 📄 License

This project is open for personal and educational use.

---

<div align="center">

Built with **Laravel**, **Firebase Cloud Messaging**, and a focus on campus incident response.

**CampusAlert 🚨**

</div>
