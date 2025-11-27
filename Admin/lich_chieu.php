<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Chiếu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/phim_dang_chieu.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body> 
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    QUẢN LÝ LỊCH CHIẾU
                </h3>
            </div>
        </div>
        <?php  require("../Admin/header_admin.php") ?>
        <div class="content-container">
            <div class="clock"><i class="fa-regular fa-clock"></i></div>
            <div id="DateTime" class="date"> 
                <script src="../js/gio.js"></script> 
            </div>
        </div>
        <script src="../js/menuAdmin.js"></script> 
        <div class="name-home">
            <h3><i class="fa-solid fa-wrench"></i> THÔNG TIN LỊCH CHIẾU</h3>
            <form action="" method="GET">
                <input class="search" type="text" name="keyword" placeholder=" Nhập tên phim cần tìm...">
                <button class="btn" id="searchButton" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        <div class="them"> <button onclick="window.location.href='../Admin/them_lich_chieu.php'"><i class="fa-solid fa-plus"></i> Thêm Phim</button></div>
        <?php
            require "../Admin/connect.php";
            // Số lượng dòng mỗi trang
            $rows_per_page = 5;
            // Trang hiện tại
            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
            // Tính toán OFFSET
            $offset = ($current_page - 1) * $rows_per_page;
            // Từ khóa tìm kiếm
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
            // Truy vấn SQL để lấy dữ liệu phim cho trang hiện tại với điều kiện LIMIT và tìm kiếm
            if (!empty($keyword)) {
                $search_sql = "AND (maphim LIKE '%$keyword%' OR ngay_chieu LIKE '%$keyword%' OR Tenphim LIKE '%$keyword%' OR Dienvien LIKE '%$keyword%' OR Daodien LIKE '%$keyword%')";
            } else {
                $search_sql = '';
            }

            $sql = "SELECT * FROM lich_chieu WHERE 1 $search_sql LIMIT $offset, $rows_per_page";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                     echo "<table border='1'>";
                    echo "<tr><th>Mã Chiếu</th><th>Ngày Chiếu</th><th>Mã Phim</th><th>Tên Phim</th><th>Hình ảnh</th><th>Thể Loại</th><th>Đạo Diễn</th><th>Diễn Viên</th><th>Giờ Chiếu</th><th>Hành động</th></tr>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th>" . $row["ma_chieu"] . "</th>";
                        echo "<th>" . $row["ngay_chieu"] . "</th>";
                        echo "<th>" . $row["maphim"] . "</th>";
                        echo "<th>" . $row["Tenphim"] . "</th>";
                        echo "<th><img src='../img/" . $row["anh"] . "' alt='Hình ảnh phim'></th>";
                        echo "<th>" . $row["Theloai"] . "</th>";
                        echo "<th>" . $row["Daodien"] . "</th>";
                        echo "<th>" . $row["Dienvien"] . "</th>";
                        echo "<th>" . str_replace(",", "<br>", $row["khung_gio"]) . "</th>";
                        echo "<th><a href='../Admin/sua_lich_chieu.php?maphim=" . $row["maphim"] . "'> <i class='fa-solid fa-screwdriver-wrench'> </i> </a>
                        <a href='../Admin/xoa_lich_chieu.php?maphim=" . $row["maphim"] . "'onclick='return confirm(\"Bạn có chắc chắn muốn xóa lịch chiếu này?\");'> <i class='fa-solid fa-trash'> </i> </a>
                       </th>"; 
                        echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "Không có dữ liệu";
            }

            // Đếm tổng số trang
            $total_rows_sql = "SELECT COUNT(*) AS total FROM lich_chieu WHERE 1 $search_sql";
            $total_rows_result = $conn->query($total_rows_sql);
            $total_rows = $total_rows_result->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $rows_per_page);

            // Hiển thị nút phân trang
            echo "<div class='pagination'>";
             for ($i = 1; $i <= $total_pages; $i++) { 
                $class = $i == $current_page ? 'current' : '';
                echo "<a class='$class' href='?page=$i&keyword=$keyword'>$i</a>";
            } 
            echo "</div>";
            $conn->close();
            ?>
         <?php require("../Admin/footer_admin.php") ?>  
    </div>
    
</body>
</html>
