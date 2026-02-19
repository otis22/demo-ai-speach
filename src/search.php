<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$page_title = 'Поиск';
$search = trim($_GET['search'] ?? '');
$posts = [];
if ($search !== '') {
    $pattern = '%' . $search . '%';
    $stmt = mysqli_prepare($conn, "SELECT p.id, p.title, p.created_at, u.username FROM posts p LEFT JOIN users u ON p.user_id = u.id WHERE p.title LIKE ? ORDER BY p.created_at DESC");
    mysqli_stmt_bind_param($stmt, 's', $pattern);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
    }
    mysqli_stmt_close($stmt);
}
include 'header.php';
?>
<h1>Поиск</h1>
<form method="get" action="search.php" class="form form-inline">
    <label for="search">Поиск по заголовку</label>
    <input type="text" name="search" id="search" value="<?= e($search) ?>" placeholder="Введите запрос">
    <button type="submit">Искать</button>
</form>
<?php if ($search !== ''): ?>
<?php if (empty($posts)): ?>
<p>Ничего не найдено.</p>
<?php else: ?>
<ul class="post-list">
<?php foreach ($posts as $row): ?>
    <li>
        <a href="post.php?id=<?= (int)$row['id'] ?>"><?= e($row['title']) ?></a>
        <span class="meta"><?= e($row['created_at']) ?> — <?= e($row['username'] ?? '') ?></span>
    </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php endif; ?>
<?php include 'footer.php'; ?>
