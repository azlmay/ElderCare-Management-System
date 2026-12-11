# ElderCare Management System

A web-based system for managing home care for elderly people. House hosts (family members or caretakers) can register elderly patients, book appointments with doctors and nurses, upload medical reports, send emergency alerts and handle payments. Doctors and nurses manage their appointments and record treatments and medications, and an admin manages all users.

## Features

- **Admin:** manage doctors, nurses, house hosts and patients; dashboard with charts
- **House Host:** add patients, book doctor/nurse appointments, upload PDF reports, send emergency alerts, make payments
- **Doctor / Nurse:** approve or reject appointments, record treatments and medications, view patients, alerts and payments
- Notifications between hosts and doctors/nurses
- Role-based login with hashed passwords

## Tech Stack

- PHP 8 (OOP with PDO)
- MySQL / MariaDB
- HTML, CSS, Bootstrap, JavaScript, Chart.js
- FPDF (PDF generation)

## Getting Started

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone this repository into `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/azlmay/ElderCare-Management-System.git eldercare
   ```
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`, create a database named `eldercare_system`, and import `Database/eldercare_system.sql`.
5. If your MySQL username or password is different, update `classes/DbConnector.php`.
6. Open `http://localhost/eldercare/` in your browser.

## Demo Accounts

All demo accounts use the password **`Demo@123`**.

| Role   | Email              |
|--------|--------------------|
| Admin  | admin@example.com  |
| Doctor | doctor@example.com |
| Nurse  | nurse@example.com  |
| Host   | host@example.com   |

All data in the SQL file is sample data.

## Project Structure

```
admin/        Admin pages and controllers
doctor/       Doctor pages and controllers
nurse/        Nurse pages and controllers
house_host/   House host pages and controllers
classes/      PHP model classes and database connection
controllers/  Login, logout and registration
components/   Shared header, navbar and footer
Database/     SQL file and demo login details
uploads/      Uploaded patient photos and reports (not tracked in Git)
fpdf/         FPDF library
assets/       CSS, JS, images and fonts
```

## Team & Contributions

Group project by Industrial Information Technology undergraduates at Uva Wellassa University of Sri Lanka.

| Member | Contribution |
|---|---|
| M.A.A. Ahamed ([@azlmay](https://github.com/azlmay)) | Frontend & UI coordination: designed the user interfaces, built the navigation structure and main pages, presentation |
| D.T. Ukwatta | Admin panel & backend logic: user management, data handling, appointment and update logic, documentation |
| P.D.S.H.K. Gunathilaka | Doctor & appointment management: doctor profiles, availability and schedules, appointment booking, patient–doctor interactions, presentation |
| H.K.N. Wickramarathna | Hospital info & system integration: hospital and service-related sections, presentation |

All members worked together on the use case, ER and class diagrams.
