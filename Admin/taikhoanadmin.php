<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Tài Khoản Admin </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/themnutadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body> 
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    QUẢN LÝ CÁC TÀI KHOẢN 
                </h3>
            </div>
        </div>
        <?php  require("../Admin/header_admin.php") ?>
        <div class="content-container">
            <div class="clock"><i class="fa-regular fa-clock"></i></div>
            <div id="DateTime" class="date"> 
                <script src="../js/gio.js"></script> 
            </div>
        </div>
        <script src="../js/menuAdmin.js"></script> 
        <div class="name-home">
            <h3><i class="fa-solid fa-arrow-up-wide-short"></i> TÀI KHOẢN ĐANG ĐĂNG NHẬP: <?php
            session_start();if(isset($_SESSION['adminname'])) { $adminname = $_SESSION['adminname'];} else {
                header("Location: ../Admin/dangnhapadmin.php");
                exit;
            }?>  <?php echo $adminname; ?></h3>  
            <button onclick="window.location.href='../Admin/themadmin.php'"><i class="fa-solid fa-plus"></i> Thêm Admin</button>
        </div>
        
        <?php
              require "../Admin/connect.php";
           
            $sql = "SELECT * FROM admin WHERE 1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table border='1'>";
                echo "<tr><th>Tên Đăng Nhập</th><th>Email</th><th>Mật Khẩu</th><th>Hành Động</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<th>" . $row["adminname"] . "</th>";
                    echo "<th>". $row["email"] . "</th>";
                    echo "<th>" . $row["password"] . "</th>";
                    echo "<th>"."<a href='../Admin/sua_admin.php?adminname=" . $row["adminname"] . "'>  <i class='fa-solid fa-screwdriver-wrench'></i></a> "; 
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "Không có dữ liệu";
            }        
          
            
            $feedback_sql = "SELECT id, hoten, Email, phone, mota FROM phan_hoi_khach_hang";
            $feedback_result = $conn->query($feedback_sql);

            if ($feedback_result->num_rows > 0) {
                echo " <div class='ph'><h3>Phản Hồi Khách Hàng</h3></div>";
                echo "<table border='1'>";
                echo "<tr><th>ID</th><th>Họ Tên</th><th>Email</th><th>Phone</th><th>Mô Tả</th><th>Hành Động</th></tr>";
                while($row = $feedback_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<th>" . $row["id"] . "</th>";
                    echo "<th>" . $row["hoten"] . "</th>";
                    echo "<th>" . $row["Email"] . "</th>";
                    echo "<th>" . $row["phone"] . "</th>";
                    echo "<th>" . $row["mota"] . "</th>";
                    echo "<th>"."<a href='../Admin/xoa_phanhoi.php?id=" . $row["id"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa phản hồi này?\");'> <i class='fa-solid fa-phone-slash'></i></a></th>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "Không có dữ liệu";
            }

            $conn->close();
        ?> 
        <div class="out-accout">
            <a href="../Admin/logout_admin.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng Xuất</a></div>
        <?php require("../Admin/footer_admin.php") ?>  
    </div> 
</body>
</html>
