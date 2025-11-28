# School Management System

A comprehensive, responsive, and modern school management system built with PHP, MySQL, Tailwind CSS, and JavaScript.

## Features

- Multi-user access with role-based permissions
- Responsive design for all devices
- Academic management (classes, subjects, timetable)
- Student information system (admissions, profiles, attendance)
- Parent portal
- Teacher dashboard
- Attendance management
- Finance & fee management
- Library management
- Hostel management
- Transport management
- Communication module
- Reports and analytics
- Online learning tools

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx)
- Modern web browser

## Installation

1. Clone the repository or download the ZIP file and extract it to your web server's document root.

```bash
git clone https://github.com/yourusername/school-management-system.git
```

2. Create a MySQL database for the application.

3. Configure the database connection in `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_database_username');
define('DB_PASS', 'your_database_password');
define('DB_NAME', 'school_management_system');
```

4. Run the setup script by visiting `http://your-domain.com/setup.php` in your web browser.

5. After setup is complete, you can log in with the default administrator account:
   - Username: admin
   - Password: admin123

6. Change the default password immediately after logging in.

## Quick Start Guide

1. **User Management**: Add teachers, students, parents, and other staff members through the User Management module.

2. **Academic Setup**:
   - Create classes and sections
   - Add subjects
   - Assign teachers to subjects
   - Create a timetable

3. **Student Management**:
   - Add new students through the Admissions module
   - Assign students to classes
   - Link parents to students

4. **Finance Setup**:
   - Define fee types
   - Set up fee structures for each class
   - Start collecting payments

5. **Attendance**:
   - Mark daily attendance for students
   - Generate attendance reports

6. **Exams & Grading**:
   - Create exam schedules
   - Enter marks and generate report cards

## Module Descriptions

### User Management
Manage all users in the system with role-based access control. Create, edit, and delete users with different roles such as admin, teacher, student, parent, etc.

### Academic Management
Manage classes, sections, subjects, and timetables. Assign teachers to subjects and classes.

### Student Information System
Complete student lifecycle management from admission to graduation. Store student details, academic records, attendance, and more.

### Attendance Management
Track student and staff attendance with various status options (present, absent, late, etc.). Generate detailed attendance reports.

### Finance & Fee Management
Define fee structures, generate invoices, collect payments, and manage financial records. Support for various payment methods and installment plans.

### Library Management
Catalog books, manage borrowing and returns, track overdue books, and calculate fines.

### Hostel Management
Manage hostel blocks, rooms, and student allocations. Track hostel attendance and manage room assignments.

### Transport Management
Manage school buses, routes, stops, and student transport assignments. Track vehicle maintenance and driver details.

### Communication Module
Send announcements, SMS notifications, and emails to students, parents, and staff. Maintain a school calendar with important events.

### Reports & Analytics
Generate various reports for academic performance, attendance, finances, and more. Visualize data with charts and graphs.

## Directory Structure

```
/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── config/
├── includes/
├── pages/
│   ├── admin/
│   ├── teacher/
│   ├── student/
│   └── parent/
├── index.php
├── setup.php
└── README.md
```

## Security Recommendations

1. Change the default administrator password immediately after installation.
2. Use HTTPS for secure communication.
3. Regularly update the system and its dependencies.
4. Implement proper backup procedures.
5. Set appropriate file and directory permissions.

## Troubleshooting

- **Database Connection Issues**: Verify your database credentials in `config/config.php`.
- **Permission Errors**: Ensure the web server has write permissions to necessary directories.
- **Blank Pages**: Check PHP error logs for details.
- **Login Issues**: Clear browser cache or try a different browser.

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgements

- [Tailwind CSS](https://tailwindcss.com/)
- [Font Awesome](https://fontawesome.com/)
- [Chart.js](https://www.chartjs.org/)
- [Alpine.js](https://alpinejs.dev/) 