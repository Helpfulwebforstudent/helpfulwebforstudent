<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../loginout/login.php");
    exit;
}

$username = $_SESSION['username'];
$file = 'grades_data.json';

// Đọc dữ liệu cũ
$data = [];
if(file_exists($file)){
    $json = file_get_contents($file);
    $data = json_decode($json,true) ?: [];
}

// Các môn
$subjects_full = ['Toán','Văn','Anh','KHTN','LS','Địa'];
$subjects_short = ['GDCD','Tin','Công nghệ'];
$subjects = array_merge($subjects_full, $subjects_short);

// Năm học và học kì
$year = $_POST['year'] ?? date("Y");
$term = $_POST['term'] ?? 1;

// Khởi tạo dữ liệu user
if(!isset($data[$username])) $data[$username] = [];
if(!isset($data[$username][$year])) $data[$username][$year] = [];
if(!isset($data[$username][$year][$term])) $data[$username][$year][$term] = [];

$user_data = $data[$username][$year][$term];

// Xử lý lưu điểm
if(isset($_POST['save'])){
    foreach($subjects as $sub){
        if(in_array($sub, $subjects_full)){
            $tx = [];
            for($i=1;$i<=4;$i++){
                $tx[$i] = floatval($_POST["{$sub}_TX$i"] ?? 0);
            }
            $ghk = floatval($_POST["{$sub}_GHK"] ?? 0);
            $chk = floatval($_POST["{$sub}_CHK"] ?? 0);
            $tbm = (array_sum($tx) + $ghk*2 + $chk*3)/(count($tx)+5);
        }else{ // GDCD, Tin, Công nghệ
            $tx = [];
            for($i=1;$i<=2;$i++){
                $tx[$i] = floatval($_POST["{$sub}_TX$i"] ?? 0);
            }
            $ghk = floatval($_POST["{$sub}_GHK"] ?? 0);
            $chk = floatval($_POST["{$sub}_CHK"] ?? 0);
            $tbm = (array_sum($tx) + $ghk*2 + $chk*3)/(count($tx)+5);
        }
        $user_data[$sub] = [
            'TX' => $tx,
            'GHK' => $ghk,
            'CHK' => $chk,
            'TBM' => round($tbm,2)
        ];
    }
    $data[$username][$year][$term] = $user_data;
    file_put_contents($file,json_encode($data,JSON_PRETTY_PRINT));
    header("Location: bangdiem.php");
    exit;
}

// Tính TB năm
$total_tbm = 0;
$count = 0;
foreach($user_data as $sub => $val){
    $total_tbm += $val['TBM'] ?? 0;
    $count++;
}
$average_year = $count>0 ? round($total_tbm/$count,2) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bảng điểm</title>
<link rel="stylesheet" href="../css/styles_bangdiem.css">
</head>
<body>
<h1>Bảng điểm của <?php echo htmlspecialchars($username); ?></h1>

<form method="POST">
<div class="selectors">
    <label>Năm học: <input type="number" name="year" value="<?php echo htmlspecialchars($year); ?>"></label>
    <label>Học kì: 
        <select name="term">
            <option value="1" <?php if($term==1) echo "selected"; ?>>1</option>
            <option value="2" <?php if($term==2) echo "selected"; ?>>2</option>
        </select>
    </label>
    <button type="submit" name="filter">Xem</button>
</div>

<table>
<tr>
    <th>Môn</th>
    <th>TX1</th><th>TX2</th><th>TX3</th><th>TX4</th>
    <th>GHK</th><th>CHK</th><th>TBM</th>
</tr>

<?php foreach($subjects as $sub):
    $val = $user_data[$sub] ?? ['TX'=>[],'GHK'=>0,'CHK'=>0,'TBM'=>0];
?>
<tr>
    <td><?php echo $sub; ?></td>
    <?php 
    $max_tx = in_array($sub,$subjects_full)?4:2;
    for($i=1;$i<=$max_tx;$i++): ?>
        <td><input type="number" step="0.1" name="<?php echo "{$sub}_TX$i"; ?>" value="<?php echo $val['TX'][$i] ?? 0; ?>"></td>
    <?php endfor; ?>
    <?php if($max_tx<4) for($i=$max_tx+1;$i<=4;$i++) echo "<td>-</td>"; ?>
    <td><input type="number" step="0.1" name="<?php echo "{$sub}_GHK"; ?>" value="<?php echo $val['GHK']; ?>"></td>
    <td><input type="number" step="0.1" name="<?php echo "{$sub}_CHK"; ?>" value="<?php echo $val['CHK']; ?>"></td>
    <td><?php echo $val['TBM']; ?></td>
</tr>
<?php endforeach; ?>
<tr>
    <td colspan="7" style="text-align:right;"><strong>Điểm trung bình năm:</strong></td>
    <td><?php echo $average_year; ?></td>
</tr>
</table>

<div style="text-align:center; margin-top:15px;">
    <button type="submit" name="save">💾 Lưu bảng điểm</button>
</div>
</form>

<p style="text-align:center; margin-top:10px;"><a href="../index.html">Quay lại trang chính</a></p>
</body>
</html>
