<?php
// 引入数据库连接文件
include 'db_connect.php';

// 检查是不是通过 POST 提交的表单
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];

    // 🚨 密码绝不能明文存储！必须加密 (Hash)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 写 SQL 插入语句，塞进你刚才建的 Users 表里
    $sql = "INSERT INTO Users (name, email, password_hash, role, phone) 
            VALUES ('$name', '$email', '$password_hash', '$role', '$phone')";

    if ($conn->query($sql) === TRUE) {
        echo "<h3>注册成功！数据已经存入 phpMyAdmin。</h3>";
        // 注册成功后，你可以提供一个去登录页面的链接（我们下一步写）
        echo "<a href='login.html'>前往登录页面</a>"; 
    } else {
        echo "错误: " . $conn->error;
    }
}
// 关闭数据库连接
$conn->close();
?>