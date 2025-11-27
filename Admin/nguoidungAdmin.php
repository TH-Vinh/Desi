<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tài Khoản Người Dùng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body> 
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    QUẢN LÝ NGƯỜI DÙNG 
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
            <h3><i class="fa-brands fa-searchengin"></i> TÌM KIẾM NGƯỜI DÙNG</h3>
            <form action="" method="GET">
                <input class="search" type="text" name="keyword" placeholder=" Nhập tên người dùng cần tìm...">
                <button class="btn" id="searchButton" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        <br>
        <br><br>
        <?php
        session_start();if(isset($_SESSION['adminname'])) { $adminname = $_SESSION['adminname'];} else {
            header("Location: ../Admin/dangnhapadmin.php");
            exit;
        }
            require "../Admin/connect.php";
            // Số lượng dòng mỗi trang
            $rows_per_page = 10;
            // Trang hiện tại
            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
            // Tính toán OFFSET
            $offset = ($current_page - 1) * $rows_per_page;
            // Từ khóa tìm kiếm
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
            // Truy vấn SQL để lấy dữ liệu phim cho trang hiện tại với điều kiện LIMIT và tìm kiếm
            if (!empty($keyword)) {
                $search_sql = "AND (username LIKE '%$keyword%' OR CCCD LIKE '%$keyword%' OR fullname LIKE '%$keyword% 'OR gender LIKE '%$keyword%')";
            } else {
                $search_sql = '';
            }
            $sql = "SELECT * FROM dang_ky WHERE 1 $search_sql LIMIT $offset, $rows_per_page";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                    echo "<table border='1'>";
                    echo "<tr>
                    <th>Username</th>
                    <th>Họ và tên</th>
                    <th>CCCD</th>
                    <th>Giới tính</th>
                    <th>Ngày sinh</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Địa chỉ</th>
                    <th>Hành động</th>
                    </tr>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th>" . $row["username"] . "</th>";
                        echo "<th>". $row["fullname"] ."</th>";
                        echo "<th>" . $row["CCCD"] . "</th>";
                        echo "<th>" . $row["gender"] . "</th>";
                        echo "<th>" . $row["BirthDate"] . "</th>";
                        echo "<th>" . $row["Email"] . "</th>";
                        echo "<th>" . $row["Phone"] . "</th>";
                        echo "<th>" . $row["address"] . "</th>";
                        echo "<th><a href='../Admin/sua_nguoidung.php?username=" . $row["username"] . "'> <i class='fa-solid fa-screwdriver-wrench'></i></a>
                        <a href='../Admin/xoa_nguoidung.php?username=" . $row["username"] . "'onclick='return confirm(\"Bạn có chắc chắn muốn xóa người dùng này?\");'> <i class='fa-solid fa-trash'></i></a>
                        <a href='../Admin/hoa_don.php?username=" . $row["username"] . "'> <i class='fa-solid fa-file-invoice-dollar'></i></a>
                        </th>";
                        echo "</tr>";
                    }
                    echo "</table>";

            } else {
                echo "Không có dữ liệu";
            }

            // Đếm tổng số trang
            $total_rows_sql = "SELECT COUNT(*) AS total FROM dang_ky WHERE 1 $search_sql";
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
