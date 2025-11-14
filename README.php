# Charity Tracker Project

## Description
This is a simple web-based Charity Tracker system built using PHP, MySQL, and Tailwind CSS.  
It allows users to manage **donors, beneficiaries, and donations**.

---

## Features
- Admin login
- Add, edit, delete donors and beneficiaries
- Record donations
- View dashboard with counts and latest donations
- Responsive interface using Tailwind CSS

---

## Requirements
- PHP 7.x or later
- MySQL / MariaDB
- XAMPP / WAMP / Local server
- Web browser

---

## Installation Instructions

1. **Download Project**
   - Unzip the project folder `charity_tracker_finalproject`.

2. **Database Setup**
   - Open **phpMyAdmin**.
   - Create a new database named: `charity_tracker_finalproject`.
   - Click **Import** and upload the included file `charity_tracker_finalproject.sql`.
   - Wait for the import to complete.

3. **Configure Database Connection**
   - Open `db_connection.php` in a text editor.
   - Update the following lines with your local server credentials if needed:
     ```php
     $servername = "localhost";
     $username = "root"; // your MySQL username
     $password = "";     // your MySQL password
     $dbname = "charity_tracker_finalproject";
     ```

4. **Run the Project**
   - Start your local server (XAMPP / WAMP).
   - Place the project folder in the `htdocs` directory.
   - Open a browser and go to:
     ```
     http://localhost/charity_tracker_finalproject/login.php
     ```

5. **Login Credentials**
   - **Username:** admin  
   - **Password:** admin123

---

## Notes
- Passwords are hashed using `password_hash()` for security.
- Make sure all PHP extensions (mysqli, etc.) are enabled in your server.
- For any issues, ensure the database is imported correctly and credentials in `db_connection.php` are correct.

---

## Author
- Haq Nawaz
-Bajaur KPK