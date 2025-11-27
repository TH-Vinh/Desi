<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Ảnh Banner</title>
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
                    QUẢN LÝ ẢNH BANNER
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
            <h3><i class="fa-solid fa-plus"></i> THÊM ẢNH MỚI</h3>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
                <label for="maanh">Mã Ảnh:</label>
                <input type="text" id="maanh" name="maanh" required><br><br>
                <label for="anh">Chọn Ảnh:</label> <br>
                <input type="file" id="anh" name="anh" required><br><br>
                <label for="tenanh">Tên Ảnh:</label>
                <input type="text" id="tenanh" name="tenanh" required><br><br>
                <input type="submit" value="Thêm Phim">
            </form>
        </div>
        <?php require("../Admin/footer_admin.php") ?>  
    </div>
    <?php

 require("../Admin/connect.php");
// Kiểm tra nếu có phương thức POST được gửi từ form
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form
    $maanh = $_POST["maanh"];
    $anh = $_POST["anh"];
    $tenanh = $_POST["tenanh"];
   

    // Chuẩn bị truy vấn SQL để thêm phim vào cơ sở dữ liệu
    $sql = "INSERT INTO anh_banner (maanh,anh, tenanh) 
            VALUES ('$maanh','$anh', '$tenanh')";

    // Thực thi truy vấn SQL
    if ($conn->query($sql) === TRUE) {  
        echo "<script>alert('Thêm ảnh thành công.'); window.location.href = '../Admin/banner_admin.php'; </script>";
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
