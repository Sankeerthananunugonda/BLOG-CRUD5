<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Invalid post ID.");
}

$post_id = (int)$_GET['id'];

/* first check post exists */
$check = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$check->bind_param("i", $post_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows != 1) {
    die("Post not found.");
}

/* delete post */
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    die("Failed to delete post.");
}
?>