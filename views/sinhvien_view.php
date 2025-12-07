<?php ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>PHT Chương 5 - MVC</title>
<style>
table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #ddd; padding: 8px; }
th { background: #f2f2f2; }
</style>
</head>
<body>

<h2>Thêm Sinh Viên Mới (MVC)</h2>

<form method="POST" action="index.php">
    <label>Tên sinh viên:</label>
    <input type="text" name="ten" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <button type="submit" name="btnThem">Thêm Sinh Viên</button>
</form>

<h2>Danh sách sinh viên</h2>

<table>
<tr>
    <th>ID</th>
    <th>Tên Sinh Viên</th>
    <th>Email</th>
    <th>Ngày Tạo</th>
</tr>

<?php
foreach ($danh_sach_sv as $sv) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($sv['id']) . "</td>";
    echo "<td>" . htmlspecialchars($sv['ten_sinh_vien']) . "</td>";
    echo "<td>" . htmlspecialchars($sv['email']) . "</td>";
    echo "<td>" . htmlspecialchars($sv['ngay_tao']) . "</td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>