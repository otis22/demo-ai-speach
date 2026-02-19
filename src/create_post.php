<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '') {
        $error = 'Введите заголовок';
    } else {
        $user_id = (int)$_SESSION['user_id'];
        $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content, user_id, created_at) VALUES (?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, 'ssi', $title, $content, $user_id);
        mysqli_stmt_execute($stmt);
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        redirect('post.php?id=' . $new_id);
    }
}
$page_title = 'Создать статью';
include 'header.php';
?>
<h1>Создать статью</h1>
<?php if ($error): ?>
<p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" action="create_post.php" class="form">
    <p>
        <label for="title">Заголовок</label><br>
        <input type="text" name="title" id="title" value="<?= e($_POST['title'] ?? '') ?>" required>
    </p>
    <p>
        <label for="content">Текст</label><br>
        <textarea name="content" id="content" rows="10" required><?= e($_POST['content'] ?? '') ?></textarea>
    </p>
    <button type="submit">Опубликовать</button>
</form>
<p><a href="index.php">Назад к списку</a></p>
<?php include 'footer.php'; ?>
