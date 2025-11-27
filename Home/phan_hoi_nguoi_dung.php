<?php
require("../Admin/connect.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hoten = $_POST['hoten'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $mota = $_POST['mota'];

    $sql = "INSERT INTO phan_hoi_khach_hang (hoten, email, phone, mota) VALUES ('$hoten', '$email', '$phone', '$mota')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Phản hồi của bạn đã được gửi thành công!'); setTimeout(function(){ window.location.href = '../Home/AboutDesi.php?tag=lien-he'; },100);</script>";
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>