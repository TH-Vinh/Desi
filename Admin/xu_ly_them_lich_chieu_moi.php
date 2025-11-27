<?php
// Kết nối đến cơ sở dữ liệu
require "../Admin/connect.php";

// Kiểm tra nếu có phương thức POST được gửi từ form
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form
    $ma_chieu = $_POST["ma_chieu"];
    $maphim = $_POST["maphim"];
    $Tenphim = $_POST["Tenphim"];
    $ngay_chieu = $_POST["ngay_chieu"];
    $anh = $_POST["anh"];
    $Dienvien = $_POST["Dienvien"];
    $Daodien = $_POST["Daodien"];
    $Theloai = $_POST["Theloai"];
    
    // Chuyển đổi chuỗi các giờ chiếu thành mảng
    $khung_gio_array = $_POST["khung_gio"];
    
    // Chuyển mảng thành chuỗi để lưu vào cơ sở dữ liệu
    $khung_gio = implode(",", $khung_gio_array);

    // Chuẩn bị truy vấn SQL để thêm phim và khung giờ vào cơ sở dữ liệu
    $sql = "INSERT INTO lich_chieu (ma_chieu,maphim, Tenphim, ngay_chieu, anh, Dienvien, Daodien, Theloai, khung_gio) 
            VALUES ('$ma_chieu','$maphim', '$Tenphim', '$ngay_chieu', '$anh', '$Dienvien', '$Daodien', '$Theloai', '$khung_gio')";

    // Thực thi truy vấn SQL
    if ($conn->query($sql) === TRUE) {      
        echo "<script>alert('Thêm phim thành công.'); window.location.href = '../Admin/lich_chieu.php'; </script>";
        exit;
    } else {
        echo "<script>alert('Lỗi! vui lòng thử lại ');</script>";
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

// Đóng kết nối đến cơ sở dữ liệu
$conn->close();
?>
