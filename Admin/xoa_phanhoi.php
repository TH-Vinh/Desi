<?php
    require "../Admin/connect.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM phan_hoi_khach_hang WHERE id='$id'";

    if ($conn->query($sql) === TRUE) { 
        echo "<script>alert('Xóa liên hệ thành công.'); setTimeout(function(){ window.location.href = '../Admin/taikhoanadmin.php'; }, 100);</script>";
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
