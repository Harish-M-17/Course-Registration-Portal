<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$message = "";

if(isset($_POST['add_course'])){

    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    $department = trim($_POST['department']);
    $credits = trim($_POST['credits']);
    $faculty_name = trim($_POST['faculty_name']);
    $description = trim($_POST['description']);
    $max_seats = trim($_POST['max_seats']);

    // Check duplicate course code
    $check = $conn->prepare("SELECT id FROM courses WHERE course_code=?");
    $check->execute([$course_code]);

    if($check->rowCount() > 0){

        $message = "<div class='alert alert-danger'>
        Course Code already exists.
        </div>";

    }else{

        $stmt = $conn->prepare("
        INSERT INTO courses
        (
            course_code,
            course_name,
            department,
            credits,
            faculty_name,
            description,
            max_seats,
            available_seats
        )
        VALUES
        (?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $course_code,
            $course_name,
            $department,
            $credits,
            $faculty_name,
            $description,
            $max_seats,
            $max_seats
        ]);

        $message = "<div class='alert alert-success'>
        Course Added Successfully.
        </div>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Add Course</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand">
Admin Panel
</a>

<a href="dashboard.php" class="btn btn-light">
Dashboard
</a>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Add New Course</h3>

</div>

<div class="card-body">

<?= $message ?>

<form method="POST">

<div class="mb-3">

<label>Course Code</label>

<input
type="text"
name="course_code"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Course Name</label>

<input
type="text"
name="course_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Department</label>

<input
type="text"
name="department"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Credits</label>

<input
type="number"
name="credits"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Faculty Name</label>

<input
type="text"
name="faculty_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"
required></textarea>

</div>

<div class="mb-3">

<label>Maximum Seats</label>

<input
type="number"
name="max_seats"
class="form-control"
required>

</div>

<button
type="submit"
name="add_course"
class="btn btn-success">

Add Course

</button>

<a href="dashboard.php" class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>
</html>