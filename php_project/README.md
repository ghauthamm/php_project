# Placement Management (PHP + XAMPP)

A lightweight placement management system built with plain PHP, HTML, and MySQL (via PDO). Designed to run locally with XAMPP on Windows.

### Features
- User roles: Admin, Student, Company
- Register/Login/Logout (password hashing)
- Companies: Create/Edit/Delete jobs
- Students: Browse jobs and apply
- Applications views for students/companies/admin

### Prerequisites
- XAMPP for Windows
- PHP 8.x (bundled with recent XAMPP)

### Setup (XAMPP)
1. Copy this folder to your XAMPP `htdocs` directory:
   - From: `C:\Users\HP\OneDrive\Desktop\php_project` (this folder)
   - To: `C:\xampp\htdocs\placement_management`
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin: `http://localhost/phpmyadmin/`
4. Import the database schema:
   - Create DB automatically by importing `database/schema.sql`
   - File path: `C:\xampp\htdocs\placement_management\database\schema.sql`
5. Configure database credentials if needed:
   - Default XAMPP MySQL user is `root` with empty password
   - Update values in `config.php` if your setup differs
6. Visit the app: `http://localhost/placement_management/`

### Default Access
- There is no default admin user. Register a user and change their role to `admin` directly in phpMyAdmin if you need admin features.

### File Structure
- `config.php`: Database credentials
- `init.php`: Session + autoload common libs
- `lib/db.php`: PDO connection
- `lib/auth.php`: Authentication helpers
- `database/schema.sql`: Tables and constraints
- `index.php`: Landing page
- `login.php`, `register.php`, `logout.php`
- `dashboard.php`: Role-based overview
- `jobs.php`, `job_create.php`, `job_edit.php`, `job_delete.php`
- `apply.php`, `applications.php`
- `header.php`, `footer.php`, `assets/styles.css`

### Notes
- This is a learning-friendly baseline. Hardening (CSRF protection, input validation, etc.) is intentionally minimal.
- Never deploy this as-is to production.
