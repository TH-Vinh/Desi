<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Phim</title>
    <link rel="stylesheet" href="../css/themadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body>
    <?php
    require "../Admin/connect.php";
    // Kiểm tra xem có giá trị mã phim được gửi từ trang trước không
    if(isset($_GET['maanh'])) {
        $maanh = $_GET['maanh'];

        // Truy vấn để lấy thông tin phim cần sửa
        $sql = "SELECT * FROM anh_banner WHERE maanh='$maanh'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <h2>Sửa Thông Tin Ảnh Banner</h2>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                <!-- Trường ẩn chứa mã phim -->
                <input type="hidden" name="maanh" value="<?php echo $row['maanh']; ?>">

                <!-- Các trường thông tin để sửa -->
                <label for="anh">Link Ảnh:</label>
                <input type="file" id="anh" name="anh" value="  <?php echo  $row['anh'] ;?>"><br><br>
                <label for="tenanh">Tên Ảnh:</label>
                <input type="text" id="tenanh" name="tenanh" value="<?php echo $row['tenanh']; ?>"><br><br>
                <input type="submit" value="Cập Nhật">
            </form>
    <?php
        } else {
            echo "Không tìm thấy thông tin phim.";
        }
    }
    ?>
<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $maanh = $_POST["maanh"];
    $anh = $_POST["anh"];
    $tenanh = $_POST["tenanh"];
  

    $sql = "UPDATE anh_banner SET  anh='$anh', tenanh='$tenanh' WHERE maanh = '$maanh'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật thông tin ảnh thành công.'); setTimeout(function(){ window.location.href = '../Admin/banner_admin.php'; },100);</script>";
        
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

</body>
</html>
