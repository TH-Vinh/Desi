<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phim Đang Chiếu</title>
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
                    QUẢN LÝ SUẤT CHIẾU
                </h3>
            </div>
        </div>
        <?php require("../Admin/header_admin.php") ?>
        <div class="content-container">
            <div class="clock"><i class="fa-regular fa-clock"></i></div>
            <div id="DateTime" class="date"> 
                <script src="../js/gio.js"></script> 
            </div>
        </div>
        <script src="../js/menuAdmin.js"></script> 
        <div class="name-home">
            <h3><i class="fa-solid fa-wrench"></i> THÔNG TIN SUẤT CHIẾU</h3>
            <form action="" method="GET">
                <input class="search" type="text" name="keyword" placeholder=" Nhập tên phim cần tìm...">
                <button class="btn" id="searchButton" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        <div class="them"> <button onclick="window.location.href='../Admin/them_suat_chieu.php'"><i class="fa-solid fa-plus"></i> Thêm Suất Chiếu</button></div>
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
                $search_sql = "AND (masuatchieu LIKE '%$keyword%' OR maphim LIKE '%$keyword%' OR tenphim LIKE '%$keyword%')";
            } else {
                $search_sql = '';
            }

            $sql = "SELECT * FROM suatchieu WHERE 1 $search_sql LIMIT $offset, $rows_per_page";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                    echo "<table border='1'>";
                    echo "<tr><th>Mã suất chiếu</th><th>Ngày chiếu</th><th>Giờ chiếu</th><th>Mã phim</th><th>Tên phim</th>
                    <th>Hành động</th></tr>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th>" . $row["masuatchieu"] . "</th>";
                        echo "<th>" . $row["ngaychieu"] . "</th>";
                        echo "<th>" . $row["giochieu"] . "</th>";
                        echo "<th>" . $row["maphim"] . "</th>";
                        echo "<th>" . $row["tenphim"] . "</th>";
                        echo "<th><a href='../Admin/sua_suat_chieu.php?masuatchieu=" . $row["masuatchieu"] . "'> <i class='fa-solid fa-screwdriver-wrench'> </i> </a>
                        <a href='../Admin/xoa_suat_chieu.php?masuatchieu=" . $row["masuatchieu"] . "'onclick='return confirm(\"Bạn có chắc chắn muốn xóa suất chiếu này?\");'> <i class='fa-solid fa-trash'> </i> </a>
                       </th>"; 
                        echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "Không có dữ liệu";
            }

            // Đếm tổng số trang
            $total_rows_sql = "SELECT COUNT(*) AS total FROM suatchieu WHERE 1 $search_sql";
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

         <script src="../js/search.js"></script>  
        <div class="footer">
         <div class="thanh"></div>
             <div class="link">
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-youtube"></i>
                <i class="fab fa-google"></i>
            </div>
            <div class="link-1">
                2024 CopyRight Phần mềm quản lý phim Desi | Design by Group 6
            </div>
        </div>
    </div>
    
</body>
</html>
