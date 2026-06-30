<?php
require 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($name == "" || $mobile == "" || $username == "" || $password == "") {
        $error = "All fields are required.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "Username already exists.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $stmt = $conn->prepare("INSERT INTO users(name,mobile,username,password,role) VALUES(?,?,?,?,?)");
            $stmt->bind_param("sssss", $name, $mobile, $username, $hash, $role);

            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Registration Failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>RentLet Blog - Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-success text-white text-center">

<h3>RentLet Blog</h3>

</div>

<div class="card-body">

<h4 class="text-center mb-3">Register</h4>

<?php
if($error!=""){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-success w-100">
Create Account
</button>

</form>

<hr>

<p class="text-center">

Already have an account?

<a href="login.php">Login</a>

</p>

</div>

</div>

</div>

</div>

</div>

</body>

</html>