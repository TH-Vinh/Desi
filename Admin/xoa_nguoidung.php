<?php
    require "../Admin/connect.php";
if(isset($_GET['username'])) {
    $username = $_GET['username'];

    // Câu lệnh SQL để xóa phim có mã phim tương ứng
    $sql = "DELETE FROM dang_ky WHERE username='$username'";

    // Thực hiện truy vấn SQL để xóa phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Xóa người dùng thành công.'); setTimeout(function(){ window.location.href = '../Admin/nguoidungAdmin.php'; }, 100);</script>";
        // Sau khi xóa, chuyển hướng người dùng đến trang xóa phim hoặc trang chính khác nếu cần
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
