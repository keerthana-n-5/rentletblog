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

$err = "";
$ok = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == "" || $content == "") {

        $err = "Title & Content required";

    } else {

        $up = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $up->bind_param("ssi", $title, $content, $id);

        $up->execute();

        $ok = "Post updated.";

        $post['title'] = $title;
        $post['content'] = $content;
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="card mb-4">

            <div class="card-body">

                <h3 class="mb-3">Edit Post</h3>

                <?php if ($err): ?>
                    <div class="alert alert-danger"><?php echo $err; ?></div>
                <?php endif; ?>

                <?php if ($ok): ?>
                    <div class="alert alert-success"><?php echo $ok; ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Title</label>

                        <input
                            name="title"
                            class="form-control"
                            value="<?php echo htmlspecialchars($post['title']); ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Content</label>

                        <textarea
                            name="content"
                            rows="6"
                            class="form-control"
                            required><?php echo htmlspecialchars($post['content']); ?></textarea>

                    </div>

                    <button class="btn btn-primary btn-rounded">
                        Save
                    </button>

                    <a href="index.php" class="btn btn-outline-secondary btn-rounded">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>S