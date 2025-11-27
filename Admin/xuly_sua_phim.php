<?php
    require "../Admin/connect.php";

// Kiểm tra xem request method là POST hay không
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form sửa phim
    $maphim = $_POST["maphim"];
    $theloai = $_POST["theloai"];
    $anh = $_POST["anh"];
    $Tenphim = $_POST["Tenphim"];
    $ngayphathanh = $_POST["ngayphathanh"];
    $mota = $_POST["mota"];
    $ten = $_POST["ten"];
    $daodien = $_POST["daodien"];
    $dienvien = $_POST["dienvien"];
    $thoiluong = $_POST["thoiluong"];
    $mota2 = $_POST["mota2"];
    $trailer = $_POST["trailer"];
    $khung_gio = $_POST["khung_gio"];

    // Cập nhật thông tin của phim trong database
    $sql = "UPDATE phim_dang_chieu SET theloai='$theloai', anh='$anh', Tenphim='$Tenphim', ngayphathanh='$ngayphathanh', mota='$mota', trailer='$trailer'
    ,ten='$ten', daodien='$daodien', dienvien='$dienvien', thoiluong='$thoiluong', mota2='$mota2', khung_gio='$khung_gio' WHERE maphim='$maphim'";

    // Thực hiện truy vấn SQL để cập nhật thông tin phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật thông tin phim thành công.'); setTimeout(function(){ window.location.href = '../Admin/phim_dang_chieu.php'; }, 100);</script>";
        // header("Location: suaphimadmin.php");
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
