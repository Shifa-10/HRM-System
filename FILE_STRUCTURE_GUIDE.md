# Job Application Feature - File Structure

```
HRMS/
│
├── 📄 index.php (MODIFIED)
│   └── Added "Apply for Job" section and navigation link
│
├── 📄 apply_job.php (NEW)
│   └── Job application form for candidates
│
├── 📄 login.php (MODIFIED)
│   └── Added temp password check and redirect
│
├── 📄 force_password_change.php (NEW)
│   └── Password change page for first-time login
│
├── 📄 create_job_applications_table.sql (NEW)
│   └── SQL schema for database setup
│
├── 📄 setup_job_applications.php (NEW)
│   └── PHP script to execute SQL setup
│
├── 📄 setup_job_feature.bat (NEW)
│   └── Batch file for easy setup
│
├── 📄 JOB_APPLICATION_README.md (NEW)
│   └── Complete documentation
│
├── 📄 IMPLEMENTATION_SUMMARY.md (NEW)
│   └── Feature summary and workflow
│
├── 📁 uploads/ (NEW)
│   └── Stores uploaded resume files
│
├── 📁 HR/
│   ├── 📄 hr_db.php (MODIFIED)
│   │   └── Added Job Applications link in sidebar
│   │
│   ├── 📄 employees.php (MODIFIED)
│   │   └── Added Job Applications link in sidebar
│   │
│   └── 📄 job_applications.php (NEW)
│       └── HR panel to manage applications
│
└── 📁 config/
    └── 📄 db.php (EXISTING)
        └── Database connection
```

---

## 🎯 Key Components

### Frontend (Candidate Side)
```
Landing Page (index.php)
        ↓
Apply for Job Link
        ↓
Application Form (apply_job.php)
        ↓
Submit Application
        ↓
Database (job_applications table)
```

### Backend (HR Side)
```
HR Login
        ↓
HR Dashboard (hr_db.php)
        ↓
Job Applications (job_applications.php)
        ↓
View/Accept/Reject
        ↓
Accept → Create Employee Account
        ↓
Generate Temp Password
```

### Employee Side
```
Login with Temp Password
        ↓
Force Password Change (force_password_change.php)
        ↓
Set New Password
        ↓
Access Dashboard
```

---

## 📊 Database Structure

### job_applications Table
```
┌─────────────┬──────────────┬─────────────┐
│ Field       │ Type         │ Default     │
├─────────────┼──────────────┼─────────────┤
│ id          │ INT          │ AUTO_INC    │
│ full_name   │ VARCHAR(100) │ -           │
│ email       │ VARCHAR(100) │ -           │
│ phone       │ VARCHAR(15)  │ -           │
│ city        │ VARCHAR(50)  │ -           │
│ qualification│ VARCHAR(100)│ -           │
│ position    │ VARCHAR(100) │ -           │
│ resume      │ VARCHAR(255) │ -           │
│ status      │ ENUM         │ 'Pending'   │
│ applied_date│ TIMESTAMP    │ CURRENT     │
└─────────────┴──────────────┴─────────────┘
```

### users Table (Modified)
```
Added Column:
┌──────────────┬──────────┬─────────┐
│ Field        │ Type     │ Default │
├──────────────┼──────────┼─────────┤
│ temp_password│ TINYINT  │ 0       │
└──────────────┴──────────┴─────────┘
```

---

## 🔗 URL Routes

| Page | URL | Access |
|------|-----|--------|
| Landing Page | `/HRMS/index.php` | Public |
| Apply for Job | `/HRMS/apply_job.php` | Public |
| HR Login | `/HRMS/HR/hr_login.php` | Public |
| Job Applications | `/HRMS/HR/job_applications.php` | HR Only |
| Employee Login | `/HRMS/login.php` | Public |
| Force Password Change | `/HRMS/force_password_change.php` | Authenticated |
| Setup | `/HRMS/setup_job_applications.php` | Admin |

---

## 🎨 UI Components

### Navigation Bar (index.php)
```
[TechNova Solution] [Home] [Benefits] [About Us] [Apply for Job] [HR Panel] [Admin Panel]
```

### Application Form Fields
```
┌─────────────────────────────────┐
│ Full Name:     [____________]   │
│ Email:         [____________]   │
│ Phone Number:  [____________]   │
│ City:          [____________]   │
│ Qualification: [____________]   │
│ Position:      [▼ Dropdown  ]   │
│ Resume:        [Choose File ]   │
│                                 │
│        [Submit Application]     │
└─────────────────────────────────┘
```

### HR Applications Table
```
┌────┬──────┬───────┬───────┬──────┬──────────┬─────────┬────────┬────────┬──────┬────────┐
│ ID │ Name │ Email │ Phone │ City │ Qual.    │ Position│ Resume │ Status │ Date │ Action │
├────┼──────┼───────┼───────┼──────┼──────────┼─────────┼────────┼────────┼──────┼────────┤
│ 1  │ John │ j@... │ 98... │ NYC  │ B.Tech   │ Dev     │ [View] │ Pending│ 1-Jan│[Accept]│
│    │      │       │       │      │          │         │        │        │      │[Reject]│
└────┴──────┴───────┴───────┴──────┴──────────┴─────────┴────────┴────────┴──────┴────────┘
```

---

## 🔄 Data Flow

### Application Submission
```
Candidate → Form → Validation → File Upload → Database → Success Message
```

### HR Accept Flow
```
HR Click Accept → Get Application Data → Generate Temp Password → 
Create Employee → Update Status → Show Credentials Alert
```

### Employee First Login
```
Login → Check temp_password → Redirect to Change Password → 
Update Password → Set temp_password=0 → Dashboard Access
```

---

## 📦 Dependencies

- PHP 7.4+
- MySQL 5.7+
- Bootstrap 5.3.2
- Font Awesome 6.5.0
- XAMPP/WAMP/LAMP

---

## 🛠️ Installation Steps

1. **Setup Database**
   ```
   Run: setup_job_applications.php
   ```

2. **Verify Folders**
   ```
   Check: uploads/ folder exists
   ```

3. **Test Application**
   ```
   Visit: index.php → Apply for Job
   ```

4. **HR Panel**
   ```
   Login: HR Panel → Job Applications
   ```

---

## ✨ Features Highlight

✅ **Responsive Design** - Works on all devices
✅ **File Upload** - Resume upload with validation
✅ **Status Management** - Pending/Accepted/Rejected
✅ **Auto Employee Creation** - On acceptance
✅ **Temp Password** - Secure first-time login
✅ **Forced Password Change** - Enhanced security
✅ **Role-Based Access** - HR-only management
✅ **Clean UI** - Modern and professional

---

**Ready to Use!** 🚀

Follow the setup instructions in JOB_APPLICATION_README.md
