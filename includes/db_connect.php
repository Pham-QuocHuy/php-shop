<!-- Kết nối (truy vấn ) CSDL để lấy danh sách sản phẩm dùng để bày bán theo các danh mục khác nhau (bán chạy, mới về, khuyến mãi,...).  -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_cty_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
