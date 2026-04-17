# Job Application Feature - Setup Instructions

## 🚀 Setup Steps

### 1. Run Database Setup
Open your browser and navigate to:
```
http://localhost/HRMS/setup_job_applications.php
```
This will create the `job_applications` table and add the `temp_password` column to the `users` table.

### 2. Verify Uploads Folder
The `uploads` folder has been created to store resume files. Ensure it has write permissions.

---

## 📋 Feature Overview

### Landing Page (index.php)
- Added "Apply for Job" section in navigation
- New section with "Apply Now" button

### Job Application Form (apply_job.php)
- Fields: Full Name, Email, Phone, City, Qualification, Position, Resume Upload
- Accepts PDF, DOC, DOCX files
- Stores data in `job_applications` table with status "Pending"

### HR Panel (HR/job_applications.php)
- View all job applications in a table
- See candidate details and download resume
- Accept or Reject applications

### Accept Flow:
1. HR clicks "Accept"
2. System generates temporary password (e.g., Temp1234)
3. Creates employee account in `users` table
4. Displays credentials in alert (HR should share with employee)
5. Updates application status to "Accepted"

### Reject Flow:
1. HR clicks "Reject"
2. Updates application status to "Rejected"

### Employee First Login (force_password_change.php):
1. Employee logs in with temporary password
2. Redirected to password change page
3. Must set new password before accessing dashboard
4. After password change, `temp_password` flag is set to 0

---

## 🔗 Access URLs

- **Landing Page**: http://localhost/HRMS/index.php
- **Apply for Job**: http://localhost/HRMS/apply_job.php
- **HR Panel - Job Applications**: http://localhost/HRMS/HR/job_applications.php
- **Employee Login**: http://localhost/HRMS/login.php

---

## 📊 Database Tables

### job_applications
- id (Primary Key)
- full_name
- email
- phone
- city
- qualification
- position
- resume (filename)
- status (Pending/Accepted/Rejected)
- applied_date

### users (Modified)
- Added: temp_password (0 or 1)

---

## ✅ Testing Flow

1. **Apply for Job**:
   - Go to landing page → Click "Apply Now"
   - Fill form and upload resume
   - Submit application

2. **HR Review**:
   - Login to HR Panel
   - Go to "Job Applications"
   - View candidate details
   - Click "Accept" or "Reject"

3. **Employee Login** (if accepted):
   - Use email and temporary password provided by HR
   - System forces password change
   - Set new password
   - Access employee dashboard

---

## 📝 Notes

- Resume files are stored in `/uploads/` folder
- Temporary passwords are in format: Temp1234 (random 4 digits)
- HR receives credentials in alert popup after accepting application
- Employee cannot access dashboard until password is changed
- Application status cannot be changed once Accepted/Rejected

---

## 🎯 Features Implemented

✅ Job application form on landing page
✅ Resume upload functionality
✅ Store applications in database
✅ HR panel to view applications
✅ Accept/Reject functionality
✅ Auto-create employee account on accept
✅ Generate temporary password
✅ Force password change on first login
✅ Update application status
✅ View resume in HR panel

---

Developed for HRMS - TechNova Solution
