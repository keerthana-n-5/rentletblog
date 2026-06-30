<?php
require 'auth.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("SELECT user_id FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found.");
}

if ($_SESSION['role'] != "admin" && $_SESSION['user_id'] != $post['user_id']) {
    die("Access Denied!");
}

$del = $conn->prepare("DELETE FROM posts WHERE id=?");
$del->bind_param("i", $id);

if ($del->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Unable to delete post.";
}
?>