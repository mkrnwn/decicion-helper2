DROP PROCEDURE IF EXISTS UpgradeOptionsTable;
DELIMITER $$
CREATE PROCEDURE UpgradeOptionsTable()
BEGIN
    -- Add brand
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'options' AND COLUMN_NAME = 'brand') THEN
        ALTER TABLE `options` ADD COLUMN `brand` VARCHAR(100) NULL AFTER `name`;
    END IF;

    -- Add short_description
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'options' AND COLUMN_NAME = 'short_description') THEN
        ALTER TABLE `options` ADD COLUMN `short_description` VARCHAR(255) NULL AFTER `brand`;
    END IF;

    -- Add specifications
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'options' AND COLUMN_NAME = 'specifications') THEN
        ALTER TABLE `options` ADD COLUMN `specifications` TEXT NULL AFTER `description`;
    END IF;

    -- Add image_url
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'options' AND COLUMN_NAME = 'image_url') THEN
        ALTER TABLE `options` ADD COLUMN `image_url` VARCHAR(255) NULL AFTER `specifications`;
    END IF;
END $$
DELIMITER ;
CALL UpgradeOptionsTable();
DROP PROCEDURE UpgradeOptionsTable;
