<?php
try {
    $host = "localhost";
    $dbname = "buoi2_php";
    $username = "root";
    $password = ""; // thử đổi sai để xem lỗi

    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);

    // Bật chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Không show lỗi kỹ thuật
    die("Hệ thống đang bảo trì, vui lòng quay lại sau");
}
