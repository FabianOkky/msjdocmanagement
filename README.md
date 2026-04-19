# 📁 MSJ Document Management System

> A web-based document management system built during an internship at **PT Multi Spunindo Jaya Tbk** — a textile and fiber manufacturing company in Indonesia.

Built on top of **Laravel** with a custom-built dynamic CRUD framework (**MSJ Framework**) and a full **Role-Based Access Control (RBAC)** system that allows administrators to manage users, roles, and per-menu permissions entirely through the UI — without modifying any code.

---

## 📸 Screenshots

<table>
  <tr>
    <td align="center"><b>Login Page</b></td>
    <td align="center"><b>Dashboard</b></td>
  </tr>
  <tr>
    <td><img src="screenshots/screenshot-login.png" width="400"/></td>
    <td><img src="screenshots/screenshot-dashboard.png" width="400"/></td>
  </tr>
  <tr>
    <td align="center"><b>RBAC Role Management</b></td>
    <td align="center"><b>Document Upload Form</b></td>
  </tr>
  <tr>
    <td><img src="screenshots/screenshot-rbac.png" width="400"/></td>
    <td><img src="screenshots/screenshot-upload.png" width="400"/></td>
  </tr>
</table>

---

## 🚀 Features

### 🔐 Authentication & User Management
- Secure login / logout with Laravel middleware
- User profile management (update name, photo)
- Strong password policy: requires uppercase, lowercase, number, and symbol
- Change password with regex-based validation

### 🛡️ Role-Based Access Control (RBAC)

The RBAC system is the core security layer of this application, built entirely from scratch without third-party packages. It gives administrators full control over who can access what — down to individual buttons on each page.

**What administrators can configure via the UI:**

| Feature | Description |
|---|---|
| **Role Management** | Create, edit, and delete roles (e.g. Admin, Manager, Staff, Viewer) |
| **User Management** | Create user accounts and assign each user a specific role |
| **Menu-Level Authorization** | Grant or revoke a role's access to any page in the system |
| **Button-Level Authorization** | Control which action buttons (Add, Edit, Delete) are visible per role per page |
| **Dynamic Navigation** | Sidebar menu rendered dynamically — users only see menus their role is authorized to access |
| **Server-Side Access Guard** | Every page request is validated against the user's role on the server; unauthorized access is blocked and returns a "Not Authorized" page |
| **Activity Log** | Every user action — page views (V), data updates (U), and access errors (E) — is automatically recorded with timestamp and menu context |

**Database tables that power the RBAC system:**

```
sys_roles   → defines available roles
sys_auth    → maps roles to menus with permission flags
sys_gmenu   → group/parent menu definitions
sys_dmenu   → detail/child menu definitions (page, layout, table)
sys_app     → application-wide settings
users       → user accounts with role assignment (idRoles)
```

**How authorization is enforced on every request:**

```
User accesses a URL  (e.g. /legalitas)
        │
        ▼
sys_dmenu  →  Is this page registered in the system?
        │         No  → Return "Not Found" + write error log
        │         Yes ↓
sys_auth   →  Does the user's role have access to this page?
        │         No  → Return "Not Authorized" + write error log
        │         Yes ↓
sys_auth   →  Which buttons (Add / Edit / Delete) is this role allowed to see?
        │
        ▼
   Render page with only the authorized buttons visible
```

This means access control is enforced at two levels: the **route/page level** and the **UI action level** — preventing both unauthorized navigation and unauthorized data manipulation.

### 📄 Document Modules

| Module | Description |
|---|---|
| **Doc Perijinan Umum** | Manage and upload general company legal permit documents (PDF, XLS, XLSX) |
| **Sertifikasi Keahlian** | Manage employee skills and certification documents |
| **Perijinan Alat** | Manage equipment and tools permit documentation |

All document modules support temporary file staging before final submission, and access to each module is controlled per role by the RBAC system.

### ⚙️ MSJ Framework (Dynamic CRUD Engine)

A custom framework built on top of Laravel that generates pages and CRUD interfaces dynamically based on database-driven configuration:

- **7 Layout Types**: Manual, Standard, Master, System, Report, SubLink, Transaksi
- **17 Column Types**: text, currency (IDR), date, date range, email, enum (dropdown), file upload (PDF/XLS/XLSX), image upload, password, modal search, and more
- **Report Layout**: Built-in filter forms with date range and query-driven result tables
- **Activity Logging**: All user interactions tracked automatically via a centralized helper

### 📧 Email Notification System
- Automated email notifications using Gmail SMTP via Laravel Mail

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel (PHP) |
| Frontend | Blade Templating, Bootstrap |
| Build Tool | Vite / Laravel Mix (webpack) |
| Database | MySQL |
| Auth & Access | Custom session-based auth + hand-built RBAC |
| Email | Laravel Mail + Gmail SMTP |

---

## 📂 Project Structure

```
msjdocmanagement/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PageController.php       # Core router + RBAC enforcement
│   │   │   ├── SystemController.php     # System & RBAC management pages
│   │   │   ├── MasterController.php     # Master layout handler
│   │   │   ├── StandrController.php     # Standard layout handler
│   │   │   ├── MnlglsController.php     # Legalitas document module
│   │   │   ├── MnkeahController.php     # Keahlian document module
│   │   │   ├── MnalatController.php     # Alat document module
│   │   │   └── EmailController.php      # Email notifications
│   │   └── Middleware/
│   ├── Models/
│   │   └── User.php
│   ├── Helpers/
│   │   └── Function_Helper.php          # Activity logger & shared utilities
│   └── Mail/
├── routes/
│   └── web.php
├── resources/views/
├── database/
├── screenshots/                         # UI screenshots for documentation
└── public/
```

---

## ⚡ Installation Guide

### Prerequisites
- PHP >= 8.0
- Composer
- Node.js & NPM
- MySQL
- Laravel 9+

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/fabianokky/msj-doc-management.git
cd msj-doc-management
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies**
```bash
npm install
```

**4. Set up environment file**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure your database and mail in `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=msjdocmanagement
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_gmail_app_password
MAIL_ENCRYPTION=tls
```

> ⚠️ For Gmail, use an **App Password**, not your regular Gmail password.
> Generate one at [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords).
> Never commit your real `.env` to version control.

**6. Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

**7. Link storage to public folder**

This step is required so that uploaded files (profile photos, documents) are accessible via the browser.

```bash
php artisan storage:link
```

> This creates a symbolic link from `public/storage` → `storage/app/public`.
> All uploaded files are stored in `storage/app/public/` and accessed via `/storage/` URL in the browser.

**8. Build frontend assets**
```bash
npm run dev
```

**9. Start the development server**
```bash
php artisan serve
```

**10. Open in browser**

Visit `http://localhost:8000` and log in with your seeded admin credentials.

---

## 🔑 RBAC Quick Guide

Once the app is running, an admin can manage the full access control system from within the UI:

1. **Create Roles** — System → Roles → Add Role
2. **Create Users** — System → Users → Add User → Assign Role
3. **Set Menu Permissions** — System → Authorize → choose Role → enable/disable pages
4. **Set Button Permissions** — per page, toggle which actions (Add / Edit / Delete) the role can perform

No code changes are required to add or modify role permissions.

---

## 🏢 Context

Developed during an internship at **PT Multi Spunindo Jaya Tbk** to digitize and centralize internal document management, replacing manual processes with a structured, role-controlled web application.

---

## 👤 Author

**Fabian Okky**
- GitHub: [@fabianokky](https://github.com/fabianokky)
- LinkedIn: [linkedin.com/in/fabianokky](https://linkedin.com/in/fabianokky)
- Email: okkyfabian@gmail.com

---

## 📄 License

This project was developed for internal use at PT Multi Spunindo Jaya Tbk.
