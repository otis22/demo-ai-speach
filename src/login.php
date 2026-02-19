<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

if (is_logged_in()) {
    redirect('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        redirect('index.php');
    }
    $error = 'Неверный логин или пароль';
}
$page_title = 'Вход';
include 'header.php';
?>
<h1>Вход</h1>
<?php if ($error): ?>
<p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" action="login.php" class="form">
    <p>
        <label for="username">Логин</label><br>
        <input type="text" name="username" id="username" value="<?= e($_POST['username'] ?? '') ?>">
    </p>
    <p>
        <label for="password">Пароль</label><br>
        <input type="password" name="password" id="password">
    </p>
    <button type="submit">Войти</button>
</form>
<p><a href="register.php">Нет аккаунта? Зарегистрироваться</a></p>
<?php include 'footer.php'; ?>
