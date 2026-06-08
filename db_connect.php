<?php
$servername = "localhost";
$username = "root"; // XAMPP 默认用户名
$password = "";     // XAMPP 默认密码通常为空
$dbname = "smart_parking"; // 你刚才建的数据库名字

// 创建连接
$conn = new mysqli($servername, $username, $password, $dbname);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}
?>