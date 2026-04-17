@echo off
echo ========================================
echo Starting HRMS Application
echo ========================================
echo.
echo Checking MySQL Connection...
c:\xampp\php\php.exe test_connection.php
echo.
echo Starting PHP Server on http://localhost:8000
echo.
echo Access Points:
echo - Employee Login: http://localhost:8000/login.php
echo - HR Login: http://localhost:8000/HR/hr_login.php
echo - Admin Dashboard: http://localhost:8000/admin/dashboard.php
echo.
echo Press Ctrl+C to stop the server
echo ========================================
c:\xampp\php\php.exe -S localhost:8000
