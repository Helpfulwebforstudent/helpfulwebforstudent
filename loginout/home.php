<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");
$user = $_SESSION['username'];
$users = json_decode(file_get_contents('users.json'), true);
$notes = $users[$user]['notes'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chuẩn bị</title>
    <link rel="stylesheet" href="../css/styles_home.css">
</head>
<body>
    <div id="container">
        <h2>Chào <?php echo $user; ?>!</h2>
        <h3>Ghi chú của bạn:</h3>
        <ul>
        <?php foreach($notes as $n) echo "<li>$n</li>"; ?>
        </ul>
        <div id="button">
            <button class="fancy-button"><a href="logout.php">Đăng xuất</a></button>
            <button class="fancy-button"><a href = "/index.html">Trở về trang chủ</a></button>
        </div>
    </div>
</body>
</html>

