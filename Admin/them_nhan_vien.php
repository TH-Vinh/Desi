<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Thêm Phim Nhân Viên</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/themphimadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body> 
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    XIN CHÀO! ADMIN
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
            <h3><i class="fa-solid fa-plus"></i> THÊM PHIM NHÂN VIÊN MỚI</h3>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
                <label for="manv">Mã Nhân Viên:</label>
                <input type="text" id="manv" name="manv" required><br><br>
                <label for="tennv">Tên Nhân Viên:</label>
                <input type="text" id="tennv" name="tennv" required><br><br>
                <label for="gioitinh">Giới Tính:</label>
                <input type="text" id="gioitinh" name="gioitinh" required><br><br>    
                <label for="ngaysinh">Ngày Sinh:</label><br>
                <input type="date"  id="ngaysinh" name="ngaysinh" required></input><br><br>
                <label for="diachi">Địa Chỉ:</label>
                <input type="text" id="diachi" name="diachi" required><br><br>
                <label for="chucvu">Chức Vụ:</label><br>
                <input type="text" id="chucvu" name="chucvu" required><br><br>
                <input type="submit" value="Thêm">
            </form>
        </div>
        <?php require("../Admin/footer_admin.php") ?>  
    </div>
    <?php
// Kết nối đến cơ sở dữ liệu
require "connect.php";

// Kiểm tra nếu có phương thức POST được gửi từ form
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form
    $manv = $_POST["manv"];
    $tennv = $_POST["tennv"];
    $gioitinh = $_POST["gioitinh"];
    $ngaysinh = $_POST["ngaysinh"];
    $diachi = $_POST["diachi"];
    $chucvu = $_POST["chucvu"];

    // Chuẩn bị truy vấn SQL để thêm phim vào cơ sở dữ liệu
    $sql = "INSERT INTO nhan_vien (manv, tennv, gioitinh, ngaysinh , diachi, chucvu) 
            VALUES ('$manv', '$tennv', '$gioitinh','$ngaysinh', '$diachi', '$chucvu')";

    // Thực thi truy vấn SQL
    if ($conn->query($sql) === TRUE) {  
        echo "<script>alert('Thêm phim thành công.'); window.location.href = '../Admin/Index.php'; </script>";
        exit;
    } else {
        // Nếu có lỗi xảy ra, hiển thị thông báo lỗi
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

// Đóng kết nối đến cơ sở dữ liệu
$conn->close();
?>

</body>
</html>
