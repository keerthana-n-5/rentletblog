<?php
require 'auth.php';

$search = trim($_GET['search'] ?? '');

$page = max(1, intval($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1) * $limit;

if ($search != "") {

    $stmt = $conn->prepare("
        SELECT SQL_CALC_FOUND_ROWS
        posts.*,
        users.name
        FROM posts
        INNER JOIN users
        ON posts.user_id = users.id
        WHERE title LIKE ? OR content LIKE ?
        ORDER BY created_at DESC
        LIMIT ?, ?
    ");

    $like = "%".$search."%";

    $stmt->bind_param("ssii",$like,$like,$offset,$limit);

}
else{

    $stmt = $conn->prepare("
        SELECT SQL_CALC_FOUND_ROWS
        posts.*,
        users.name
        FROM posts
        INNER JOIN users
        ON posts.user_id = users.id
        ORDER BY created_at DESC
        LIMIT ?, ?
    ");

    $stmt->bind_param("ii",$offset,$limit);
}

$stmt->execute();

$result = $stmt->get_result();

$posts = $result->fetch_all(MYSQLI_ASSOC);

$total = $conn->query("SELECT FOUND_ROWS() total")->fetch_assoc()['total'];

$totalPages = ceil($total/$limit);
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="utf-8">

<title>RentLet Blog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center">

<h2>All Blog Posts</h2>

<a href="create.php" class="btn btn-success">
Create Post
</a>

</div>

<br>

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<br>

<?php if(empty($posts)){ ?>

<div class="alert alert-warning">

No posts found.

</div>

<?php } else { ?>

<?php foreach($posts as $post){ ?>

<div class="card mb-3">

<div class="card-body">

<h4>

<?php echo htmlspecialchars($post['title']); ?>

</h4>

<p>

<?php echo nl2br(htmlspecialchars($post['content'])); ?>

</p>

<p class="text-muted">

By

<strong>

<?php echo htmlspecialchars($post['name']); ?>

</strong>

|

<?php echo $post['created_at']; ?>

</p>
<div class="mt-3">

<?php
if(
$_SESSION['role']=="admin"
||
$_SESSION['user_id']==$post['user_id']
){
?>

<a
href="edit.php?id=<?php echo $post['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<form
action="delete.php"
method="POST"
style="display:inline;">

<input
type="hidden"
name="id"
value="<?php echo $post['id']; ?>">

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this post?');">

Delete

</button>

</form>

<?php
}
?>

</div>

</div>

</div>

<?php } ?>

<nav>

<ul class="pagination justify-content-center">

<?php
for($i=1;$i<=$totalPages;$i++){
?>

<li class="page-item <?php if($i==$page) echo 'active'; ?>">

<a
class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

</li>

<?php
}
?>

</ul>

</nav>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>