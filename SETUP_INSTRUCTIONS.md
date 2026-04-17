# HRMS Setup Instructions for MySQL Workbench

## Step 1: Import Database
1. Open MySQL Workbench
2. Connect to your local MySQL server (localhost:3306)
3. Click on "Server" → "Data Import"
4. Select "Import from Self-Contained File"
5. Browse and select: `c:\xampp\htdocs\HRMS\hrms_backup.sql`
6. Click "Start Import"

## Step 2: Verify Database
Run this query in MySQL Workbench to verify:
```sql
USE hrms;
SHOW TABLES;
SELECT * FROM users;
```

## Step 3: Start PHP Built-in Server
Open Command Prompt in the HRMS folder and run:
```cmd
cd c:\xampp\htdocs\HRMS
php -S localhost:8000
```

## Step 4: Access the Application
- **Employee Login**: http://localhost:8000/login.php
- **HR Login**: http://localhost:8000/HR/hr_login.php
- **Admin Dashboard**: http://localhost:8000/admin/dashboard.php

## Login Credentials (from database):
- **Employee**: shifa@gmail.com / (password: check database)
- **HR**: hr@gmail.com / (password: check database)
- **Employee 2**: falak@gmail.com / (password: check database)

## Database Configuration
Already configured in `config/db.php`:
- Host: localhost
- Username: root
- Password: shifa123
- Database: hrms
- Port: 3306

## Troubleshooting
If connection fails, verify:
1. MySQL service is running in Windows Services
2. Password in `config/db.php` matches your MySQL root password
3. Port 3306 is not blocked by firewall
