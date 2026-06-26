<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$students = $conn->query("
SELECT *
FROM students
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Manage Students</title>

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

<h3>Registered Students</h3>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Department</th>
<th>Year</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($student = $students->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= $student['id']; ?></td>

<td><?= htmlspecialchars($student['name']); ?></td>

<td><?= htmlspecialchars($student['email']); ?></td>

<td><?= htmlspecialchars($student['department']); ?></td>

<td><?= htmlspecialchars($student['year']); ?></td>

<td>

<a href="delete_student.php?id=<?= $student['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this student?')">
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