<?php
session_start();

// Nếu đã đăng nhập thì chuyển thẳng sang home
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel = "stylesheet" href = "../css/styles_login.css">
</head>
<body>
    <div id="login-container">
        <h2>Đăng nhập</h2>
        <form action="process_signin.php" method="POST">
            <label>Tên đăng nhập: </label><input type="text" name="username" required><br><br>
            <label>Mật khẩu: </label><input type="password" name="password" required><br><br>
            <input type="submit" value="Đăng nhập">
        </form>
        <p><a href="register.php">Đăng ký tài khoản mới</a></p>
    </div>
</body>
</html>
