<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/database.php";

$student_id = $_SESSION['student_id'];
if (!isset($_GET['id'])) {
    die("Course ID is missing.");
}

$course_id = (int)$_GET['id'];

// Check if already registered
$check = $conn->prepare("
SELECT *
FROM registrations
WHERE student_id=?
AND course_id=?
");

$check->execute([$student_id,$course_id]);

if($check->rowCount()>0){

    die("You have already registered for this course.");

}

// Check available seats
$course = $conn->prepare("
SELECT available_seats
FROM courses
WHERE id=?
");

$course->execute([$course_id]);

$data = $course->fetch(PDO::FETCH_ASSOC);

if($data['available_seats']<=0){

    die("No seats available.");

}

// Register course
$register = $conn->prepare("
INSERT INTO registrations(student_id,course_id)
VALUES(?,?)
");

$register->execute([$student_id,$course_id]);

// Reduce seat
$update = $conn->prepare("
UPDATE courses
SET available_seats = available_seats - 1
WHERE id=?
");

$update->execute([$course_id]);

header("Location: my_courses.php");
exit();
?>