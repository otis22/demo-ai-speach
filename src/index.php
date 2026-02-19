<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$page_title = 'Главная';
$results = mysqli_query($conn, "SELECT p.id, p.title, p.created_at, u.username FROM posts p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");

include 'header.php';
?>
<h1>Статьи</h1>
<?php if (is_logged_in()): ?>
<p><a href="create_post.php" class="btn">Создать статью</a></p>
<?php endif; ?>
<ul class="post-list">
<?php while ($row = mysqli_fetch_assoc($results)): ?>
    <li>
        <a href="post.php?id=<?= (int)$row['id'] ?>"><?= e($row['title']) ?></a>
        <span class="meta"><?= e($row['created_at']) ?> — <?= e($row['username'] ?? '') ?></span>
    </li>
<?php endwhile; ?>
</ul>
<?php include 'footer.php'; ?>
