
# Student Portal Management System

A web-based Student Portal Management System developed using PHP, MySQL, HTML and CSS.

The application provides a platform for students and administrators to manage student information, courses, registrations and academic results.

## Features

### Student Features
- Student registration and login
- Student dashboard
- View and update student profile
- Browse available courses
- Register for courses
- View academic results

### Administrator Features
- Secure administrator login
- Administrator dashboard
- Manage student records
- Add, edit and delete courses
- Manage student registrations
- Add, edit and delete academic results

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- PDO
- XAMPP

## Project Structure

```text
Student_Portal/
├── admin/
├── css/
├── includes/
├── student/
├── .env.example
├── .gitignore
├── README.md
├── index.php
├── register.php
├── login.php
├── dashboard.php
└── courses.php
```

## Installation

1. Install XAMPP and start Apache and MySQL.
2. Clone or download this repository into the XAMPP `htdocs` directory.
3. Create the required MySQL database.
4. Copy `.env.example` to `.env`.
5. Configure your database credentials in `.env`.
6. Ensure the required database tables exist.
7. Open the application in your browser:

```text
http://localhost/Student_Portal/
```

## Database Configuration

The application uses PDO to connect to MySQL.

Database credentials are stored in a private `.env` file and are excluded from version control.

Never upload your actual database password to GitHub.

## Developer

**Rakita Birisha**

Computer Science Student | Aspiring Software Developer

GitHub: https://github.com/rakitabirisha-dev

## Project Status

Developed as a practical web development and database management project.
