# Web-Based Student Records and Result Management System

Source code accompanying **Appendix A** of the project *"Design and
Implementation of a Web-Based Student Records and Result Management
System: A Case Study of Federal Polytechnic Kabo, Kano State."*

This implementation matches the design in **Chapter Four** of the
project document: same database tables (Section 4.9), same modules
(Section 4.4), same GPA/CGPA algorithm (Section 4.13), and the same
security measures (Section 4.18).

## Requirements

- PHP 8.0+ with the PDO MySQL extension
- MySQL 5.7+ / MariaDB
- Apache (e.g. via XAMPP) — matches Section 4.14 (Technology and Tools Used)

## Setup

1. Create the database and tables:
   ```
   mysql -u root -p < database.sql
   ```
2. Edit `config/db.php` with your MySQL username/password.
3. Place this folder in your web server's document root (e.g.
   `htdocs/sms_system` in XAMPP) and start Apache + MySQL.
4. Visit `http://localhost/sms_system/login.php`.

## Test accounts (seed data)

All seeded accounts use the password: **Password123**

| Role      | Email                              |
|-----------|-------------------------------------|
| Admin     | admin@kabopoly.edu.ng               |
| Lecturer  | musa.ibrahim@kabopoly.edu.ng        |
| Student   | amina.yusuf@student.kabopoly.edu.ng |

**Change these credentials before any real/live use.**

## Folder structure

```
sms_system/
├── database.sql              Full schema + seed data (Tables 4.1-4.5, Appendix D)
├── config/db.php              PDO database connection
├── includes/
│   ├── auth.php                Session + role-based access control (4.18)
│   └── functions.php           GPA/CGPA computation (4.13), helpers
├── login.php / logout.php     Shared authentication (4.4)
├── admin/                      Admin module (4.4): dashboard, students, courses, reports
├── lecturer/                   Lecturer module: dashboard, score entry (restricted to assigned courses)
├── student/                    Student module: dashboard, self-service results view
└── assets/css/style.css       Shared styling
```

## Notes on scope

This codebase implements every functional requirement in Section 3.10
of the project and was the basis for the test cases in Section 4.17.
It intentionally excludes anything outside the project's delimited
scope (Section 1.9) — e.g. admissions, fees, or hostel management.
