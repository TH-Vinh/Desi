<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Phim</title>
    <link rel="stylesheet" href="../css/themadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body>
    <?php
      require "../Admin/connect.php";

    // Kiểm tra xem có giá trị mã phim được gửi từ trang trước không
    if(isset($_GET['maphim'])) {
        $maphim = $_GET['maphim'];

        // Truy vấn để lấy thông tin phim cần sửa
        $sql = "SELECT * FROM phim_dang_chieu WHERE maphim='$maphim'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <h2>Sửa Thông Tin Phim</h2>
            <form action="../Admin/xuly_sua_phim.php" method="post">
                <!-- Trường ẩn chứa mã phim -->
                <input type="hidden" name="maphim" value="<?php echo $row['maphim']; ?>">

                <!-- Các trường thông tin để sửa -->
                <label for="theloai">Thể Loại:</label>
                <input type="text" id="theloai" name="theloai" value="<?php echo $row['theloai']; ?>"><br><br>
              
                <label for="anh">Ảnh:</label>
                <input type="file" id="anh" name="anh" value="  <?php echo  $row['anh'] ;?>"><br><br>

                <label for="Tenphim">Tên Phim:</label>
                <input type="text" id="Tenphim" name="Tenphim" value="  <?php echo  $row['Tenphim'] ;?>"><br><br>

                <label for="ngayphathanh">Ngày Phát Hành:</label>
                <input type="text" type="date" id="ngayphathanh" name="ngayphathanh" value="<?php echo $row['ngayphathanh']; ?>"><br><br>

                <label for="mota">Mô Tả Video Trailer:</label><br>
                <input type="text"id="mota" name="mota" value="<?php echo $row['mota']; ?>"></input><br><br>

                <label for="trailer">Mã Trailer(Ví dụ: Pyg3Zho3v3Y) lấy từ [https://www.youtube.com/watch?v=Pyg3Zho3v3Y]:</label>
                <input type="text" id="trailer" name="trailer" value="<?php echo $row['trailer']; ?>"><br><br>

                <label for="ten">Tên Mô Tả:</label> <br>
                <input type="text" id="ten" name="ten" value="<?php echo $row['ten']; ?>"><br><br>

                <label for="daodien">Đạo Diễn:</label> <br>
                <input type="text" id="daodien" name="daodien" value="<?php echo $row['daodien']; ?>"><br><br>

                <label for="dienvien">Diễn Viên:</label> <br>
                <input type="text" id="dienvien" name="dienvien" value="<?php echo $row['dienvien']; ?>"><br><br>

                <label for="thoiluong">Thời Lượng Chiếu( Ví dụ:1 GIỜ 43 PHÚT ):</label> <br>
                <input type="text" id="thoiluong" name="thoiluong" value="<?php echo $row['thoiluong']; ?>"><br><br>

                <label for="mota2">Mô Tả Chi Tiết Phim:</label> <br>
                <input type="text" id="mota2" name="mota2" value="<?php  echo $row['mota2'] ?>"><br><br>
                <label for="khung_gio">Khung Giờ Chiếu(Ví dụ:09:50,13:25,...):</label> <br>
                <input type="text" id="khung_gio" name="khung_gio" value="<?php echo $row['khung_gio']; ?>"><br><br>

                <input type="submit" value="Cập Nhật">
            </form>
    <?php
        } else {
            echo "Không tìm thấy thông tin phim.";
        }
    }
    ?>

</body>
</html>
