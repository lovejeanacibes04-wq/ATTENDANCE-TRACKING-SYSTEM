# Attendance Tracking System - Metro Bais Department

## Overview
This is a complete attendance tracking system designed for the Metro Bais Department with automatic time tracking, employee management, and attendance reporting features.

## Features
✅ **Employee Time In/Out** - Employees can log in with their ID number
✅ **Automatic Attendance Status** 
   - PRESENT: Login at 8:00 AM or earlier (on time)
   - LATE: Login from 8:01 AM onwards (but still worked/present)
   - ABSENT: No login or login after 12:00 PM
✅ **Admin Dashboard** - View all employees and attendance records
✅ **Employee Registration** - Add new employees with ID, name, position, and contact info
✅ **Employee Data Management** - Edit and delete employee records
✅ **Attendance Reports** - View daily attendance with filters by status
✅ **Real-time Clock** - Automatic date and time tracking (Philippine Time)

## Installation & Setup

### Prerequisites
- XAMPP (or any PHP server with MySQL)
- PHP 7.0+
- MySQL 5.7+

### Steps to Install

1. **Place the project in XAMPP directory:**
   ```
   Copy the entire "attendance tracking system" folder to:
   C:\xampp\htdocs\
   ```

2. **Start XAMPP Services:**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

3. **Access the Application:**
   ```
   Open your browser and go to:
   http://localhost/attendance%20tracking%20system/
   ```

4. **First Time Setup:**
   - The database will be created automatically on first access
   - Tables (employees and attendance) will be created automatically
   - Go to Admin Panel to register employees

## User Guide

### For Employees
1. Go to the home page and click "Employee Time In/Out"
2. Enter your 4-digit Employee ID
3. Click "TIME IN" when you arrive - your status will be automatically set based on time
4. Click "TIME OUT" when you leave
5. You can only time in once per day

### For Admins
1. Go to the home page and click "Admin Panel"
2. **Dashboard**: View total employees and see all registered employees
3. **Register Employee**: 
   - Click "Add New Employee"
   - Fill in employee details (ID number must be unique)
   - Department is automatically set to "Metro Bais"
   - Click "Register Employee"
4. **Attendance Records**:
   - Select a date to view attendance
   - Filter by status (Present, Late, Absent)
   - View employee time in and time out
5. **Edit Employee**:
   - Click "Edit" button next to employee
   - Modify details
   - Click "Update Employee"
6. **Delete Employee**:
   - Click "Delete" button next to employee
   - Confirm deletion (this also removes all their attendance records)

## Database Structure

### employees table
- employee_id: Auto-increment primary key
- id_number: Unique employee ID
- first_name: Employee first name
- last_name: Employee last name
- position: Job position
- department: Department name (auto-filled as "Metro Bais")
- email: Email address (optional)
- phone: Phone number (optional)
- created_at: Registration timestamp

### attendance table
- attendance_id: Auto-increment primary key
- employee_id: Foreign key to employees
- id_number: Employee ID number
- date_attendance: Date of attendance
- time_in: Time of arrival
- time_out: Time of departure
- status: PRESENT, LATE, or ABSENT
- created_at: Record timestamp
- unique_daily_attendance: Unique constraint per employee per day

## Attendance Status Logic

| Time In       | Status  | Description |
|---------------|---------|-------------|
| 8:00 AM or earlier | PRESENT | On time |
| 8:01 AM - 11:59 AM | LATE    | Late but still worked/present |
| 12:00 PM or later | ABSENT  | Too late, counted as absent |
| No time in    | ABSENT  | Did not show up |

## File Structure
```
attendance tracking system/
├── index.php (Main landing page)
├── database/
│   └── conn.php (Database connection)
├── model/
│   └── AttendanceHelper.php (Helper functions)
├── src/
│   ├── employee.php (Employee time in/out interface)
│   ├── home.php
│   └── assets/
│       └── css/
│           ├── employee.css
│           └── admin.css
├── public/
│   └── admin/
│       ├── index.php (Admin dashboard)
│       ├── register.php (Employee registration)
│       ├── edit.php (Edit employee)
│       └── attendance.php (Attendance records)
```

## Troubleshooting

### Database Connection Error
- Make sure MySQL is running in XAMPP
- Check if database name is correct in `database/conn.php`
- Verify username and password (default: root with no password)

### Employee ID Not Found
- Make sure the employee has been registered in Admin Panel first
- Check the exact ID number you registered

### Styling Issues
- Clear browser cache (Ctrl+F5)
- Make sure all CSS files are being loaded

## Security Notes
⚠️ This is a demonstration system. For production use:
- Add user authentication and login
- Use prepared statements instead of direct SQL queries
- Implement password hashing
- Add HTTPS support
- Implement proper access controls
- Add audit logging

## Support
For issues or questions, contact the IT Department of Metro Bais.

---
**Last Updated:** February 2026
**Version:** 1.0
