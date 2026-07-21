-- EduTrack SA Exercise 03: JOIN queries and DML statements
-- Run the Exercise 01 setup script first, then run this file in MySQL Workbench.

USE edutrack_sa;

-- Task 1: Use INNER JOIN across trainees, enrolments, and courses to show the enrolment list.
SELECT e.enrolment_id,
       CONCAT(t.first_name, ' ', t.last_name) AS trainee_name,
       c.course_name,
       e.enrolment_date,
       e.status
FROM enrolments AS e
INNER JOIN trainees AS t ON t.trainee_id = e.trainee_id
INNER JOIN courses AS c ON c.course_id = e.course_id
ORDER BY e.enrolment_date ASC, trainee_name ASC;

-- Task 2: Use INNER JOIN to pair every course with its facilitator.
SELECT c.course_id,
       c.course_name,
       c.duration_weeks,
       CONCAT(f.first_name, ' ', f.last_name) AS facilitator_name
FROM courses AS c
INNER JOIN facilitators AS f ON f.facilitator_id = c.facilitator_id
ORDER BY c.course_name ASC;

-- Task 3: Use LEFT JOIN to show all trainees, including those with no enrolment.
SELECT t.trainee_id,
       CONCAT(t.first_name, ' ', t.last_name) AS trainee_name,
       t.province,
       c.course_name
FROM trainees AS t
LEFT JOIN enrolments AS e ON e.trainee_id = t.trainee_id
LEFT JOIN courses AS c ON c.course_id = e.course_id
ORDER BY t.last_name ASC, t.first_name ASC, c.course_name ASC;

-- Task 4: Use RIGHT JOIN to show all courses, including courses with no enrolled trainees.
SELECT c.course_id,
       c.course_name,
       t.trainee_id,
       CONCAT(t.first_name, ' ', t.last_name) AS trainee_name,
       e.status
FROM enrolments AS e
INNER JOIN trainees AS t ON t.trainee_id = e.trainee_id
RIGHT JOIN courses AS c ON c.course_id = e.course_id
ORDER BY c.course_name ASC, trainee_name ASC;

-- Task 5: Update only Sanele Dlamini's province from KwaZulu-Natal to Gauteng.
UPDATE trainees
SET province = 'Gauteng'
WHERE trainee_id = 1
  AND first_name = 'Sanele'
  AND last_name = 'Dlamini';

-- Task 6: Update only Daniel Mamphela's enrolment in Full Stack Web Development to Completed.
UPDATE enrolments
SET status = 'Completed'
WHERE enrolment_id = 3
  AND trainee_id = 3
  AND course_id = 1;

-- Task 7: Delete only Daniel Mamphela's Full Stack Web Development enrolment.
-- ORDER BY and LIMIT ensure that, even if duplicate records exist, only one intended row is removed.
DELETE FROM enrolments
WHERE trainee_id = 3
  AND course_id = 1
ORDER BY enrolment_id ASC
LIMIT 1;

-- Task 8 (Mini challenge): Show active courses with more than one active trainee, highest count first.
SELECT c.course_id,
       c.course_name,
       CONCAT(f.first_name, ' ', f.last_name) AS facilitator_name,
       COUNT(e.enrolment_id) AS active_trainee_count
FROM courses AS c
INNER JOIN facilitators AS f ON f.facilitator_id = c.facilitator_id
INNER JOIN enrolments AS e ON e.course_id = c.course_id
WHERE e.status = 'Active'
GROUP BY c.course_id, c.course_name, f.first_name, f.last_name
HAVING COUNT(e.enrolment_id) > 1
ORDER BY active_trainee_count DESC, c.course_name ASC;

-- Stretch Task 1: Find the facilitator responsible for the most enrolled trainees.
SELECT f.facilitator_id,
       CONCAT(f.first_name, ' ', f.last_name) AS facilitator_name,
       COUNT(e.enrolment_id) AS trainee_count
FROM facilitators AS f
INNER JOIN courses AS c ON c.facilitator_id = f.facilitator_id
LEFT JOIN enrolments AS e ON e.course_id = c.course_id
GROUP BY f.facilitator_id, f.first_name, f.last_name
ORDER BY trainee_count DESC, facilitator_name ASC
LIMIT 1;

-- Stretch Task 2: Add a facilitator, create a course for them, and enrol two existing trainees.
START TRANSACTION;

INSERT INTO facilitators (first_name, last_name, email, phone)
VALUES ('Nomsa', 'Zulu', 'nomsa.zulu@edutrack.co.za', '+27-21-555-0105');

SET @new_facilitator_id = LAST_INSERT_ID();

INSERT INTO courses (course_name, duration_weeks, facilitator_id)
VALUES ('SQL Reporting Essentials', 4, @new_facilitator_id);

SET @new_course_id = LAST_INSERT_ID();

INSERT INTO enrolments (trainee_id, course_id, enrolment_date, status)
VALUES (1, @new_course_id, CURDATE(), 'Active'),
       (2, @new_course_id, CURDATE(), 'Active');

COMMIT;

-- Stretch Task 3: Find trainees enrolled in more than one course.
SELECT t.trainee_id,
       CONCAT(t.first_name, ' ', t.last_name) AS trainee_name,
       COUNT(DISTINCT e.course_id) AS course_count
FROM trainees AS t
INNER JOIN enrolments AS e ON e.trainee_id = t.trainee_id
GROUP BY t.trainee_id, t.first_name, t.last_name
HAVING COUNT(DISTINCT e.course_id) > 1
ORDER BY course_count DESC, trainee_name ASC;
