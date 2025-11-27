<?php
    require "../Admin/connect.php";

// Kiểm tra xem request method là GET và có chứa mã phim không
if(isset($_GET['masuatchieu'])) {
    $masuatchieu = $_GET['masuatchieu'];

    // Câu lệnh SQL để xóa phim có mã phim tương ứng
    $sql = "DELETE FROM suatchieu WHERE masuatchieu='$masuatchieu'";

    // Thực hiện truy vấn SQL để xóa phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Xóa suất chiếu thành công.'); setTimeout(function(){ window.location.href = '../Admin/suat_chieu.php'; }, 100);</script>";
        // Sau khi xóa, chuyển hướng người dùng đến trang xóa phim hoặc trang chính khác nếu cần
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
