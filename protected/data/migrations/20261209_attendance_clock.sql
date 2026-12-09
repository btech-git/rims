-- Attendance clock-in/out with photo, face match and GPS
-- Run once against raperind_db (MySQL). Safe to read top to bottom; no data is changed.

-- 1. Branch location used for the geofence check (all nullable; branches without a
--    location are recorded but never flagged as "outside").
ALTER TABLE `rims_branch`
    ADD COLUMN `latitude` DECIMAL(10,7) NULL DEFAULT NULL,
    ADD COLUMN `longitude` DECIMAL(10,7) NULL DEFAULT NULL,
    ADD COLUMN `attendance_radius` INT(11) NULL DEFAULT NULL COMMENT 'meters';

-- 2. One reference face per employee. descriptor is the 128-number face-api.js
--    descriptor (JSON array) computed from the reference photo.
CREATE TABLE IF NOT EXISTS `rims_employee_face_reference` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `employee_id` INT(11) NOT NULL,
    `photo_filename` VARCHAR(100) NOT NULL,
    `descriptor` TEXT NOT NULL,
    `user_id_created` INT(11) NULL DEFAULT NULL,
    `created_datetime` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_employee_face_reference_employee` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. Every clock in / clock out event, with photo, face result and location.
--    employee_timesheet_id links to the daily row that payroll and reports read.
CREATE TABLE IF NOT EXISTS `rims_employee_attendance_log` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `employee_id` INT(11) NOT NULL,
    `employee_timesheet_id` INT(11) NULL DEFAULT NULL,
    `branch_id` INT(11) NULL DEFAULT NULL,
    `clock_type` VARCHAR(3) NOT NULL COMMENT 'in / out',
    `log_datetime` DATETIME NOT NULL COMMENT 'server time, Asia/Jakarta',
    `device_datetime` DATETIME NULL DEFAULT NULL COMMENT 'time reported by the phone',
    `latitude` DECIMAL(10,7) NOT NULL,
    `longitude` DECIMAL(10,7) NOT NULL,
    `gps_accuracy` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'meters',
    `distance_from_branch` DECIMAL(12,2) NULL DEFAULT NULL COMMENT 'meters',
    `is_inside_geofence` TINYINT(1) NULL DEFAULT NULL COMMENT 'NULL = branch has no location',
    `face_distance` DECIMAL(6,4) NULL DEFAULT NULL COMMENT 'lower is more similar',
    `is_face_matched` TINYINT(1) NULL DEFAULT NULL COMMENT 'NULL = no reference photo',
    `photo_filename` VARCHAR(100) NOT NULL,
    `review_status` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0 = not reviewed, 1 = accepted, 2 = rejected',
    `review_note` VARCHAR(200) NULL DEFAULT NULL,
    `user_id_reviewed` INT(11) NULL DEFAULT NULL,
    `reviewed_datetime` DATETIME NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` VARCHAR(255) NULL DEFAULT NULL,
    `user_id` INT(11) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_employee_attendance_log_employee_date` (`employee_id`, `log_datetime`),
    KEY `idx_employee_attendance_log_timesheet` (`employee_timesheet_id`),
    KEY `idx_employee_attendance_log_branch_date` (`branch_id`, `log_datetime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
