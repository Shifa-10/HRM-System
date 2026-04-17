@echo off
title HRMS Project Setup and Run
color 0A

echo ============================================
echo    HRMS PROJECT - COMPLETE SETUP
echo ============================================
echo.

REM Step 1: Import Database
echo [STEP 1] Importing Database to MySQL...
"c:\xampp\mysql\bin\mysql.exe" -u root -pshifa123 < "c:\xampp\htdocs\HRMS\hrms_backup.sql" 2>nul
if %errorlevel% equ 0 (
    echo [SUCCESS] Database imported successfully!
) else (
    echo [WARNING] Database may already exist or MySQL not running
)
echo.

REM Step 2: Test Connection
echo [STEP 2] Testing Database Connection...
"c:\xampp\php\php.exe" -r "$conn = mysqli_connect('localhost', 'root', 'shifa123', 'hrms', 3306); if($conn){echo '[SUCCESS] Connected to MySQL!\n';mysqli_close($conn);}else{echo '[ERROR] Connection failed!\n';}"
echo.

REM Step 3: Start PHP Server
echo [STEP 3] Starting PHP Development Server...
echo.
echo ============================================
echo    SERVER RUNNING ON http://localhost:8000
echo ============================================
echo.
echo Access URLs:
echo   - Employee Login: http://localhost:8000/login.php
echo   - HR Login:       http://localhost:8000/HR/hr_login.php
echo   - Admin Dashboard: http://localhost:8000/admin/dashboard.php
echo.
echo Login Credentials:
echo   Employee: shifa@gmail.com
echo   HR:       hr@gmail.com
echo   Employee: falak@gmail.com
echo.
echo Press Ctrl+C to stop the server
echo ============================================
echo.

cd /d "c:\xampp\htdocs\HRMS"
"c:\xampp\php\php.exe" -S localhost:8000
