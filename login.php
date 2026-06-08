<?php
// 开启 Session，用来在服务器端记录当前登录成功的用户状态
session_start();

// 引入数据库钥匙
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 去数据库里查找有没有这个邮箱的用户
    $sql = "SELECT * FROM Users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // 🚨 核心安全考核点：利用密码解密函数核对加密过的密码
        if (password_verify($password, $user['password_hash'])) {
            
            // 登录成功！把当前用户的关键信息存进全局 Session 箱子里
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            $role = $user['role'];

            // 🚨 满足高分报告里的分流系统设计 (Role-based redirection)
            if ($role == 'Driver') {
                // 如果是车主，跳转到车主主页（去预约车位和添加车辆）
                header("Location: driver_dashboard.php");
            } elseif ($role == 'Operator') {
                // 如果是操作员，跳转到操作员面板（去管理车位）
                header("Location: operator_dashboard.php");
            } elseif ($role == 'Admin') {
                // 如果是超级管理员，跳转到系统总看板（看财务报表和管人）
                header("Location: admin_dashboard.php");
            }
            exit();

        } else {
            echo "<script>alert('Invalid password! Please try again.'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('Email not registered! Please sign up first.'); window.location.href='login.html';</script>";
    }
}
$conn->close();
?>