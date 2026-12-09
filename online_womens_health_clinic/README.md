CAREBLOOM — ONLINE WOMEN'S HEALTH CLINIC
=========================================

Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- A web browser

SETUP
1. Copy the folder `online_womens_health_clinic` into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import, select schema.sql from this project, then click Import.
5. Open config.php and update the database username/password if needed.
6. Visit http://localhost/online_womens_health_clinic/login.php

IMPORTANT LOGIN NOTE
The SQL file creates an admin row with a placeholder password hash.
For a reliable first login, create the admin account using this one-time setup:

Create a temporary file named make_admin.php in the project folder containing:

<?php
require 'config.php';
$hash = password_hash('Clinic@123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE username='admin'");
$stmt->execute([$hash]);
echo "Admin password set. Delete make_admin.php now.";
?>

Visit http://localhost/online_womens_health_clinic/make_admin.php once, then
DELETE make_admin.php. Sign in with:
Username: admin
Password: Clinic@123

FEATURES
- Login/logout
- Dashboard with summary counts and upcoming appointments
- Register and list patients
- Create appointments and update appointment status
- Add and view maternal visit records
- Admin-only user management (create doctor/staff/admin accounts)
- Prepared SQL statements, password hashing, output escaping and CSRF checks

# DEMO VIDEO
youtube:https://youtu.be/mmN7myWljXg?si=6UT9jqcakorl_mPK


SAFETY / PROJECT LIMITATIONS
This is an educational starter application, not a certified clinical system.
Use fictional test data only. Do not enter real patient or pregnancy information.
Before any real-world use, it needs a professional security/privacy review,
HTTPS, backups, audit logs, stronger access controls, data-retention policies,
and compliance with applicable health-data laws.
