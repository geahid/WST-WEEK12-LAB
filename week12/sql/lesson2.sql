-- Week 12 Lesson 2. Paste the WHOLE file in phpMyAdmin's SQL tab. Safe to run again.
USE wst_school;

CREATE TABLE IF NOT EXISTS api_keys (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  api_key    CHAR(64) NOT NULL UNIQUE,
  user_id    INT NOT NULL,
  revoked_at DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  body       VARCHAR(500) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Task 2 needs 3+ pages. This adds 25 test students (emails are unique, so re-running adds nothing new). Delete later: DELETE FROM students WHERE email LIKE 'paging%@example.test';
INSERT INTO students (name, email, year_level)
SELECT CONCAT('Paging Test ', n), CONCAT('paging', n, '@example.test'), 1
FROM (SELECT a.N + b.N * 10 + 1 AS n FROM
       (SELECT 0 N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a,
       (SELECT 0 N UNION SELECT 1 UNION SELECT 2) b) nums
WHERE n <= 25
ON DUPLICATE KEY UPDATE name = name;
