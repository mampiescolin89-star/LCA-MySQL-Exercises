-- week1_mysql_ex02_mampiescolin89-star.sql
-- EduTrack SA Exercise 02: querying, sorting, filtering, and aggregates

USE edutrack_sa;

-- Task 1: List all trainees sorted by surname in ascending order.
SELECT trainee_id, first_name, last_name, email, province
FROM trainees
ORDER BY last_name ASC, first_name ASC;

-- Task 2: List all courses sorted by duration from longest to shortest.
SELECT course_id, course_name, duration_weeks, facilitator_id
FROM courses
ORDER BY duration_weeks DESC, course_name ASC;

-- Task 3: Show the three most recently enrolled records.
SELECT enrolment_id, trainee_id, course_id, enrolment_date, status
FROM enrolments
ORDER BY enrolment_date DESC
LIMIT 3;

-- Task 4: Find all trainees from Gauteng.
SELECT trainee_id, first_name, last_name, email, province
FROM trainees
WHERE province = 'Gauteng';

-- Task 5: Find trainees whose first name starts with the letter S.
SELECT trainee_id, first_name, last_name, email, province
FROM trainees
WHERE first_name LIKE 'S%';

-- Task 6: Find trainees whose first name has exactly six characters (using the _ wildcard).
SELECT trainee_id, first_name, last_name, email, province
FROM trainees
WHERE first_name LIKE '______';

-- Task 7: Find courses that run for more than eight weeks.
SELECT course_id, course_name, duration_weeks
FROM courses
WHERE duration_weeks > 8;

-- Task 8: Find enrolments that are Active or Completed.
SELECT enrolment_id, trainee_id, course_id, enrolment_date, status
FROM enrolments
WHERE status = 'Active' OR status = 'Completed';

-- Task 9: Count the total number of trainees.
SELECT COUNT(*) AS total_trainees
FROM trainees;

-- Task 10: Show the average, shortest, longest, and total course duration.
SELECT AVG(duration_weeks) AS average_duration_weeks,
       MIN(duration_weeks) AS shortest_duration_weeks,
       MAX(duration_weeks) AS longest_duration_weeks,
       SUM(duration_weeks) AS total_duration_weeks
FROM courses;

-- Task 11: Count enrolments for each course.
SELECT c.course_id, c.course_name, COUNT(e.enrolment_id) AS enrolment_count
FROM courses AS c
LEFT JOIN enrolments AS e ON e.course_id = c.course_id
GROUP BY c.course_id, c.course_name
ORDER BY enrolment_count DESC, c.course_name ASC;

-- Task 12: Count trainees in each province.
SELECT province, COUNT(*) AS trainee_count
FROM trainees
GROUP BY province
ORDER BY trainee_count DESC, province ASC;

-- Task 13: Show only provinces with more than one trainee.
SELECT province, COUNT(*) AS trainee_count
FROM trainees
GROUP BY province
HAVING COUNT(*) > 1
ORDER BY trainee_count DESC, province ASC;

-- Stretch task 18: Show the second and third most recently enrolled records.
SELECT enrolment_id, trainee_id, course_id, enrolment_date, status
FROM enrolments
ORDER BY enrolment_date DESC
LIMIT 2 OFFSET 1;

-- Stretch task 19: Find trainees whose email address ends with .co.za.
SELECT trainee_id, first_name, last_name, email, province
FROM trainees
WHERE email LIKE '%.co.za';

-- Stretch task 20: Show facilitators who facilitate more than one course.
SELECT f.facilitator_id,
       CONCAT(f.first_name, ' ', f.last_name) AS facilitator_name,
       COUNT(c.course_id) AS course_count
FROM facilitators AS f
JOIN courses AS c ON c.facilitator_id = f.facilitator_id
GROUP BY f.facilitator_id, f.first_name, f.last_name
HAVING COUNT(c.course_id) > 1
ORDER BY course_count DESC, facilitator_name ASC;
