<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('index.php');
}
$stmt = mysqli_prepare($conn, "SELECT p.title, p.content, p.created_at, u.username FROM posts p LEFT JOIN users u ON p.user_id = u.id WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if (!$row) {
    redirect('index.php');
}
$page_title = e($row['title']);
include 'header.php';
?>
<article class="post">
    <h1><?= e($row['title']) ?></h1>
    <p class="meta"><?= e($row['created_at']) ?> — <?= e($row['username'] ?? '') ?></p>
    <div class="content"><?= nl2br(e($row['content'])) ?></div>
</article>
<p><a href="index.php">Назад к списку</a></p>
<?php include 'footer.php'; ?>
