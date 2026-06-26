<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/database.php";

$student_id = $_SESSION['student_id'];
$course_code = $_GET['code'];

// Find the course ID
$stmt = $conn->prepare("
SELECT id
FROM courses
WHERE course_code=?
");

$stmt->execute([$course_code]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$course){
    die("Course not found.");
}

$course_id = $course['id'];

// Delete registration
$delete = $conn->prepare("
DELETE FROM registrations
WHERE student_id=?
AND course_id=?
");

$delete->execute([$student_id,$course_id]);

// Increase available seats
$update = $conn->prepare("
UPDATE courses
SET available_seats = available_seats + 1
WHERE id=?
");

$update->execute([$course_id]);

header("Location: my_courses.php");
exit();
?>