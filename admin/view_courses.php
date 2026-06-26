<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$courses = $conn->query("SELECT * FROM courses ORDER BY course_code");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>View Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">
Admin Panel
</span>

<a href="dashboard.php" class="btn btn-light">
Dashboard
</a>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3>All Courses</h3>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Code</th>
<th>Course Name</th>
<th>Department</th>
<th>Credits</th>
<th>Faculty</th>
<th>Seats</th>
<th>Available</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php $count = 1; ?>

<?php while($row = $courses->fetch(PDO::FETCH_ASSOC)){ ?>
<tr>

<td><?= $count++; ?></td>
<td><?= $row['course_code']; ?></td>

<td><?= $row['course_name']; ?></td>

<td><?= $row['department']; ?></td>

<td><?= $row['credits']; ?></td>

<td><?= $row['faculty_name']; ?></td>

<td><?= $row['max_seats']; ?></td>

<td><?= $row['available_seats']; ?></td>

<td>

<a href="edit_course.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_course.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this course?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>