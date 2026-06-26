<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$sql = $conn->query("
SELECT
    registrations.id,
    students.name AS student_name,
    students.email,
    courses.course_code,
    courses.course_name,
    registrations.registration_date
FROM registrations
INNER JOIN students
ON registrations.student_id = students.id
INNER JOIN courses
ON registrations.course_id = courses.id
ORDER BY registrations.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Course Registrations</title>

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

<div class="card-header bg-success text-white">

<h3>Course Registrations</h3>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Student Name</th>
<th>Email</th>
<th>Course Code</th>
<th>Course Name</th>
<th>Registration Date</th>

</tr>

</thead>

<tbody>

<?php while($row = $sql->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['student_name']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['course_code']); ?></td>

<td><?= htmlspecialchars($row['course_name']); ?></td>

<td><?= htmlspecialchars($row['registration_date']); ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>