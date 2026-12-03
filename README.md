<div align="center">

# 🚨 CampusAlert

### Real-time incident reporting and response management

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge\&logo=laravel\&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge\&logo=php\&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge\&logo=tailwindcss\&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase-Realtime-FFCA28?style=for-the-badge\&logo=firebase\&logoColor=black)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge\&logo=sqlite\&logoColor=white)

**CampusAlert** is a real-time incident reporting and response platform designed to make reporting issues faster, clearer, and easier to coordinate.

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

Incidents can include important information such as their category, location, description, reporter details, and optional photo evidence.

---

## 🚀 Features

* Public incident reporting
* No account required for reporters
* Incident category selection
* Location and incident description
* Optional image upload
* Real-time incident notifications
* Secure responder authentication
* Responder dashboard
* Active incident monitoring
* Accept incident reports
* Start response workflow
* Resolve incidents
* Resolution notes
* Incident status tracking
* Incident history
* AJAX-powered interactions
* Real-time updates with Firebase
* Responsive user interface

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

### Responder

Responders are authenticated users responsible for handling reported incidents.

They can:

* Receive incident alerts
* View active incidents
* View incident details
* Accept incidents
* Start responding
* Resolve incidents
* Add resolution notes
* View incident history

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
| **Firebase**         | Real-time updates and notifications |
| **SQLite**           | Local relational database           |
| **Vite**             | Frontend asset bundling             |

---

## 🔥 Real-Time Architecture

CampusAlert uses Firebase to provide real-time updates between reporters and responders.

For example:

```text
Reporter submits incident
        ↓
Incident is created
        ↓
Firebase receives an update
        ↓
Responder receives the incident
        ↓
Dashboard updates without refresh
```

Status changes can follow the same pattern:

```text
Responder accepts incident
        ↓
Status changes
        ↓
Firebase synchronizes the update
        ↓
Connected clients receive the latest status
```

---

## 🗃️ Core Data Structure

The application revolves around a few core entities:

```text
Users
  │
  │
  └──────< Incidents
               │
               └──────< Incident Status Logs
```

### Users

Stores authenticated responders.

### Incidents

Stores submitted reports and their current status.

### Incident Status Logs

Stores the history of status changes for each incident.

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
#2C3531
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

### 1. Clone the repository

```bash
git clone https://github.com/YOUR-USERNAME/CampusAlert.git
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

Create the database file if it does not exist:

```text
database/database.sqlite
```

Then run:

```bash
php artisan migrate --seed
```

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
* Firebase credentials
* API keys
* service account credentials

Use `.env.example` to document required configuration without exposing actual secrets.

---

## 📁 Project Structure

```text
CampusAlert/
├── app/
│   ├── Http/
│   ├── Models/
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
│   │   ├── landing/
│   │   └── responder/
│   │
│   └── views/
│       ├── layouts/
│       ├── landing/
│       ├── auth/
│       └── responder/
│
├── routes/
│   └── web.php
│
└── public/
```

---

## 🧭 Roadmap

Some planned improvements include:

* [ ] Real-time Firebase integration
* [ ] Browser notifications
* [ ] Incident image uploads
* [ ] Incident tracking page
* [ ] Responder availability status
* [ ] Incident filtering and search
* [ ] Dashboard statistics
* [ ] Response-time analytics
* [ ] Incident location mapping
* [ ] Better notification preferences
* [ ] Mobile-friendly responder experience

---

## 🤝 Contributions

CampusAlert is currently a personal project, but suggestions, bug reports, and improvements are welcome.

Feel free to open an issue or submit a pull request.

---

## 📄 License

This project is open for personal and educational use.

---

<div align="center">

Built with **Laravel**, **Firebase**, and a focus on real-time response.

**CampusAlert 🚨**

</div>

## CampusAlert notifications

See [Firebase responder notification setup](docs/firebase-notifications.md) for server credentials, browser permissions, the file flow, and testing steps.
