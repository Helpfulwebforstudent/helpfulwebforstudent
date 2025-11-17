<?php
session_start();

// Nếu chưa đăng nhập thì quay về login
if (!isset($_SESSION['username'])) {
    header("Location: ../loginout/login.php");
    exit;
}

$username = $_SESSION['username'];
$file = "ghichu_data.json";

// Đọc dữ liệu
if (!file_exists($file)) {
    file_put_contents($file, "{}");
}

$data_raw = file_get_contents($file);
$data = json_decode($data_raw, true);

// Nếu JSON lỗi → ép về mảng rỗng
if (!is_array($data)) {
    $data = [];
}

// Nếu user chưa có dữ liệu → tạo dữ liệu rỗng
if (!isset($data[$username]) || !is_array($data[$username])) {
    $data[$username] = [];
}

// ================= XỬ LÝ THÊM GHI CHÚ =================
if (isset($_POST["add"])) {
    $date = trim($_POST["date"]);
    $content = trim($_POST["content"]);

    if ($date !== "" && $content !== "") {
        $data[$username][] = [
            "date" => $date,
            "content" => $content
        ];
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }
    header("Location: lapghichu.php");
    exit;
}

// ================= XÓA GHI CHÚ =================
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    if (isset($data[$username][$id])) {
        unset($data[$username][$id]);
        $data[$username] = array_values($data[$username]); // reset index
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }
    header("Location: lapghichu.php");
    exit;
}

// ================= SỬA GHI CHÚ =================
if (isset($_POST["edit"])) {
    $id = $_POST["id"];
    $date = trim($_POST["date"]);
    $content = trim($_POST["content"]);

    if (isset($data[$username][$id])) {
        $data[$username][$id]["date"] = $date;
        $data[$username][$id]["content"] = $content;
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }
    header("Location: lapghichu.php");
    exit;
}

$notes = $data[$username];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Lập ghi chú</title>
<link rel="stylesheet" href="../css/styles_ghichu.css">
</head>
<body>

<h1>📒 Ghi chú của <?php echo htmlspecialchars($username); ?></h1>

<!-- FORM THÊM GHI CHÚ -->
<div class="add-box">
    <form method="POST">
        <h2>Thêm ghi chú mới</h2>
        <input type="date" name="date" required>
        <textarea name="content" placeholder="Nhập nội dung..." required></textarea>
        <button type="submit" name="add">➕ Thêm ghi chú</button>
    </form>
</div>

<hr>

<h2>🗂 Danh sách ghi chú</h2>
<div class="notes-container">
    <?php if (empty($notes)): ?>
        <p class="empty">Chưa có ghi chú nào!</p>
    <?php else: ?>

        <?php foreach ($notes as $id => $note): ?>
        <div class="note-box">
            <p class="date">📅 <?php echo htmlspecialchars($note["date"]); ?></p>
            <p class="content"><?php echo nl2br(htmlspecialchars($note["content"])); ?></p>

            <div class="actions">
                <button onclick="openEdit(<?php echo $id; ?>, '<?php echo $note['date']; ?>', `<?php echo htmlspecialchars($note['content']); ?>`)">✏️ Sửa</button>
                <a href="lapghichu.php?delete=<?php echo $id; ?>" onclick="return confirm('Xóa ghi chú này?');">
                    <button class="delete">🗑 Xóa</button>
                </a>
            </div>
        </div>
        <?php endforeach; ?>

    <?php endif; ?>
</div>

<!-- FORM POPUP EDIT -->
<div id="editPopup" class="popup">
    <form method="POST" class="popup-content">
        <h2>Sửa ghi chú</h2>
        <input type="hidden" name="id" id="edit-id">
        <input type="date" name="date" id="edit-date" required>
        <textarea name="content" id="edit-content" required></textarea>

        <button type="submit" name="edit">💾 Lưu thay đổi</button>
        <button type="button" onclick="closeEdit()" class="close">✖ Đóng</button>
    </form>
</div>

<script>
function openEdit(id, date, content) {
    document.getElementById("editPopup").style.display = "flex";
    document.getElementById("edit-id").value = id;
    document.getElementById("edit-date").value = date;
    document.getElementById("edit-content").value = content;
}

function closeEdit() {
    document.getElementById("editPopup").style.display = "none";
}
</script>

</body>
</html>
