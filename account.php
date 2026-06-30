<?php
require 'auth.php';

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);

    $stmt = $conn->prepare("UPDATE users SET name=?, mobile=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $mobile, $userId);
    $stmt->execute();

    $success = "Account updated successfully.";
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>My Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-success text-white">

<h3>My Account</h3>

</div>

<div class="card-body">

<?php
if(isset($success)){
echo "<div class='alert alert-success'>$success</div>";
}
?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($user['name']); ?>"
required>

</div>

<div class="mb-3">

<label>Mobile</label>

<input
type="text"
name="mobile"
class="form-control"
value="<?php echo htmlspecialchars($user['mobile']); ?>"
required>

</div>

<div class="mb-3">

<label>Username</label>

<input
type="text"
class="form-control"
value="<?php echo htmlspecialchars($user['username']); ?>"
readonly>

</div>

<div class="mb-3">

<label>Role</label>

<input
type="text"
class="form-control"
value="<?php echo ucfirst($user['role']); ?>"
readonly>

</div>

<button class="btn btn-success">
Update Account
</button>

</form>

</div>

</div>

</div>

</body>

</html>