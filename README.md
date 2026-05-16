# SNS Hospital - Smart Hospital Experience Platform

> Smart Healthcare. Faster Care. Better Experience.

Complete PHP + MySQL + Bootstrap 5 web application for a college mini-project.

## Tech Stack
HTML5, CSS3, Bootstrap 5, JavaScript, Core PHP, MySQL, XAMPP.

## Setup (XAMPP)
1. Install XAMPP and copy this `SNS-Hospital` folder to `C:\xampp\htdocs\SNS-Hospital\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin → **Import** → select `database/sns_hospital.sql` → Go.
4. Visit **http://localhost/SNS-Hospital/**.

## Demo Logins
| Role    | Email             | Password    |
|---------|-------------------|-------------|
| Admin   | admin@sns.com     | admin123    |
| Doctor  | ramesh@sns.com    | doctor123   |
| Doctor  | anita@sns.com     | doctor123   |
| Patient | patient@sns.com   | patient123  |

You can also self-register new patients on the Register page.

## Modules
- **Patient**: registration, login, dashboard, book appointment, view appointments / prescriptions / reports / billing.
- **Doctor**: dashboard, today's queue, manage appointments (approve/complete/cancel), patients list, write prescriptions.
- **Admin**: analytics dashboard with chart, manage doctors / patients / appointments.

## Folder Structure
```
SNS-Hospital/
├── index.php about.php services.php doctors.php contact.php
├── login.php register.php logout.php
├── appointment.php appointment-success.php
├── config/db.php
├── includes/ (header, navbar, footer)
├── admin/   doctor/   patient/
├── assets/css  assets/js  assets/images  assets/videos
├── uploads/
└── database/sns_hospital.sql
```

## Database Tables
patients, doctors, admins, departments, appointments, prescriptions, reports, billing.

## Security
- MySQLi prepared statements throughout
- `password_hash` / `password_verify`
- Session-based auth with `require_role()` guard
- HTML output escaped via `e()` helper

## Viva Notes
- `config/db.php` opens MySQLi and starts the session.
- Module pages call `require_role('patient'|'doctor'|'admin')` for protection.
- Booking flow: `appointment.php` inserts into `appointments` (Pending) + billing → `appointment-success.php`.
- Doctor approves → can mark Completed and add prescription.
- Admin dashboard renders Chart.js doughnut from aggregated counts.
