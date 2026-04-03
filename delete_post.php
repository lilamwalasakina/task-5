<?php
// Start session
session_start();

// Include database connection
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if post ID is provided in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "No post ID provided!";
    header('Location: dashboard.php');
    exit();
}

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Delete the post (only if it belongs to this user)
if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor') {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
} else {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
}

// Check result
if ($stmt->rowCount() > 0) {
    $_SESSION['success'] = "Post deleted successfully!";
} else {
    $_SESSION['error'] = "Post not found or you don't have permission!";
}

// Redirect back to dashboard
header('Location: dashboard.php');
exit();
?>