<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

include "../config/database.php";
$student_id = $_SESSION['student_id'];
$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT * FROM courses
        WHERE course_code LIKE ?
        OR course_name LIKE ?
        OR department LIKE ?
        ORDER BY course_code
    ");

    $stmt->execute([
        "%$search%",
        "%$search%",
        "%$search%"
    ]);

} else {

    $stmt = $conn->query("
        SELECT * FROM courses
        ORDER BY course_code
    ");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Available Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">
Course Registration Portal
</span>

<a href="dashboard.php" class="btn btn-light">
Dashboard
</a>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">
Available Courses
</h2>

<form method="GET" class="mb-4">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Course Code, Name or Department"
value="<?= htmlspecialchars($search) ?>">

</div>

<div class="col-md-2">

<button class="btn btn-success w-100">
Search
</button>

</div>

</div>

</form>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Code</th>
<th>Course Name</th>
<th>Department</th>
<th>Credits</th>
<th>Faculty</th>
<th>Seats</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php
while($course = $stmt->fetch(PDO::FETCH_ASSOC)){
?>

<tr>

<td><?= htmlspecialchars($course['course_code']) ?></td>

<td><?= htmlspecialchars($course['course_name']) ?></td>

<td><?= htmlspecialchars($course['department']) ?></td>

<td><?= htmlspecialchars($course['credits']) ?></td>

<td><?= htmlspecialchars($course['faculty_name']) ?></td>

<td><?= htmlspecialchars($course['available_seats']) ?></td>
<td>

<?php

$check = $conn->prepare("
    SELECT *
    FROM registrations
    WHERE student_id = ?
    AND course_id = ?
");

$check->execute([
    $student_id,
    $course['id']
]);

if ($check->rowCount() > 0) {

?>

<button class="btn btn-secondary btn-sm" disabled>
    Registered
</button>

<?php

} elseif ($course['available_seats'] <= 0) {

?>

<button class="btn btn-danger btn-sm" disabled>
    Full
</button>

<?php

} else {

?>

<a href="register_course.php?id=<?= $course['id'] ?>"
   class="btn btn-success btn-sm">
    Register
</a>

<?php

}

?>

</td>
</tr>

<?php
}
?>

</tbody>

</table>

</div>

</body>

</html>