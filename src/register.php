<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '') {
        $error = 'Введите логин';
    } elseif ($password === '') {
        $error = 'Введите пароль';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_fetch_assoc($result)) {
            $error = 'Пользователь с таким логином уже существует';
        } else {
            mysqli_stmt_close($stmt);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, created_at) VALUES (?, ?, NOW())");
            mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            redirect('login.php');
        }
    }
}
$page_title = 'Регистрация';
include 'header.php';
?>
<h1>Регистрация</h1>
<?php if ($error): ?>
<p class="error"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" action="register.php" class="form">
    <p>
        <label for="username">Логин</label><br>
        <input type="text" name="username" id="username" value="<?= e($_POST['username'] ?? '') ?>" required>
    </p>
    <p>
        <label for="password">Пароль</label><br>
        <input type="password" name="password" id="password" required>
    </p>
    <button type="submit">Зарегистрироваться</button>
</form>
<p><a href="login.php">Уже есть аккаунт? Войти</a></p>
<?php include 'footer.php'; ?>
