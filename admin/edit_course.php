<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$id = $_GET['id'];

// Load course details
$stmt = $conn->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$course){
    die("Course not found.");
}

// Update
if(isset($_POST['update'])){

    $course_code = $_POST['course_code'];
    $course_name = $_POST['course_name'];
    $department = $_POST['department'];
    $credits = $_POST['credits'];
    $faculty = $_POST['faculty_name'];
    $description = $_POST['description'];
    $max = $_POST['max_seats'];
    $available = $_POST['available_seats'];

    $update = $conn->prepare("
        UPDATE courses SET
        course_code=?,
        course_name=?,
        department=?,
        credits=?,
        faculty_name=?,
        description=?,
        max_seats=?,
        available_seats=?
        WHERE id=?
    ");

    $update->execute([
        $course_code,
        $course_name,
        $department,
        $credits,
        $faculty,
        $description,
        $max,
        $available,
        $id
    ]);

    header("Location: view_courses.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Course</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Course</h3>

</div>

<div class="card-body">

<form method="POST">

<label>Course Code</label>
<input type="text" name="course_code" class="form-control mb-3"
value="<?= $course['course_code']; ?>" required>

<label>Course Name</label>
<input type="text" name="course_name" class="form-control mb-3"
value="<?= $course['course_name']; ?>" required>

<label>Department</label>
<input type="text" name="department" class="form-control mb-3"
value="<?= $course['department']; ?>" required>

<label>Credits</label>
<input type="number" name="credits" class="form-control mb-3"
value="<?= $course['credits']; ?>" required>

<label>Faculty</label>
<input type="text" name="faculty_name" class="form-control mb-3"
value="<?= $course['faculty_name']; ?>" required>

<label>Description</label>
<textarea name="description" class="form-control mb-3"><?= $course['description']; ?></textarea>

<label>Maximum Seats</label>
<input type="number" name="max_seats" class="form-control mb-3"
value="<?= $course['max_seats']; ?>" required>

<label>Available Seats</label>
<input type="number" name="available_seats" class="form-control mb-3"
value="<?= $course['available_seats']; ?>" required>

<button class="btn btn-success" name="update">
Update Course
</button>

<a href="view_courses.php" class="btn btn-secondary">
Cancel
</a>

</form>

</div>

</div>

</div>

</body>
</html>