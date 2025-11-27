<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Suất Chiếu</title>
    <link rel="stylesheet" href="../css/themadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body>
    <?php
    require "../Admin/connect.php";

    // Kiểm tra xem có giá trị mã suất chiếu được gửi từ trang trước không
    if (isset($_GET['masuatchieu'])) {
        $masuatchieu = $_GET['masuatchieu'];

        // Truy vấn để lấy thông tin suất chiếu cần sửa
        $sql = "SELECT * FROM suatchieu WHERE masuatchieu='$masuatchieu'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <h2>Sửa Thông Tin Suất Chiếu</h2>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                <!-- Trường ẩn chứa mã suất chiếu -->
                <input type="hidden" name="masuatchieu" value="<?php echo $row['masuatchieu']; ?>">

                <!-- Các trường thông tin để sửa -->
                <label for="ngaychieu">Ngày Chiếu:</label>
                <input type="date" id="ngaychieu" name="ngaychieu" value="<?php echo $row['ngaychieu']; ?>"><br><br>
              
                <label for="giochieu">Giờ Chiếu:</label>
                <input type="text" id="giochieu" name="giochieu" value="<?php echo $row['giochieu']; ?>"><br><br>

                <label for="maphim">Mã Phim:</label>
                <input type="text" id="maphim" name="maphim" value="<?php echo $row['maphim']; ?>"><br><br>

                <label for="tenphim">Tên Phim:</label><br>
                <input type="text" id="tenphim" name="tenphim" value="<?php echo $row['tenphim']; ?>"><br><br>
                
                <!-- Nút submit -->
                <input type="submit" value="Cập nhật">
            </form>
    <?php
        } else {
            echo "Không tìm thấy thông tin suất chiếu.";
        }
    } else {
        echo "Không có mã suất chiếu được cung cấp.";
    }
    ?>
    <?php
    // Kiểm tra xem request method là POST hay không
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lấy các giá trị được gửi từ form sửa suất chiếu
        $masuatchieu = $_POST["masuatchieu"];
        $ngaychieu = $_POST["ngaychieu"];
        $giochieu = $_POST["giochieu"];
        $maphim = $_POST["maphim"];
        $tenphim = $_POST["tenphim"];
        
        // Cập nhật thông tin của suất chiếu trong database
        $sql = "UPDATE suatchieu SET ngaychieu='$ngaychieu', giochieu='$giochieu', maphim='$maphim', tenphim='$tenphim' WHERE masuatchieu='$masuatchieu'";

        // Thực hiện truy vấn SQL để cập nhật thông tin suất chiếu
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Cập nhật thông tin suất chiếu thành công.'); setTimeout(function(){ window.location.href = '../Admin/suat_chieu.php'; }, 100);</script>";
        } else {
            echo "Lỗi: " . $sql . "<br>" . $conn->error;
        }
    }

    $conn->close();
    ?>
</body>
</html>
