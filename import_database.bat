@echo off
echo ========================================
echo HRMS Database Import Script
echo ========================================
echo.
echo This will import the database into MySQL
echo Make sure MySQL Workbench is running!
echo.
echo MySQL Command:
echo mysql -u root -pshifa123 ^< hrms_backup.sql
echo.
pause
c:\xampp\mysql\bin\mysql.exe -u root -pshifa123 < hrms_backup.sql
echo.
echo Database imported successfully!
echo.
pause
