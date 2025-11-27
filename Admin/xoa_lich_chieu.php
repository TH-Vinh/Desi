<?php
    require "../Admin/connect.php";

if(isset($_GET['maphim'])) {
    $maphim = $_GET['maphim'];

    $sql = "DELETE FROM lich_chieu WHERE maphim='$maphim'";

    if ($conn->query($sql) === TRUE) { 
        echo "<script>alert('Xóa phim thành công.'); setTimeout(function(){ window.location.href = '../Admin/lich_chieu.php'; }, 100);</script>";
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
