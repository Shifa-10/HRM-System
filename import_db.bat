@echo off
cd /d c:\xampp\htdocs\HRMS
echo Importing database...
"c:\xampp\mysql\bin\mysql.exe" -u root -pshifa123 < hrms_backup.sql
echo Done!
pause
