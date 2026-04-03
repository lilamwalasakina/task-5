<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$post_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT posts.*, users.username 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE posts.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - MyBlog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <h1><i class="fas fa-blog"></i> MyBlog</h1>
            </div>
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-container" style="max-width: 800px;">
            <h2><?php echo htmlspecialchars($post['title']); ?></h2>
            
            <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0;">
                <p style="color: #667eea;">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($post['username']); ?> | 
                    <i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                </p>
            </div>
            
            <div style="line-height: 1.8; color: #444; font-size: 16px;">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
            
            <div style="margin-top: 40px; text-align: center;">
                <a href="index.php" class="btn btn-view" style="padding: 12px 40px;">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>