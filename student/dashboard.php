<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    transition:.3s;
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

Course Registration Portal

</a>

<a href="../logout.php" class="btn btn-light">

Logout

</a>

</div>

</nav>

<div class="container mt-5">

<div class="alert alert-success">

<h2>

Welcome,
<?php echo htmlspecialchars($name); ?>

</h2>

</div>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>📚</h3>

<h5>View Courses</h5>

<a href="courses.php"
class="btn btn-primary">

Open

</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>🔍</h3>

<h5>Search Courses</h5>

<a href="courses.php"
class="btn btn-success">

Search

</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>➕</h3>

<h5>Register Course</h5>

<a href="courses.php"
class="btn btn-warning">

Register

</a>
</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>📋</h3>

<h5>My Courses</h5>

<a href="my_courses.php"
class="btn btn-info">

Open

</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>❌</h3>

<h5>Drop Course</h5>

<a href="my_courses.php"
class="btn btn-danger">

Drop

</a>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>👤</h3>

<h5>Profile</h5>

<a href="profile.php"
class="btn btn-secondary">

Profile

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>