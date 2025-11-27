<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/nut_them_nv.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
</head>
<body>
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    XIN CHÀO! ADMIN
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
        <?php
        session_start();
        if (isset($_SESSION['adminname'])) { 
            $adminname = $_SESSION['adminname'];
        } else {
            header("Location: ../Admin/dangnhapadmin.php");
            exit;
        }
        ?>
        <script src="../js/menuAdmin.js"></script> 
        <div class="name-home">
            <h3><i class="fa-brands fa-searchengin"></i> TÌM KIẾM NHÂN VIÊN</h3>
            <form action="" method="GET">
                <input class="search" type="text" name="keyword" placeholder="Nhập tên nhân viên cần tìm...">
                <button class="btn" id="searchButton" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>   
            </form>
            <button onclick="window.location.href='../Admin/them_nhan_vien.php'"><i class="fa-solid fa-plus"></i> Thêm Nhân Viên</button>
        </div>
        <?php
            require "../Admin/connect.php";
            $rows_per_page = 5;
            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
            $offset = ($current_page - 1) * $rows_per_page;
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
            if (!empty($keyword)) {
                $search_sql = "AND (manv LIKE '%$keyword%' OR tennv LIKE '%$keyword%' OR gioitinh LIKE '%$keyword%' OR chucvu LIKE '%$keyword%')";
            } else {
                $search_sql = '';
            }
            $sql = "SELECT * FROM nhan_vien WHERE 1 $search_sql LIMIT $offset, $rows_per_page";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table border='1'>";
                echo "<tr>
                <th>Mã Nhân Viên</th>
                <th>Tên Nhân Viên</th>
                <th>Giới Tính</th>
                <th>Ngày Sinh</th>
                <th>Địa Chỉ</th>
                <th>Chức Vụ</th>
                <th>Hành Động</th>
                </tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<th>" . $row["manv"] . "</th>";
                    echo "<th>" . $row["tennv"] ."</th>";
                    echo "<th>" . $row["gioitinh"] . "</th>";
                    echo "<th>" . $row["ngaysinh"] . "</th>";
                    echo "<th>" . $row["diachi"] . "</th>";
                    echo "<th>" . $row["chucvu"] . "</th>";
                    echo "<th><a href='../Admin/sua_nhan_vien.php?manv=" . $row["manv"] . "'> <i class='fa-solid fa-screwdriver-wrench'> </i></a>
                    <a href='../Admin/xoa_nhan_vien.php?manv=" . $row["manv"] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa nhân viên này?\");'> <i class='fa-solid fa-trash'> </i></a></th>"; 
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "Không có dữ liệu";
            }
       
            $total_rows_sql = "SELECT COUNT(*) AS total FROM nhan_vien WHERE 1 $search_sql";
            $total_rows_result = $conn->query($total_rows_sql);
            $total_rows = $total_rows_result->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $rows_per_page);
            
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
