<?php
require_once 'models/SinhVienModel.php';

$host = '127.0.0.1';
$dbname = 'cse485_web';
$username = 'root';
$password = '';
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}

// Xử lý thêm sinh viên
if (isset($_POST['btnThem'])) {
    $ten = $_POST['ten'] ?? '';
    $email = $_POST['email'] ?? '';

    addSinhVien($pdo, $ten, $email);

    header("Location: index.php");
    exit;
}

// Lấy danh sách sinh viên
$danh_sach_sv = getAllSinhVien($pdo);

// Gọi view
include 'views/sinhvien_view.php';
?>