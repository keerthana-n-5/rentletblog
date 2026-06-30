<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blog";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] == "admin";
}

function is_editor()
{
    return isset($_SESSION['role']) &&
           ($_SESSION['role'] == "admin" || $_SESSION['role'] == "editor");
}
?>