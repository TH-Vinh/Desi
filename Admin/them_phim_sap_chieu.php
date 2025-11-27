<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Thêm Phim Sắp Chiếu</title>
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
                    QUẢN LÝ PHIM SẮP CHIẾU
                </h3>
            </div>
        </div>
        <div class="menu">
            <nav>
                <ul>
                    <li><a href="../Admin/Index.php"><i class="fa-solid fa-house-user"></i> Trang Chủ</a></li>
                    <li><a href="../Admin/nguoidungAdmin.php"><i class="fa-solid fa-users"></i> Người Dùng</a></li>
                    <li class="submenu">
                        <a href="#"><i class="fa-solid fa-film"></i> Phim</a>
                        <ul>
                        <li><a href="../Admin/phim_dang_chieu.php"><i class="fa-solid fa-screwdriver-wrench"></i> Đang Chiếu</a></li>
                            <li><a href="../Admin/sap_chieu_admin.php"><i class="fa-solid fa-screwdriver-wrench"></i> Sắp Chiếu</a></li>
                            <li><a href="../Admin/lich_chieu.php"><i class="fa-solid fa-screwdriver-wrench"></i> Lịch Chiếu</a></li>
                            <li><a href="../Admin/banner_admin.php"><i class="fa-solid fa-screwdriver-wrench"></i> Banner</a></li>
                        </ul>
                    </li>
                    <li><a href="../Admin/thong_ke.php"><i class="fa-solid fa-chart-pie"></i> Thống Kê</a></li>
                    <li><a href="../Admin/taikhoanadmin.php"><i class="fa-solid fa-user-gear"></i> Tài khoản</a></li>
                </ul>
            </nav>
        </div>
        <div class="content-container">
            <div class="clock"><i class="fa-regular fa-clock"></i></div>
            <div id="DateTime" class="date"> 
                <script src="../js/gio.js"></script> 
            </div>
        </div>
        <script src="../js/menuAdmin.js"></script> 
        <div class="name-home">
            <h3><i class="fa-solid fa-plus"></i> THÊM PHIM SẮP CHIẾU MỚI</h3>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
                <label for="maphim">Mã phim:</label>
                <input type="text" id="maphim" name="maphim" required><br><br>

                <label for="tenphim">Tên Phim:</label>
                <input type="text" id="tenphim" name="tenphim" required><br><br>

                <label for="anh">Chọn Ảnh:</label><br>
                <input type="file" id="anh" name="anh" required><br><br>    

                <label for="loai">Thể Loại:</label><br>
                <input type="text"  id="loai" name="loai" required></input><br><br>

                <label for="khoichieu">Khởi chiếu:</label>
                <input type="date" id="khoichieu" name="khoichieu" required><br><br>
               
                <label for="mota">Mô Tả Video Trailer:</label><br>
                <input type="text" id="mota" name="mota" required></input><br><br>

                <label for="trailer">Mã Trailer(Ví dụ: Pyg3Zho3v3Y) lấy từ [https://www.youtube.com/watch?v=Pyg3Zho3v3Y]:</label>
                <input type="text" id="trailer" name="trailer" required><br><br>

                <label for="ten">Tên Mô Tả:</label> <br>
                <input type="text" id="ten" name="ten" required><br><br>

                <label for="daodien">Đạo Diễn:</label> <br>
                <input type="text" id="daodien" name="daodien" required><br><br>

                <label for="dienvien">Diễn Viên:</label> <br>
                <input type="text" id="dienvien" name="dienvien" required><br><br>

                <label for="thoiluong">Thời Lượng Chiếu( Ví dụ:1 GIỜ 43 PHÚT ):</label> <br>
                <input type="text" id="thoiluong" name="thoiluong" required><br><br>

                <label for="mota2">Mô Tả Chi Tiết Phim:</label> <br>
                <textarea type="text" id="mota2" name="mota2" required></textarea><br><br>

                <input type="submit" value="Thêm Phim">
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
    $maphim = $_POST["maphim"];
    $tenphim = $_POST["tenphim"];
    $anh = $_POST["anh"];
    $loai = $_POST["loai"];
    $khoichieu = $_POST["khoichieu"];
    $mota = $_POST["mota"];
    $trailer = $_POST["trailer"];
    $ten = $_POST["ten"];
    $daodien = $_POST["daodien"];
    $dienvien = $_POST["dienvien"];
    $thoiluong = $_POST["thoiluong"];
    $mota2 = $_POST["mota2"];
    

    // Chuẩn bị truy vấn SQL để thêm phim vào cơ sở dữ liệu
    $sql = "INSERT INTO sap_chieu (maphim, tenphim, anh, loai , khoichieu, mota,trailer, ten, daodien , dienvien, thoiluong,mota2) 
            VALUES ('$maphim', '$tenphim', '$anh','$loai', '$khoichieu', '$mota', '$trailer', '$ten','$daodien', '$dienvien', '$thoiluong', '$mota2')";

    // Thực thi truy vấn SQL
    if ($conn->query($sql) === TRUE) {  
        echo "<script>alert('Thêm phim thành công.'); window.location.href = '../Admin/sap_chieu_admin.php'; </script>";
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
