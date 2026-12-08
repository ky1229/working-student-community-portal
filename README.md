# Working Student Community Portal

A web-based system for managing working-student records, their employers, and their work schedules. Built as a BSIT academic project at Cavite State University – Naic.

## Features
- Student registration records: add, edit, delete, and view
- Employer records: add, edit, delete, and view
- Schedule management: add, edit, delete, and view schedules

## Built With
- PHP
- MySQL
- HTML, CSS, JavaScript

## Database
The database is named `jsproject` and has three tables:
- `student_registration`
- `employer`
- `schedule`

The file `jsproject.sql` contains the table structure only, with no real data.

## How to Run (XAMPP)
1. Install XAMPP, then start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`, create a database named `jsproject`, and import `jsproject.sql`.
4. Check that `connect.php` uses `localhost`, user `root`, an empty password, and the database `jsproject`.
5. Open `http://localhost/<your-folder-name>/index.php` in your browser.

## Author
Jovine Kyla B. Calumba
BSIT Student, Cavite State University – Naic
