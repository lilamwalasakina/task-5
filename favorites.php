<?php
session_start();
require_once 'config/database.php';

$stmt = $pdo->query("
SELECT posts.*, users.username
FROM posts
JOIN users ON posts.user_id = users.id
WHERE favorite = 1
ORDER BY created_at DESC
");

$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Favorites</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="container">

<div class="header">
<h1><i class="fas fa-star"></i> Favorite Posts</h1>
<a href="index.php" class="btn btn-view">Back</a>
</div>

<?php if (empty($posts)): ?>

<div class="empty-state">
<h2>No Favorite Posts</h2>
</div>

<?php else: ?>

<div class="posts-grid">

<?php foreach ($posts as $post): ?>

<div class="post-card">

<div class="image"></div>

<div class="content">

<h3><?php echo htmlspecialchars($post['title']); ?></h3>

<div class="meta">
<i class="fas fa-user"></i>
<?php echo htmlspecialchars($post['username']); ?>

<i class="fas fa-calendar" style="margin-left:10px;"></i>
<?php echo date('M d, Y - h:i A', strtotime($post['created_at'])); ?>
</div>

<p>
<?php echo substr(htmlspecialchars($post['content']),0,120); ?>...
</p>

<a href="view_post.php?id=<?php echo $post['id']; ?>" class="btn btn-view">
Read More
</a>

</div>
</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>