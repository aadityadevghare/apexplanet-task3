# UMS Pro - Modern User Management System

A premium, full-stack User Management System built with PHP, MySQL, and Tailwind CSS.

## 🚀 Features

*   **Premium UI/UX**: Modern glassmorphic design with smooth animations and dark mode support.
*   **Role-Based Access**: Specialized views and permissions for Admins and Users.
*   **Secure Authentication**: Session-based login with CSRF-resistant practices and hashed passwords.
*   **Full CRUD**: Admin directory with search, filtering, and real-time deletion confirmation.
*   **Profile Management**: Dynamic profile updates including secure image uploads.
*   **Interactive Notifications**: Toast messages for success and error states.

## 🛠️ Tech Stack

*   **Backend**: Core PHP (PDO for database interactions)
*   **Database**: MySQL
*   **Frontend**: HTML5, Tailwind CSS (via CDN), JavaScript (ES6+)
*   **Icons**: FontAwesome 6

## 📦 Project Structure

```text
/auth          - Login, Register, Logout
/config        - Database connection
/dashboard     - Admin & User panels, CRUD operations
/includes      - Reusable components (Header, Footer, Functions)
/assets        - Custom CSS & JS
/uploads       - User profile images
database.sql   - SQL dump for database setup
```

## ⚙️ Setup Instructions

1.  **Database Setup**:
    *   Create a MySQL database named `user_management`.
    *   Import the `database.sql` file into your database.
    *   Update `config/database.php` with your database credentials (host, username, password).

2.  **Web Server**:
    *   Place the project in your web root (e.g., `htdocs` for XAMPP).
    *   Ensure the `uploads/` directory is writable by the server.
    *   **Important**: Place a default image named `default.png` in the `uploads/` folder.

3.  **Default Credentials**:
    *   The **first user** to register via `/auth/register.php` will automatically be granted **Admin** privileges.
    *   Subsequent users will be registered with the **User** role.

## 🛡️ Security Features

*   **SQL Injection Prevention**: All queries use PDO Prepared Statements.
*   **XSS Protection**: All user outputs are sanitized using `htmlspecialchars`.
*   **Password Hashing**: Secure storage using `password_hash()` and verification with `password_verify()`.
*   **Unauthorized Access**: Middleware-like checks in each PHP file to verify sessions and roles.

---
Created with ❤️ by Antigravity
