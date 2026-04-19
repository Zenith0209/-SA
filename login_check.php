<?php
include 'db.php';

$user = trim($_POST['username']);
$pass = trim($_POST['password']);

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $_SESSION['user'] = $user;
    header("Location: index.php"); // 🔥 這行會跳頁
    exit;
} else {
    echo "登入失敗";
}
?>