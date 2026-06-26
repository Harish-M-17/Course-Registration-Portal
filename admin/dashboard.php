<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['admin_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold">
Course Registration Portal - Admin
</a>

<a href="../logout.php" class="btn btn-light">
Logout
</a>

</div>

</nav>

<div class="container mt-5">

<div class="alert alert-success">

<h3>
Welcome Admin,
<?= htmlspecialchars($name) ?>
</h3>

</div>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h1>📚</h1>

<h5>Add Course</h5>

<a href="add_course.php" class="btn btn-primary">
Open
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h1>📖</h1>

<h5>View Courses</h5>

<a href="view_courses.php" class="btn btn-success">
Open
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h1>👨‍🎓</h1>

<h5>View Students</h5>

<h5>Manage Students</h5>

<a href="manage_students.php" class="btn btn-info">
Open
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h1>📝</h1>

<h5>Registrations</h5>

<a href="registrations.php" class="btn btn-warning">
Open
</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h1>🚪</h1>

<h5>Logout</h5>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>

</div>
</div>

</div>

</div>

</div>

</body>
</html>