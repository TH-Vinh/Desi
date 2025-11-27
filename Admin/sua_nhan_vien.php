<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Thông Tin Nhân Viên</title>
    <link rel="stylesheet" href="../css/themadmin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body>
    <?php
        require "../Admin/connect.php";
    // Kiểm tra xem có giá trị mã phim được gửi từ trang trước không
    if(isset($_GET['manv'])) {
        $manv = $_GET['manv'];

        // Truy vấn để lấy thông tin phim cần sửa
        $sql = "SELECT * FROM nhan_vien WHERE manv='$manv'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <h2>Sửa Thông Tin Nhân Viên</h2>
            <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                <!-- Trường ẩn chứa mã phim -->
                <input type="hidden" name="manv" value="<?php echo $row['manv']; ?>">

                <!-- Các trường thông tin để sửa -->
                <label for="tennv">Tên Nhân Viên:</label>
                <input type="text" id="tennv" name="tennv" value="<?php echo $row['tennv']; ?>"><br><br>
              
                <label for="gioitinh">Giới Tính:</label>
                <input type="text" id="gioitinh" name="gioitinh" value="  <?php echo  $row['gioitinh'] ;?>"><br><br>

                <label for="ngaysinh">Ngày Sinh:</label>
                <input type="date" id="ngaysinh" name="ngaysinh" value="<?php echo $row['ngaysinh']; ?>"><br><br>

                <label for="diachi">Địa Chỉ:</label>
                <input type="text" id="diachi" name="diachi" value="<?php echo $row['diachi']; ?>"><br><br>

                <label for="chucvu">Chức Vụ:</label>
                <input type="text" id="chucvu" name="chucvu" value="<?php echo $row['chucvu']; ?>"><br><br>

                <input type="submit" value="Cập Nhật">
            </form>
    <?php
        } else {
            echo "Không tìm thấy thông tin nhân viên.";
        }
    }
    ?>
<?php
// Kiểm tra xem request method là POST hay không
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy các giá trị được gửi từ form sửa phim
    $manv = $_POST["manv"];
    $tennv = $_POST["tennv"];
    $gioitinh = $_POST["gioitinh"];
    $ngaysinh = $_POST["ngaysinh"];
    $diachi = $_POST["diachi"];
    $chucvu = $_POST["chucvu"];

    // Cập nhật thông tin của phim trong database
    $sql = "UPDATE nhan_vien SET tennv='$tennv', gioitinh='$gioitinh', ngaysinh='$ngaysinh', diachi='$diachi', chucvu='$chucvu' WHERE manv='$manv'";

    // Thực hiện truy vấn SQL để cập nhật thông tin phim
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật thông tin nhân viên thành công.'); setTimeout(function(){ window.location.href = '../Admin/Index.php'; }, 100);</script>";
        
        exit;
    } else {
        echo "Lỗi: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

</body>
</html>
