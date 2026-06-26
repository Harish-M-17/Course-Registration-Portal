<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/database.php";

$student = $_SESSION['student_id'];

$sql = $conn->prepare("
SELECT
courses.course_code,
courses.course_name,
courses.department,
courses.credits
FROM registrations
JOIN courses
ON registrations.course_id=courses.id
WHERE registrations.student_id=?
");

$sql->execute([$student]);
?>

<!DOCTYPE html>

<html>

<head>

<title>My Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>My Registered Courses</h2>

<table class="table table-bordered">

<tr>

<th>Course Code</th>
<th>Course Name</th>
<th>Department</th>
<th>Credits</th>
<th>Action</th>
</tr>

<?php while($row=$sql->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= htmlspecialchars($row['course_code']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= htmlspecialchars($row['department']) ?></td>

<!--<td><?= htmlspecialchars($row['credits']) ?></td>-->
<td><?= htmlspecialchars($row['credits']) ?></td>

<td>
    <a href="drop_course.php?code=<?= urlencode($row['course_code']) ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure you want to drop this course?');">
        Drop
    </a>
</td>
</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-primary">
Back
</a>

</div>

</body>

</html>