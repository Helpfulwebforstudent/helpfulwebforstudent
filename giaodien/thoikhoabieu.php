<?php
session_start();

// Bắt buộc đăng nhập
if (!isset($_SESSION['username'])) {
    header("Location: ../loginout/login.php");
    exit;
}

$username = $_SESSION['username'];

// File JSON chung
$file = 'tkb_data.json';

// Đọc dữ liệu JSON
$data = [];
if (file_exists($file)) {
    $json = file_get_contents($file);
    $data = json_decode($json, true) ?: [];
}

// Danh sách thứ và tiết
$days = [
    "t2" => "Thứ 2",
    "t3" => "Thứ 3",
    "t4" => "Thứ 4",
    "t5" => "Thứ 5",
    "t6" => "Thứ 6",
    "t7" => "Thứ 7"
];

$periods = range(1, 6);

// Khi bấm nút lưu
if (isset($_POST['save_tkb'])) {

    foreach ($days as $dayKey => $dayName) {
        foreach ($periods as $p) {

            $input_name = "{$dayKey}_{$p}";
            $subject = trim($_POST[$input_name] ?? '');

            // tạo ô trống nếu user chưa có
            if (!isset($data[$username])) $data[$username] = [];
            if (!isset($data[$username][$dayKey])) $data[$username][$dayKey] = [];

            // Lưu môn học
            $data[$username][$dayKey][$p] = $subject;
        }
    }

    // Ghi vào JSON
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Reload trang để hiển thị dữ liệu mới
    header("Location: thoikhoabieu.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thời khóa biểu</title>
<link rel="stylesheet" href="../css/styles_tkb.css">
</head>
<body>

<h1>Thời khóa biểu của <?php echo htmlspecialchars($username); ?></h1>

<form method="POST">
<table>
    <tr>
        <th>Tiết / Thứ</th>
        <?php foreach ($days as $d) echo "<th>$d</th>"; ?>
    </tr>

    <?php foreach ($periods as $p): ?>
    <tr>
        <th><?php echo $p; ?></th>

        <?php foreach ($days as $dayKey => $dayName): 
            $subject = $data[$username][$dayKey][$p] ?? '';
            $inputName = "{$dayKey}_{$p}";
        ?>
        <td>
            <input 
                type="text" 
                name="<?php echo $inputName; ?>" 
                value="<?php echo htmlspecialchars($subject); ?>" 
                placeholder="Nhập môn"
            >
        </td>
        <?php endforeach; ?>

    </tr>
    <?php endforeach; ?>

</table>

<div style="text-align:center; margin-top:20px;">
    <button type="submit" name="save_tkb" style="padding:10px 20px; font-size:17px;">
        💾 Lưu thời khóa biểu
    </button>
</div>
</form>

<div style="text-align:center; margin-top:10px;">
    <a href="../index.html">⬅ Quay lại trang chính</a>
</div>

</body>
</html>
