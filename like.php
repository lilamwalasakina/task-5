<?php
require_once 'config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("UPDATE posts SET likes = likes + 1 WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit();
?>