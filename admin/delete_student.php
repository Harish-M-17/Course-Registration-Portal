<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

if(!isset($_GET['id'])){
    die("Student ID not found.");
}

$id = $_GET['id'];

// Delete registrations first
$stmt = $conn->prepare("
DELETE FROM registrations
WHERE student_id=?
");

$stmt->execute([$id]);

// Delete student
$stmt = $conn->prepare("
DELETE FROM students
WHERE id=?
");

$stmt->execute([$id]);

header("Location: manage_students.php");
exit();
?>