# College Project Management System

A web-based College Mini Project Management System developed using PHP, MySQL, HTML, CSS, and JavaScript.  
This system allows team leaders to submit mini-project details, upload files, and manage team data, while faculty members can monitor, review, and manage submissions through an admin dashboard.

---

## Features

### Student / Team Leader Side
- Register project team details
- Add Team Leader information
- Add minimum 3 team members
- Add department details for each member
- Upload multiple project-related files
- Support for multiple file types:
  - PDF
  - DOCX
  - PPT
  - ZIP
  - Images
  - Excel files
- Store project title and subject details
- Responsive project submission form

---

### Faculty / Admin Side
- Secure admin login
- View all submitted teams
- Monitor:
  - Team Leader
  - Team Members
  - Enrollment Numbers
  - Departments
  - Project Titles
  - Uploaded Files
- View and download uploaded files
- Faculty review section
- Project status management:
  - Pending
  - Approved
  - Needs Changes
- Add faculty remarks

---

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP

### Database
- MySQL (XAMPP)

---

## Software Requirements

- XAMPP
- PHP 8+
- MySQL
- Web Browser

---

## Installation Guide

### Step 1: Download Project

Clone repository:

```bash
git clone https://github.com/YanaParikh04/college-project-management-system.git
```

Or download ZIP manually.

---

### Step 2: Move Project Folder

Move the project folder to:

```text
C:\xampp\htdocs\
```

---

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:
- Apache
- MySQL

---

### Step 4: Import Database

1. Open browser:
   ```text
   http://localhost/phpmyadmin
   ```

2. Create database:
   ```text
   college_project_db
   ```

3. Import:
   ```text
   database.sql
   ```

---

### Step 5: Run Project

Open browser:

```text
http://localhost/college_miniproject_system/
```

---

## Admin Login

```text
Email: admin@college.com
Password: admin123
```

---

## Project Structure

```text
college_miniproject_system/
│
├── admin/
├── assets/
│   ├── css/
│   ├── js/
│
├── uploads/
├── database.sql
├── index.php
└── README.md
```

---

## Future Improvements

- Authentication sessions
- Password hashing
- Email notifications
- Search and filtering
- Pagination
- Mobile responsive dashboard
- Analytics dashboard
- Project progress tracking
- Faculty approval workflow enhancement

---

## Learning Outcomes

This project helped in understanding:
- Full-stack web development
- Database integration using MySQL
- File upload handling in PHP
- Admin dashboard development
- CRUD operations
- Team and project management systems

---

## License

This project is licensed under the MIT License.

---

## Developer

Developed by Yana Parikh

GitHub:
https://github.com/YanaParikh04
