<?php
// 1. 开启 Session 并进行三层架构中的安全鉴权
session_start();

// 如果用户没登录，或者登录的不是车主(Driver)，强行踢回登录页，保护中间层安全
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Driver') {
    header("Location: login.html");
    exit();
}

// 2. 引入数据库连接钥匙
include 'db_connect.php';

$current_user_id = $_SESSION['user_id'];
$current_user_name = $_SESSION['name'];
$message = "";

// 3. 中间层业务逻辑：处理添加车辆的表单提交 (M2 模块)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_vehicle') {
    // 过滤并获取车主输入的数据
    $vehicle_number = mysqli_real_escape_string($conn, $_POST['vehicle_number']);
    $vehicle_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);

    // 将车辆数据插入 Vehicles 表，外键 user_id 自动关联当前登录的司机
    $sql_insert = "INSERT INTO Vehicles (user_id, vehicle_number, vehicle_type, color) 
                   VALUES ('$current_user_id', '$vehicle_number', '$vehicle_type', '$color')";
    
    if ($conn->query($sql_insert) === TRUE) {
        $message = "<div class='alert alert-success'>🚗 Vehicle successfully bound to your account!</div>";
    } else {
        // 防止车牌号重复导致崩溃（因为建表时设置了 UNIQUE 约束）
        if ($conn->errno == 1062) {
            $message = "<div class='alert alert-danger'>❌ Error: This vehicle number is already registered!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
        }
    }
}

// 4. 数据层交互：实时查询当前车主名下已经绑定的所有车辆
$sql_select = "SELECT * FROM Vehicles WHERE user_id = '$current_user_id'";
$vehicles_result = $conn->query($sql_select);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Parking - Driver Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            color: #1e3c72 !important;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .table th {
            background-color: #1e3c72;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">🚙 SMART PARKING</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-muted me-3">Welcome, <strong><?php echo htmlspecialchars($current_user_name); ?></strong> (Driver)</span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <?php echo $message; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-4 bg-white">
                <h5 class="mb-4 text-dark font-weight-bold">Add New Vehicle</h5>
                <form action="driver_dashboard.php" method="POST">
                    <input type="hidden" name="action" value="add_vehicle">
                    
                    <div class="mb-3">
                        <label class="form-label">License Plate (车牌号)</label>
                        <input type="text" class="form-control" name="vehicle_number" placeholder="e.g., 浙C88888" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Vehicle Type (车型)</label>
                        <select class="form-select" name="vehicle_type">
                            <option value="Sedan">Sedan (轿车)</option>
                            <option value="SUV">SUV (越野车)</option>
                            <option value="Truck">Truck (卡车)</option>
                            <option value="EV">EV (新能源车)</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Color (车身颜色)</label>
                        <input type="text" class="form-control" name="color" placeholder="e.g., Black, White" required>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary bg-dark border-0 rounded-pill py-2">Bind Vehicle</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="m-0 text-dark font-weight-bold">My Registered Vehicles</h5>
                    <button class="btn btn-sm btn-success rounded-pill px-3" onclick="alert('Next Module: Formward to Slot Reservation!')">Go to Reserve Slot →</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>License Plate</th>
                                <th>Type</th>
                                <th>Color</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($vehicles_result->num_rows > 0) {
                                while($row = $vehicles_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['vehicle_id'] . "</td>";
                                    echo "<td><span class='badge bg-secondary px-2 py-1'>" . htmlspecialchars($row['vehicle_number']) . "</span></td>";
                                    echo "<td>" . htmlspecialchars($row['vehicle_type']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['color']) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted py-4'>No vehicles bound yet. Use the form on the left to add one!</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>