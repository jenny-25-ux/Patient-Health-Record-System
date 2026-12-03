# Patient Health Record Management System

## 1. Project Description

The Patient Health Record Management System is a web-based application developed to help manage patient information electronically.

The system allows registered users to securely log in and perform different operations on patient records, including adding, viewing, searching, updating and deleting patient information.

The project aims to make patient record management easier, more organised and efficient.

## 2. Technologies Used

- **HTML** – Creating the web page structure.
- **CSS** – Styling and designing the application.
- **PHP** – Server-side programming.
- **MySQL** – Database management.
- **XAMPP** – Local development environment.
- **Visual Studio Code** – Code editor.

## 3. System Features

The system includes the following features:

1. **User Registration** – Allows new users to create accounts.
2. **User Login** – Allows registered users to access the system.
3. **Dashboard** – Provides navigation to the main system features.
4. **Add Patient** – Allows users to register new patient records.
5. **View Patients** – Displays saved patient information.
6. **Search Patient** – Allows users to search by patient name or patient number.
7. **Edit Patient** – Allows users to update patient information.
8. **Delete Patient** – Allows users to remove patient records.
9. **Logout** – Allows users to securely end their sessions.

## 4. Database Information

Database name: `patient_health_db`

The system uses two main tables:

- **users** – Stores user registration details.
- **patients** – Stores patient personal and medical information.

## 5. Installation and Setup

1. Install XAMPP and MySQL.
2. Clone or download this repository.
3. Place the project folder inside the XAMPP `htdocs` directory.
4. Open MySQL Workbench.
5. Create a database named `patient_health_db`.
6. Create the `users` and `patients` tables using the project database structure.
7. Create your local `db.php` file with your own MySQL connection credentials.
8. Start Apache in XAMPP.
9. Open your browser and visit:

   `http://localhost/PatientHealthProject/`

10. Register an account and log in to access the system.

## 6. Project Folder Structure

```text
PatientHealthProject/
│
├── css/
│   └── style.css
│
├── register.php
├── login.php
├── dashboard.php
├── add_patient.php
├── view_patients.php
├── edit_patient.php
├── delete_patient.php
├── search_patient.php
├── logout.php
├── db.php
├── .gitignore
└── README.md
```

## 7. Security

The system uses password hashing, prepared SQL statements and session-based authentication.

Database credentials are kept in a local `db.php` file and excluded from the public repository.

## 8. Future Improvements

- Add user profile management.
- Improve dashboard statistics.
- Add patient medical history.
- Generate printable patient reports.
- Improve the overall user interface.

## 9. Author

Developed as a Computer Science project.

---

**Note:** This is an academic project for learning and demonstration purposes. Use fictional patient information when testing.