<?php
include 'config/database.php';

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if($password != $confirm_password){

        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";

    }else{

        // Check Email

        $check = $conn->prepare("SELECT id FROM students WHERE email=?");
        $check->execute([$email]);

        if($check->rowCount()>0){

            $message = "<div class='alert alert-warning'>
                            Email already exists.
                        </div>";

        }else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            $sql = $conn->prepare("
            INSERT INTO students
            (name,email,department,password)
            VALUES(?,?,?,?)
            ");

            if($sql->execute([$name,$email,$department,$hash])){

                $message = "<div class='alert alert-success'>
                                Registration Successful.
                            </div>";

            }else{

                $message = "<div class='alert alert-danger'>
                                Registration Failed.
                            </div>";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3 class="text-center">

Student Registration

</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>

Full Name

</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Email

</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Department

</label>

<select
name="department"
class="form-select"
required>

<option value="">Select</option>

<option>CSE</option>

<option>ISE</option>

<option>ECE</option>

<option>EEE</option>

<option>ME</option>

<option>CIVIL</option>

</select>

</div>

<div class="mb-3">

<label>

Password

</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Confirm Password

</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Register

</button>

</form>

<hr>

<div class="text-center">

Already Registered?

<a href="login.php">

Login

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>