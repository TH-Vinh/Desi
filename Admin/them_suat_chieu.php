<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Desi.vn - Thêm Phim</title>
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
                    QUẢN LÝ SUẤT CHIẾU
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
            <h3><i class="fa-solid fa-plus"></i> THÊM PHIM SUẤT CHIẾU MỚI</h3>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
                <label for="ngaychieu">Ngày Chiếu(dd/mm/yy):</label>
                <input type="date" id="ngaychieu" name="ngaychieu" required><br><br>
                <label for="giochieu">Giờ Chiếu(Ví dụ:09:50,13:25,...):</label>
                <input type="text" id="giochieu" name="giochieu" required><br><br>
                <label for="maphim">Mã Phim:</label>
                <input type="text" id="maphim" name="maphim" required><br><br>
                <label for="tenphim">Tên Phim:</label> <br>
                <input type="text" id="tenphim" name="tenphim" required><br><br>
                <input type="submit" value="Thêm Phim">
            </form>
        </div>
        <?php require("../Admin/footer_admin.php") ?>  
    </div>
    <?php
// Kết nối đến cơ sở dữ liệu
require "../Admin/connect.php";

// Kiểm tra nếu có phương thức POST được gửi từ form
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $ngaychieu = $_POST["ngaychieu"];
    $giochieu = $_POST["giochieu"];
    $tenphim = $_POST["tenphim"];
    $maphim = $_POST["maphim"];
   

    // Chuẩn bị truy vấn SQL để thêm phim vào cơ sở dữ liệu
    $sql = "INSERT INTO suatchieu (ngaychieu,giochieu, tenphim, maphim) 
            VALUES ('$ngaychieu', '$giochieu','$tenphim', '$maphim')";

    // Thực thi truy vấn SQL
    if ($conn->query($sql) === TRUE) {  
        echo "<script>alert('Thêm phim suất chiếu thành công.'); window.location.href = '../Admin/suat_chieu.php'; </script>";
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
