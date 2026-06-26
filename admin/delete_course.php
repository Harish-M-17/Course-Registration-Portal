<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

if (!isset($_GET['id'])) {
    die("Course ID not found.");
}

$id = $_GET['id'];

// Check if the course exists
$check = $conn->prepare("SELECT * FROM courses WHERE id=?");
$check->execute([$id]);

if ($check->rowCount() == 0) {
    die("Course not found.");
}

// Delete the course
$delete = $conn->prepare("DELETE FROM courses WHERE id=?");
$delete->execute([$id]);

header("Location: view_courses.php");
exit();
?>