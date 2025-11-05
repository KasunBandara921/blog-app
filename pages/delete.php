<?php
session_start();
require_once __DIR__ . '/../includes/database.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get post ID from URL
$post_id = $_GET['id'] ?? null;
if (!$post_id) {
    echo "Invalid post ID.";
    exit;
}

// Fetch the post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Check ownership
if (!$post || $post['user_id'] != $_SESSION['user_id']) {
    echo "You do not have permission to delete this post.";
    exit;
}

// Delete the post
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$post_id]);

header("Location: ../index.php");
exit;