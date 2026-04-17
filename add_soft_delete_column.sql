-- Add soft delete column to users table
ALTER TABLE users ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL;
