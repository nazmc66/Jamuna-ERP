-- Compatibility fixes for statements that failed in remaining_sql_queries_2544908.sql
-- Safe to run multiple times on the currently selected database.

SET @current_db = DATABASE();

-- grace_type: utf8mb4 databases can fail on full-length unique indexes.
SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.TABLE_CONSTRAINTS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'grace_type'
       AND CONSTRAINT_TYPE = 'PRIMARY KEY') = 0,
    'ALTER TABLE `grace_type` ADD PRIMARY KEY (`ID`)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'grace_type'
       AND INDEX_NAME = 'ZONE_NAME') = 0,
    'ALTER TABLE `grace_type` ADD UNIQUE KEY `ZONE_NAME` (`grace_type`(191))',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'grace_type'
       AND INDEX_NAME = 'ZONE_CODE') = 0,
    'ALTER TABLE `grace_type` ADD KEY `ZONE_CODE` (`ID`)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- item_info: utf8mb4 item_name needs a prefix index to fit older InnoDB limits.
SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.TABLE_CONSTRAINTS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'item_info'
       AND CONSTRAINT_TYPE = 'PRIMARY KEY') = 0,
    'ALTER TABLE `item_info` ADD PRIMARY KEY (`item_id`)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'item_info'
       AND INDEX_NAME = 'item_name') = 0,
    'ALTER TABLE `item_info` ADD UNIQUE KEY `item_name` (`item_name`(191))',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    (SELECT COUNT(*)
     FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = @current_db
       AND TABLE_NAME = 'item_info'
       AND INDEX_NAME = 'item_id') = 0,
    'ALTER TABLE `item_info` ADD KEY `item_id` (`item_id`,`finish_goods_code`)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
