-- Add new columns to option_images table
ALTER TABLE option_images 
ADD COLUMN file_size INT(11) DEFAULT NULL COMMENT 'Size in bytes';

ALTER TABLE option_images 
ADD COLUMN file_type VARCHAR(50) DEFAULT NULL COMMENT 'MIME type';

ALTER TABLE option_images 
ADD COLUMN storage_type ENUM('local','url','cloud') DEFAULT 'local';
