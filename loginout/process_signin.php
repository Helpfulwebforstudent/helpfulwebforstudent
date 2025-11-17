<?php
session_start();

// Tạo file JSON với 2 tài khoản mẫu nếu chưa có
$usersFile = 'users.json';
// Lấy dữ liệu từ form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Đọc dữ liệu JSON
$users = json_decode(file_get_contents($usersFile), true);

// Kiểm tra tài khoản
if (isset($users[$username]) && $users[$username]['password'] === $password) {
    $_SESSION['username'] = $username;       // Lưu session
    header("Location: home.php");            // Chuyển sang home
    exit;
} else {
    echo "Đăng nhập thất bại! <a href='login.php'>Quay lại</a>";
}
?>
