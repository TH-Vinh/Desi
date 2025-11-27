<?php
session_start(); 
require "../Admin/connect.php";

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $sql = "SELECT * FROM dang_ky WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Thông Tin Của Bạn</title>
            <link rel="stylesheet" href="../css/sua_nguoidung.css">
            <link rel="stylesheet" href="../css/nutdangxuat.css">
            <link rel="icon" href="../img/logo.png">
        </head>

        <body>
            <h2>Thông Tin Của Bạn</h2>
            <form action="../Home/xuly_sua_nguoidung.php" method="post">
                <input type="hidden" name="username" value="<?php echo $row['username']; ?>"><br><br>

                <label for="fullname">Họ và Tên:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo $row['fullname']; ?>"><br><br>


                <label for="cccd">CCCD:</label>
                <input type="text" id="cccd" name="cccd" value="<?php echo $row['CCCD']; ?>"><br><br>


                <label for="gender">Giới Tính:</label>
                <input type="text" id="gender" name="gender" value="<?php echo $row['gender']; ?>"><br><br>


                <label for="birthdate">Ngày Sinh:</label>
                <input type="text" id="birthdate" name="birthdate" value="<?php echo $row['BirthDate']; ?>"><br><br>


                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $row['Email']; ?>"><br><br>


                <label for="phone">Số Điện Thoại:</label>
                <input type="text" id="phone" name="phone" value="<?php echo $row['Phone']; ?>"><br><br>
                <label for="address">Địa Chỉ:</label>
                <input type="text" id="address" name="address" value="<?php echo $row['address']; ?>"><br><br>
                <input type="submit" value="Cập Nhật">
                <input type="button" value="Đăng Xuất" onclick="logout()" class="logout-btn">
                <script>
                    function logout() {
                      window.location.href="../Home/logout.php";
                    }
                </script>
            </form>

            <h2>Hóa Đơn Của Bạn</h2>
            <form method="post" action="">
                <input type="text" name="search" placeholder="Tìm kiếm hóa đơn...">
                <input type="submit" value="Tìm Kiếm">
            </form>
<?php
        $search = isset($_POST['search']) ? $_POST['search'] : '';

        $sql_i = "SELECT hoa_don.id, hoa_don.maphim, hoa_don.khung_gio, hoa_don.maghe, hoa_don.username, hoa_don.tong_tien, hoa_don.trangthai,hoa_don.soluong, hoa_don.ngayhoadon, phim_dang_chieu.Tenphim 
                    FROM hoa_don 
                    JOIN phim_dang_chieu ON hoa_don.maphim = phim_dang_chieu.maphim 
                    WHERE hoa_don.username='$username' 
                    AND (hoa_don.maphim LIKE '%$search%' 
                    OR hoa_don.khung_gio LIKE '%$search%' 
                    OR hoa_don.maghe LIKE '%$search%' 
                    OR hoa_don.soluong LIKE '%$search%' 
                    OR hoa_don.tong_tien LIKE '%$search%' 
                    OR phim_dang_chieu.Tenphim LIKE '%$search%')";
        $result_i = $conn->query($sql_i);

        if ($result_i->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>STT</th>
                        <th>Ngày và Giờ</th>
                        <th>Tên Phim</th>
                        <th>Giờ Chiếu</th>
                        <th>Tên Ghế</th>
                        <th>Số Lượng ghế</th>
                        <th>Tổng Tiền</th>
                        <th>Trạng Thái</th>
                    </tr>";
            $i = 1;
            while ($row_i = $result_i->fetch_assoc()) {
                echo "<tr>
                        <td>".$i."</td>
                        <td>".$row_i['ngayhoadon']."</td>
                        <td>".$row_i['Tenphim']."</td>
                        <td>".$row_i['khung_gio']."</td>
                        <td>".$row_i['maghe']."</td>
                        <td>".$row_i['soluong']."</td>
                        <td>".number_format($row_i['tong_tien'])." VNĐ</td>
                        <td>".$row_i['trangthai']."</td>
                    </tr>";
                $i++;
            }
            echo "</table>";
        } else {
            echo "<div class='no-invoices'>Không tìm thấy hóa đơn nào.</div>";
        }
    } else {
        echo "Không tìm thấy người dùng.";
    }
}

$conn->close();
?>
</body>

</html>
