<?php
    require "../Admin/connect.php";

// Kiểm tra xem request method là GET và có chứa mã phim không
if(isset($_GET['maanh'])) {
    $maanh = $_GET['maanh'];

    // Câu lệnh SQL để xóa phim có mã phim tương ứng
    $sql = "DELETE FROM anh_banner WHERE maanh='$maanh'";

    // Thực hiện truy vấn SQL để xóa phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Xóa ảnh thành công.'); setTimeout(function(){ window.location.href = '../Admin/banner_admin.php'; }, 100);</script>";
        // Sau khi xóa, chuyển hướng người dùng đến trang xóa phim hoặc trang chính khác nếu cần
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
