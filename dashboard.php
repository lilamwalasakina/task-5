<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch all posts for this user
if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor') {
    $stmt = $pdo->prepare("SELECT * FROM posts ORDER BY created_at DESC");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
}
$posts = $stmt->fetchAll();

// Get messages from session
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';

// Clear messages after retrieving
unset($_SESSION['success']);
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MyBlog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo h1 {
            color: #667eea;
            font-size: 24px;
        }
        
        .logo h1 i {
            margin-right: 10px;
        }
        
        .nav a {
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 5px;
            margin-left: 10px;
            transition: 0.3s;
            display: inline-block;
        }
        
        .nav a:first-child {
            background: #667eea;
            color: white;
        }
        
        .nav a:last-child {
            background: #f43f5e;
            color: white;
        }
        
        .nav a:hover {
            opacity: 0.8;
            transform: scale(1.05);
        }
        
        /* Welcome Text */
        .welcome-text {
            text-align: center;
            margin: 40px 0;
            color: white;
        }
        
        .welcome-text h1 {
            font-size: 40px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .welcome-text p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .welcome-text i {
            margin-right: 10px;
        }
        
        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert i {
            font-size: 20px;
        }
        
        .alert-success {
            background: #10b981;
        }
        
        .alert-error {
            background: #f43f5e;
        }
        
        /* Post Grid */
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .post-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        
        .post-card .image {
            height: 150px;
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        
        .post-card .content {
            padding: 20px;
        }
        
        .post-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }
        
        .post-card .meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .post-card .meta i {
            color: #667eea;
            margin-right: 5px;
        }
        
        .post-card p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-right: 8px;
            transition: 0.3s;
            font-size: 13px;
        }
        
        .btn-edit {
            background: #667eea;
            color: white;
        }
        
        .btn-delete {
            background: #f43f5e;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.8;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            background: white;
            padding: 60px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .empty-state i {
            font-size: 50px;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .empty-state h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }
        
        .empty-state a {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .empty-state a i {
            font-size: 14px;
            color: white;
            margin-right: 8px;
        }
        
        /* Action Bar */
        .action-bar {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .posts-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-text h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <h1><i class="fas fa-blog"></i> MyBlog</h1>
            </div>
            <div class="nav">
                <a href="create_post.php"><i class="fas fa-plus"></i> New Post</a>
                <a href="index.php"><i class="fas fa-home"></i> View Blog</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="welcome-text">
            <h1>
              <i class="fas fa-hand-peace"></i> 
              Welcome, <?php echo htmlspecialchars($username); ?> 
             (<?php echo htmlspecialchars($_SESSION['role']); ?>)!
            </h1>
            <p><i class="fas fa-pencil-alt"></i> Manage your blog posts</p>
        </div>
        
        <!-- Success Message -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <!-- Error Message -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Posts Section -->
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-pen-fancy"></i>
                <h2>No Posts Yet</h2>
                <p>Start writing your first blog post today!</p>
                <a href="create_post.php"><i class="fas fa-plus"></i> Create Your First Post</a>
            </div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                    <div class="post-card">
                        <div class="image"></div>
                        <div class="content">
                            <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                            <div class="meta">
                                <i class="fas fa-calendar"></i> 
                                <?php echo date('M d, Y - h:i A', strtotime($post['created_at'])); ?>
                            </div>
                            <p><?php echo substr(htmlspecialchars($post['content']), 0, 100); ?>...</p>
                            <?php if ($post['user_id'] == $_SESSION['user_id'] || $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor'): ?>
                            <div class="action-bar">
                                <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete_post.php?id=<?php echo $post['id']; ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this post?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>