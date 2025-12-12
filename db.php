<?php
$servername = "sql211.infinityfree.com"; 
$username = "if0_40561340"; 
$password = "11rsXHPMbKu"; 
$dbname = "if0_40561340_Tuan_12"; 

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// --- THÊM DÒNG NÀY ĐỂ SỬA LỖI TIẾNG VIỆT ---
$conn->set_charset("utf8mb4"); 
// ------------------------------------------

if ($conn->connect_error) {
  die("Kết nối thất bại: " . $conn->connect_error);
}
?>