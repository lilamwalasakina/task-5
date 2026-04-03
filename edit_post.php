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
if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit();
}
// Check if post ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "No post ID provided!";
    header('Location: dashboard.php');
    exit();
}

$post_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch the post from database (only if it belongs to this user)
if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor') {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
}
$post = $stmt->fetch();

// If post doesn't exist or doesn't belong to user
if (!$post) {
    $_SESSION['error'] = "Post not found or you don't have permission to edit it!";
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content)) {
    $error = "Both title and content are required!";
    } elseif (strlen($title) < 3) {
    $error = "Title must be at least 3 characters!";
    } elseif (strlen($content) < 10) {
    $error = "Content must be at least 10 characters!";
    } else {
        // Update post in database
        $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$title, $content, $post_id, $user_id])) {
            $_SESSION['success'] = "Post updated successfully!";
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Failed to update post! Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - MyBlog</title>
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
            max-width: 800px;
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
            transition: 0.3s;
            display: inline-block;
            background: #667eea;
            color: white;
        }
        
        .nav a:hover {
            opacity: 0.8;
            transform: scale(1.05);
        }
        
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            margin-top: 20px;
        }
        
        .form-container h2 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
            font-size: 32px;
        }
        
        .form-container h2 i {
            margin-right: 10px;
        }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f43f5e;
        }
        
        .alert i {
            font-size: 20px;
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 16px;
        }
        
        .form-group label i {
            color: #667eea;
            margin-right: 8px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group textarea {
            min-height: 250px;
            resize: vertical;
        }
        
        /* Current Post Info */
        .post-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
        
        .post-info p {
            color: #555;
            font-size: 14px;
        }
        
        .post-info i {
            color: #667eea;
            margin-right: 8px;
        }
        
        /* Buttons */
        .btn-update {
            width: 100%;
            padding: 16px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-update:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        }
        
        .btn-update i {
            font-size: 18px;
        }
        
        /* Cancel Link */
        .cancel-link {
            text-align: center;
            margin-top: 25px;
        }
        
        .cancel-link a {
            color: #666;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }
        
        .cancel-link a:hover {
            color: #667eea;
        }
        
        .cancel-link i {
            margin-right: 5px;
        }
        
        /* Button Group */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        
        .btn-delete {
            padding: 16px;
            background: #f43f5e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
        }
        
        .btn-delete:hover {
            background: #e11d48;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(244, 63, 94, 0.4);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-container h2 {
                font-size: 28px;
            }
            
            .button-group {
                flex-direction: column;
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
                <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </div>
        
        <!-- Edit Post Form -->
        <div class="form-container">
            <h2><i class="fas fa-edit"></i> Edit Post</h2>
            
            <!-- Post Info -->
            <div class="post-info">
                <p><i class="fas fa-info-circle"></i> You are editing a post created on: <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="edit_post.php?id=<?php echo $post_id; ?>">
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Post Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-paragraph"></i> Post Content</label>
                    <textarea name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Update Post
                    </button>
                    
                    <form method="POST" action="delete_post.php" onsubmit="return confirm('Are you sure you want to delete this post?')">
                      <input type="hidden" name="id" value="<?php echo $post_id; ?>">
                      <button type="submit" class="btn-delete">
                         <i class="fas fa-trash"></i> Delete
                      </button>
                    </form>
                    
                </div>
            </form>
            
            <div class="cancel-link">
                <a href="dashboard.php"><i class="fas fa-times-circle"></i> Cancel and go back to dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>