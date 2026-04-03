<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/database.php';

$search = isset($_GET['search']) ? $_GET['search'] : "";

/* PAGINATION SETTINGS */
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* COUNT TOTAL POSTS */

if ($search != "") {

$countStmt = $pdo->prepare("
SELECT COUNT(*) 
FROM posts
WHERE title LIKE ? OR content LIKE ?
");

$countStmt->execute(["%$search%","%$search%"]);

} else {

$countStmt = $pdo->query("SELECT COUNT(*) FROM posts");

}

$totalPosts = $countStmt->fetchColumn();
$totalPages = ceil($totalPosts / $limit);


/* FETCH POSTS */

if ($search != "") {

$stmt = $pdo->prepare("
SELECT posts.*, users.username
FROM posts
JOIN users ON posts.user_id = users.id
WHERE posts.title LIKE ? OR posts.content LIKE ?
ORDER BY created_at DESC
LIMIT $limit OFFSET $offset
");

$stmt->execute(["%$search%","%$search%"]);

} else {

$stmt = $pdo->prepare("
SELECT posts.*, users.username
FROM posts
JOIN users ON posts.user_id = users.id
ORDER BY created_at DESC
LIMIT $limit OFFSET $offset
");

$stmt->execute();

}

$posts = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MyBlog - Home</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="container">

<!-- HEADER -->

<div class="header">

<div class="logo">
<h1><i class="fas fa-blog"></i> MyBlog</h1>
</div>

<div class="nav">
    

<?php if (isset($_SESSION['user_id'])): ?>

<a href="dashboard.php">
<i class="fas fa-tachometer-alt"></i> Dashboard
</a>
<a href="favorites.php">
  <i class="fas fa-star"></i> Favorites
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

<?php else: ?>

<a href="login.php">
<i class="fas fa-sign-in-alt"></i> Login
</a>

<a href="register.php">
<i class="fas fa-user-plus"></i> Register
</a>

<?php endif; ?>

</div>

</div>


<!-- WELCOME -->

<div class="welcome-text">

<h1><i class="fas fa-globe"></i> Welcome to MyBlog</h1>

<p>Share your thoughts with the world</p>

</div>


<!-- SEARCH -->

<div style="text-align:center;margin-bottom:30px;">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search blog posts..."
value="<?php echo htmlspecialchars($search); ?>"
style="padding:10px;width:250px;border-radius:5px;border:none;"
>

<button
type="submit"
style="padding:10px 20px;background:#667eea;color:white;border:none;border-radius:5px;"
>

<i class="fas fa-search"></i> Search

</button>

</form>

</div>


<!-- POSTS -->

<?php if (empty($posts)): ?>

<div class="empty-state">

<i class="fas fa-newspaper"></i>

<h2>No Posts Found</h2>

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

<i class="fas fa-book-open"></i> Read More

</a>
<div style="margin-top:10px;">
  <a href="like.php?id=<?php echo $post['id']; ?>" style="text-decoration:none;color:red;font-weight:bold;">
    ❤️ Like
  </a>
  <span style="margin-left:8px;">
    <?php echo $post['likes']; ?>
  </span>
</div>
<div style="margin-top:5px;">
  <a href="favorite.php?id=<?php echo $post['id']; ?>" style="text-decoration:none;color:gold;font-weight:bold;">
    ⭐ Favorite
  </a>
</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php endif; ?>


<!-- PAGINATION -->

<div style="text-align:center;margin-top:40px;">

<?php if ($totalPages > 1): ?>

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

<a
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"
style="padding:10px 16px;margin:5px;background:#667eea;color:white;border-radius:6px;text-decoration:none;"
>

<?php echo $i; ?>

</a>

<?php endfor; ?>

<?php endif; ?>

</div>


</div>


</body>

</html>