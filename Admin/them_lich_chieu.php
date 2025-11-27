<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Desi.vn - Thêm Lịch Chiếu</title>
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
                    QUẢN LÝ LỊCH CHIẾU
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
            <h3><i class="fa-solid fa-plus"></i> THÊM LỊCH CHIẾU PHIM MỚI</h3>
            <form action="../Admin/xu_ly_them_lich_chieu_moi.php" method="POST">
                <label for="ma_chieu">Mã chiếu:</label>
                <input type="text" id="ma_chieu" name="ma_chieu" required><br><br>
                <label for="maphim">Mã phim:</label>
                <input type="text" id="maphim" name="maphim" required><br><br>
                <label for="ngay_chieu">Ngày Chiếu(dd/mm/yy):</label>
                <input type="text" id="ngay_chieu" name="ngay_chieu" required><br><br>
                <label for="Tenphim">Tên Phim:</label>
                <input type="text" id="Tenphim" name="Tenphim" required><br><br>
                <label for="anh">Chọn Ảnh:</label><br>
                <input type="file" id="anh" name="anh" required><br><br>  
                <label for="Theloai">Thể Loại:</label>
                <input type="text" id="Theloai" name="Theloai" required><br><br>   
                <label for="Dienvien">Diễn Viên:</label><br>
                <input type="text"  id="Dienvien" name="Dienvien" required></input><br><br>
                <label for="Daodien">Đạo Diễn:</label>
                <input type="text" id="Daodien" name="Daodien" required><br><br>
                          
                <label>Khung giờ chiếu:</label><br>
                <?php
                // Dùng một mảng để lưu các khung giờ
                $showtimes = array(
                    "09:05","09:30","09:45", "10:05","10:30","10:45", "11:05","11:35", "12:15", "13:20", "14:30", "15:45", "16:50", "18:00" ,"19:05", "19:40", "20:25", "21:35"
                );
                
                foreach ($showtimes as $time) {
                    echo "<input type='checkbox' name='khung_gio[]' value='$time'>$time<br>";
                }
                ?>
                <br>
                <input type="submit" value="Thêm Phim">
            </form>
           
        </div>
        <?php require("../Admin/footer_admin.php") ?>  
    </div>
</body>
</html>
