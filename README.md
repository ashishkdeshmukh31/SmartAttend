# Attendance Management System

This project is a web-based Attendance Management System designed for educational institutions. It allows staff and administrators to manage student attendance, generate reports, and handle user and subject data efficiently.

## Features
- Student attendance submission and reporting
- Admin panel for managing students, subjects, and users
- CSV data upload and download
- Attendance report generation (Excel/PDF)
- User authentication and role-based access
- Modern UI with custom styles

## Folder Structure
- `admin/` - Admin panel scripts and data files
- `staff/` - Staff panel scripts for attendance management
- `images/` - Project images
- `css/` - Stylesheets
- Root PHP files for main site navigation and logic

## Getting Started
1. Clone the repository:
   ```sh
   git clone <repo-url>
   ```
2. Set up a local web server (e.g., XAMPP, WAMP) and place the project folder in the server's root directory.
3. Import or create the required database and configure `connect.php` with your database credentials.
4. Access the application via your browser at `http://localhost/AttendanceFinal`.

## Requirements
- PHP 7.x or higher
- MySQL/MariaDB
- Web server (Apache recommended)

## Usage
- Admins can add/edit/delete students, subjects, and users.
- Staff can submit attendance and generate reports.
- Attendance data can be exported to Excel or PDF.

## Contributing
Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License
This project is open source and available under the MIT License.
