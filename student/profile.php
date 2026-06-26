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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.profile-card{
    max-width:600px;
    margin:auto;
    margin-top:60px;
    border-radius:15px;
}

.profile-icon{
    font-size:80px;
}
</style>

</head>

<body>

<div class="container">

<div class="card shadow profile-card">

<div class="card-body text-center">

<div class="profile-icon">
👤
</div>

<h2 class="mt-3">Student Profile</h2>

<hr>

<h4><?php echo htmlspecialchars($name); ?></h4>

<p><strong>Student ID :</strong>
<?php echo $_SESSION['student_id']; ?>
</p>

<a href="dashboard.php" class="btn btn-primary mt-3">
Back to Dashboard
</a>

</div>

</div>

</div>

</body>
</html>