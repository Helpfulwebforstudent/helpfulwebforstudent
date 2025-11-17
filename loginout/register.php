<?php
session_start();

// Nếu đã đăng nhập thì chuyển thẳng home
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit;
}

$usersFile = 'users.json';

// Tạo file JSON nếu chưa có
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([]));
}

// Xử lý submit form
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $users = json_decode(file_get_contents($usersFile), true);

    if (isset($users[$username])) {
        $message = "Tên đăng nhập đã tồn tại!";
    } else {
        $users[$username] = ["password" => $password, "notes" => []];
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        $message = "Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng kí</title>
    <link rel = "stylesheet" href = "../css/styles_register.css">
</head>
<body>
    <div id="register-container">
        <form method="POST">
            <label>Tên đăng nhập: </label><input type="text" name="username" required><br><br>
            <label>Mật khẩu: </label><input type="password" name="password" required><br><br>
            <input type="submit" value="Đăng ký">
        </form>

        <p style="color:red;"><?php echo $message; ?></p>
        <p><a href="login.php">Quay lại đăng nhập</a></p>
    </div>
</body>
</html>
