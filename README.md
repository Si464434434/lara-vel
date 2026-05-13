# Student Attendance Management System (Laravel + MySQL)

A complete, beginner-friendly and production-oriented Student Attendance Management System with role-based dashboards for Admin, Teacher, and Student.

## Implemented Requirements

- Authentication and authorization for `admin`, `teacher`, `student`
- Admin dashboard with statistics and Chart.js trend chart
- Admin CRUD modules for students, teachers, classes, subjects
- Attendance report with search/filter and monthly view
- Teacher attendance marking and attendance history
- Student attendance percentage, history, and profile update section
- Attendance statuses: `present`, `absent`, `late`
- Date-wise attendance and monthly filtering
- Attendance percentage calculation on student model
- Export attendance to Excel and PDF
- Responsive Bootstrap UI with sidebar navigation, cards, and table layouts
- Dark mode toggle with local storage persistence
- Pagination and flash notifications

## Tech Stack

- Laravel (latest compatible structure)
- PHP 8.2+
- MySQL 8+
- Bootstrap 5
- JavaScript + Chart.js
- Maatwebsite/Laravel-Excel
- barryvdh/laravel-dompdf

## Project Structure

```text
app/
  Exports/AttendanceExport.php
  Http/
    Controllers/
      Admin/
      Auth/
      Student/
      Teacher/
    Middleware/
    Kernel.php
  Models/
  Providers/AppServiceProvider.php
bootstrap/
  app.php
  providers.php
config/
database/
  migrations/
  seeders/DatabaseSeeder.php
public/
  css/app.css
  js/app.js
  index.php
resources/
  views/
    layouts/
    auth/
    admin/
    teacher/
    student/
routes/
  web.php
  console.php
artisan
composer.json
README.md
```

## Step-by-Step Setup (Windows)

1. Install prerequisites:
   - PHP 8.2+ (add to PATH)
   - Composer (add to PATH)
   - MySQL Server
2. Verify tools:
   - `php -v`
   - `composer -V`
   - `mysql --version`
3. Create database in MySQL:
   - `CREATE DATABASE attendance_db;`
4. Install project dependencies:
   - `composer install`
5. Create environment file:
   - `copy .env.example .env`
6. Update database credentials in `.env`:
   - `DB_DATABASE=attendance_db`
   - `DB_USERNAME=your_mysql_user`
   - `DB_PASSWORD=your_mysql_password`
7. Generate app key:
   - `php artisan key:generate`
8. Run migrations and seed demo data:
   - `php artisan migrate --seed`
9. Start application:
   - `php artisan serve`
10. Open in browser:
   - `http://127.0.0.1:8000`

## Demo Accounts

- Admin: `admin@school.com` / `password123`
- Teacher: `teacher1@school.com` / `password123`
- Student: `student1@school.com` / `password123`

## Main Route Groups

- `/admin/*` for admin modules
- `/teacher/*` for teacher modules
- `/student/*` for student modules

## Export Features

- Excel export route: `admin.attendance.export.excel`
- PDF export route: `admin.attendance.export.pdf`

## Production Hardening Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Configure HTTPS and secure cookies.
3. Add authorization policies for fine-grained permissions.
4. Add feature tests for attendance and exports.
5. Use Redis for cache/session/queue in high-traffic environments.
6. Add activity logs and audit trails for attendance edits.
