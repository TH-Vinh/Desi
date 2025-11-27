<?php
require "../Admin/connect.php";

// Lấy từ khóa tìm kiếm từ query string
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Truy vấn SQL để tìm kiếm phim theo tên
if (!empty($search)) {
    $sql = "SELECT maphim, mota, anh, Tenphim, theloai, ngayphathanh, trailer FROM phim_dang_chieu WHERE Tenphim LIKE '%$search%' 
            UNION 
            SELECT maphim, mota, anh, tenphim, loai AS theloai, khoichieu AS ngayphathanh, trailer FROM sap_chieu WHERE tenphim LIKE '%$search%'";
} else {
    $sql = "SELECT maphim, mota, anh, Tenphim, theloai, ngayphathanh, trailer FROM phim_dang_chieu
            UNION 
            SELECT maphim, mota, anh, tenphim, loai AS theloai, khoichieu AS ngayphathanh, trailer FROM sap_chieu";
}
$result = $conn->query($sql);
if (!$result) {
    die('Invalid query: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả tìm kiếm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/dangchieu.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
</head>
<body>
    <div class="container">
        <header>
            <?php require("../Home/header.php"); ?>
        </header>
        <section class="phim-dang-chieu">
            <div class="search-result">
                <?php
                if ($result->num_rows > 0) {
                    echo '<ul>';
                    while($row = $result->fetch_assoc()) {
                        echo '<li>';
                        echo "<a href='../Home/mo_ta_phim_dang_chieu.php?maphim=" . $row["maphim"] . "'>";
                        echo "<img src='../img/" . $row["anh"] . "' alt='Hình ảnh phim'>";
                        echo '</a>';
                        echo "<h2>" . $row["Tenphim"] . "</h2>";
                        echo "<p>".$row["theloai"]."</p>";
                        echo '<a href="../Home/TrangdatVe.php">';
                        echo '<h3><i class="fa-solid fa-ticket"></i> Đặt vé</h3>';
                        echo '</a>';
                        echo "<p><i class='fa-regular fa-calendar'></i> Khởi chiếu:" .$row["ngayphathanh"]."</p>";
                        if (!empty($row["trailer"])) {
                            echo '<button class="trailer-button"><h3><i class="fa-solid fa-play"></i> Trailer</h3></button>';
                            echo '<div class="video-container">';
                            echo '<div class="video-wrapper">';
                            echo '<span class="close-button">&times;</span>';
                            echo "<iframe width='753' height='423' src='https://www.youtube.com/embed/" . $row["trailer"] . "' title='" . $row["mota"] . "' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' referrerpolicy='strict-origin-when-cross-origin' allowfullscreen></iframe>";
                            echo '</div>';
                            echo '</div>';
                        }
                        echo '</li>';
                    }
                    echo '</ul>';
                } else {
                    echo "Không có dữ liệu";
                }
                ?>
            </div>
        <script src="../js/trailer.js"></script>
        </section>
        <footer>
            <?php require("../Home/footer.php"); ?>
        </footer>
    </div>

</body>
</html>
