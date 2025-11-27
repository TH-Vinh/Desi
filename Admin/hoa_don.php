<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn của người dùng</title>
    <link rel="stylesheet" href="../css/hoa_don_admin.css">
    <link rel="icon" href="../img/anh_admin.png">
</head>
<body>
   </form>
    <h2>Hóa Đơn Của của người dùng: <?php
      $username ="";
      if(isset($_GET['username'])) {
         $username = $_GET['username'];} echo $username ?></h2>
    <form method="post" action="">
        <input type="text" name="search" placeholder="Tìm kiếm hóa đơn...">
        <input type="submit" value="Tìm Kiếm">
    </form>
<?php
require("../Admin/connect.php");
  $username ="";
 if(isset($_GET['username'])) {
    $username = $_GET['username'];}
   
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
                <td>".$row_i['tong_tien']." VNĐ</td>
                <td>".$row_i['trangthai']."</td>
            </tr>";
        $i++;
    }
    echo "</table>";
} else {
    echo "<div class='no-invoices'>Không tìm thấy hóa đơn nào.</div>";
}

$conn->close();

?>  
</body>
</html>

   