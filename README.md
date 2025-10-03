# HR System

## Overview
This is a web based Employee Management Dashboard built with PHP & MySQL.  
It allows admins to manage employees, departments, attendance, and leaves. Employees can submit leave requests and view their payslips.
## Features
- Admin:
  - Add Employees & Departments
  - Assign Employees to Departments
  - Track Attendance
  - Manage Leave Requests
  - View Reports
  - **View all sections on the dashboard, including those available to employees**
- Employee:
  - Submit Leave Requests
  - View Payslip
## Installation
1. Clone the repository.
2. Import `database.sql` into your MySQL server.
3. Update `config/db.php` with your database credentials.
4. Open the project in a local server (e.g., XAMPP, WAMP).
## Usage
- Admin login: `username: Ahmad / `password: 12345`
- Employee login: `username: Alaa` / `password: 123456`
- Dashboard adapts based on user role.
## Code Notes
- `session_start()` is required on every page.
- Only admins can see employee & department statistics.
