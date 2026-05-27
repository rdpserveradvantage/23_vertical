-- create_daily_partition.sql
USE esurv;

-- Alter the table to add partitions
-- Note: This is an example; modify to suit your needs and database schema

SET @startDate = CURDATE(); -- Start from today or any specific date
SET @endDate = DATE_ADD(@startDate, INTERVAL 30 DAY); -- Adjust the interval as needed

-- Generate partitioning SQL dynamically
SET @sql = CONCAT('ALTER TABLE alerts PARTITION BY RANGE (TO_DAYS(receivedtime)) (');
WHILE @startDate <= @endDate DO
    SET @nextDate = DATE_ADD(@startDate, INTERVAL 1 DAY);
    SET @sql = CONCAT(@sql, 'PARTITION p', DATE_FORMAT(@startDate, '%Y%m%d'), ' VALUES LESS THAN (TO_DAYS(\'', @nextDate, '\')), ');
    SET @startDate = @nextDate;
END WHILE;

-- Add final partition
SET @sql = CONCAT(@sql, 'PARTITION p_max VALUES LESS THAN (MAXVALUE));');

-- Execute the SQL statement
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
