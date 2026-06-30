<?php
require 'auth.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == "" || $content == "") {

        $error = "All fields are required.";

    } else {

        $stmt = $conn->prepare("INSERT INTO posts(user_id,title,content) VALUES(?,?,?)");

        $stmt->bind_param("iss", $_SESSION['user_id'], $title, $content);

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $error = "Unable to create post.";

        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Create Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-success text-white">

<h3>Create New Post</h3>

</div>

<div class="card-body">

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Content</label>

<textarea
name="content"
rows="8"
class="form-control"
required></textarea>

</div>

<button
type="submit"
class="btn btn-success">

Save Post

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>