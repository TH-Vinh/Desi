<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Phim Sắp Chiếu</title>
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
        $sql = "SELECT * FROM sap_chieu WHERE maphim='$maphim'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <h2>Sửa Thông Tin Phim</h2>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                <!-- Trường ẩn chứa mã phim -->
                <input type="hidden" name="maphim" value="<?php echo $row['maphim']; ?>">

                <!-- Các trường thông tin để sửa -->
                <label for="tenphim">Tên Phim:</label>
                <input type="text" id="tenphim" name="tenphim" value="<?php echo $row['tenphim']; ?>"><br><br>
              
                <label for="anh">Ảnh:</label>
                <input type="file" id="anh" name="anh" value="  <?php echo  $row['anh'] ;?>"><br><br>

                <label for="loai">Thể Loại:</label>
                <input type="text" id="loai" name="loai" value="<?php echo $row['loai']; ?>"><br><br>

                <label for="khoichieu">Thể Loại:</label>
                <input type="date" id="khoichieu" name="khoichieu" value="<?php echo $row['khoichieu']; ?>"><br><br>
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
                <input type="submit" value="Cập Nhật">
            </form>
    <?php
        } else {
            echo "Không tìm thấy thông tin phim.";
        }
    }
    ?>
<?php
// Kiểm tra xem request method là POST hay không
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form sửa phim
    $maphim = $_POST["maphim"];
    $tenphim = $_POST["tenphim"];
    $anh = $_POST["anh"];
    $loai = $_POST["loai"];
    $khoichieu = $_POST["khoichieu"];
    $mota = $_POST["mota"];
    $ten = $_POST["ten"];
    $daodien = $_POST["daodien"];
    $dienvien = $_POST["dienvien"];
    $thoiluong = $_POST["thoiluong"];
    $mota2 = $_POST["mota2"];
    $trailer = $_POST["trailer"];


    // Cập nhật thông tin của phim trong database
    $sql = "UPDATE sap_chieu SET tenphim='$tenphim', anh='$anh', loai='$loai', khoichieu='$khoichieu', mota='$mota', trailer='$trailer',ten='$ten', daodien='$daodien', dienvien='$dienvien', thoiluong='$thoiluong', mota2='$mota2' WHERE maphim='$maphim'";

    // Thực hiện truy vấn SQL để cập nhật thông tin phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật thông tin phim thành công.'); setTimeout(function(){ window.location.href = '../Admin/sap_chieu_admin.php'; }, 100);</script>";

        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

</body>
</html>
