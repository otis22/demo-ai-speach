<?php
$db_host = getenv('MYSQL_HOST') ?: 'mysql';
$db_user = getenv('MYSQL_USER') ?: 'blog';
$db_pass = getenv('MYSQL_PASSWORD') ?: 'blog';
$db_name = getenv('MYSQL_DATABASE') ?: 'blog';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
