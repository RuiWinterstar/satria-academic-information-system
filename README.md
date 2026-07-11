# SATRIA - Academic Information System

A web-based Academic Information System developed as a university group project to manage academic activities for administrators, lecturers, and students.

> This repository is intended for portfolio purposes. All data included in this project are dummy/sample data.

---

## Live Demo

satria.wuaze.com

---

## 📌 Overview

SATRIA is an academic management system that provides different dashboards based on user roles.

The system supports:

- Administrator Management
- Lecturer Management
- Student Portal
- Course Management
- Class Scheduling
- Attendance
- Course Registration (KRS)
- Grade Report (KHS)
- Examination Schedule
- Announcement Management
- User Profile

---

## 🚀 Features

### Administrator

- Dashboard
- Student Management (CRUD)
- Lecturer Management (CRUD)
- Course Management (CRUD)
- Class Management
- Lecturer Assignment
- Lecture Schedule
- Examination Schedule
- Announcement Management
- Profile

### Lecturer

- Dashboard
- Teaching Schedule
- Student Attendance
- Examination Schedule
- Announcements
- Profile

### Student

- Dashboard
- Course Schedule
- Attendance
- Course Registration (KRS)
- Grade Report (KHS)
- Examination Schedule
- Announcements
- Profile

---

## 🛠 Tech Stack

- PHP (Native)
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- XAMPP

---

## 📂 Project Structure

```
admin/
assets/
auth/
config/
dosen/
includes/
mahasiswa/
index.php
```

---

## 🗄 Database

The project uses MySQL with relational tables such as:

- users
- mahasiswa
- dosen
- mata_kuliah
- mata_kuliah_prodi
- kelas
- jadwal_kuliah
- jadwal_ujian
- krs
- nilai
- absensi
- pengumuman

---

## 👥 Team Project

This system was developed as a university group project.

### My Contributions

My primary contributions include:

- System architecture planning
- Database integration
- CRUD implementation
- Authentication & Role-based Login
- Administrator dashboard
- Student dashboard
- Lecturer dashboard
- Course Management
- Lecturer Assignment
- KRS Feature
- KHS Feature
- Examination Schedule
- User Profile pages
- UI improvements and debugging

---

## ⚙ Installation

1. Clone this repository.
2. Import `satria_db.sql` into MySQL.
3. Place the project inside the `htdocs` directory.
4. Configure the database connection in `config/database.php`.
5. Start Apache and MySQL using XAMPP.
6. Open the project in your browser.

---

## ⚠ Notes

- This project is intended for learning and portfolio purposes.
- All personal information and academic records are fictional.
- Dummy data are used throughout the system.


## 📄 License

This project is for educational purposes.
