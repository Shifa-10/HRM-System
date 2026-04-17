ALTER TABLE users 
ADD COLUMN address VARCHAR(255) AFTER email,
ADD COLUMN phone VARCHAR(20) AFTER address,
ADD COLUMN gender VARCHAR(10) AFTER phone,
ADD COLUMN department VARCHAR(100) AFTER role,
ADD COLUMN designation VARCHAR(100) AFTER department,
ADD COLUMN salary DECIMAL(10,2) AFTER designation,
ADD COLUMN joining_date DATE AFTER salary;
