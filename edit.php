<?php
require 'auth.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found.");
}

if ($_SESSION['role'] != "admin" && $_SESSION['user_id'] != $post['user_id']) {
    die("Access Denied!");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == "" || $content == "") {

        $error = "All fields are required.";

    } else {

        $up = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $up->bind_param("ssi", $title, $content, $id);

        if ($up->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Unable to update post.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-warning">

<h3>Edit Post</h3>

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
value="<?php echo htmlspecialchars($post['title']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Content</label>

<textarea
name="content"
rows="8"
class="form-control"
required><?php echo htmlspecialchars($post['content']); ?></textarea>

</div>

<button
type="submit"
class="btn btn-warning">

Update Post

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