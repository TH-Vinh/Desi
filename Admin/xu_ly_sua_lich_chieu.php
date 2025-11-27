<?php
    require "../Admin/connect.php";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $maphim = $_POST["maphim"];
    $Tenphim = $_POST["Tenphim"];
    $ngay_chieu = $_POST["ngay_chieu"];
    $anh = $_POST["anh"];
    $Dienvien = $_POST["Dienvien"];
    $Daodien = $_POST["Daodien"];
    $Theloai = $_POST["Theloai"];
    $khung_gio = $_POST["khung_gio"];

    $sql = "UPDATE lich_chieu SET Tenphim ='$Tenphim',ngay_chieu='$ngay_chieu', anh='$anh', khung_gio='$khung_gio',Daodien='$Daodien', Daodien='$Daodien', Theloai='$Theloai' WHERE maphim = '$maphim'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật thông tin phim thành công.'); setTimeout(function(){ window.location.href = '../Admin/lich_chieu.php'; },100);</script>";
        
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
