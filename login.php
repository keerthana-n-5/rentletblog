<?php
require 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>RentLet Blog - Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="icon" type="image/png" href="fevicon.png">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="login.php">

<img src="fevicon-t.png" width="35" height="35" class="me-2">

<strong>RentLet Blog</strong>

</a>

<div class="ms-auto">

<a href="login.php" class="btn btn-primary btn-sm">

Login

</a>

</div>

</div>

</nav>

<!-- Login Form -->

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<h3 class="text-center mb-4">

🔐 Login

</h3>

<?php
if($error!=""){
?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Username or Mobile

</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Enter Username"
required>

</div>

<div class="mb-3">

<label class="form-label">

Password

</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

</div>

<div class="d-grid">

<button class="btn btn-primary">

Login

</button>

</div>

</form>

<div class="text-center mt-3">

<a href="register.php">

Register

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<footer class="text-center mt-5 mb-3 text-muted">

© 2026 RentLet Blog | All Rights Reserved

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>