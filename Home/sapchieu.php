<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phim sắp chiếu Desi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/dangchieu.css">
    <link rel="stylesheet" href="../css/footer.css">

    <link rel="icon" type="image/png" href="../img/logo.png" />
</head>
<body>
    <div class="container">
        <header>
            <!--------------------------------------- phần trân -------------------------------------------------->
            <?php  require("../Home/header.php") ?>
        </header>
        <!--------------------------------------------------------------------------------------------------->
        <section class="phim-dang-chieu">
            <div>
            <?php  
            require "../Admin/connect.php"; 
            $sql = "SELECT * FROM sap_chieu";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo '<ul>';
                while($row = $result->fetch_assoc()) {
                    echo '<li>';
                    echo "<a href='../Home/mo_ta_sap_chieu.php?maphim=" . $row["maphim"] . "'>";
                    echo "<img src='../img/" . $row["anh"] . "' alt='Hình ảnh phim'>";
                    echo '</a>';
                    echo "<h2>" . $row["tenphim"] . "</h2>";
                    echo "<p>".$row["loai"]."</p>";
                    echo "<a href='../Home/mo_ta_sap_chieu.php?maphim=" . $row["maphim"] . "'>";
                    echo '<h3><i class="fa-solid fa-ticket"></i> Đặt vé</h3>';
                    echo '</a>';
                    echo "<p><i class='fa-regular fa-calendar'></i> Khởi chiếu:" .$row["khoichieu"]."</p>";
                    echo '<button class="trailer-button"><h3><i class="fa-solid fa-play"></i> Trailer</h3></button>';
                    echo '<div class="video-container">';
                    echo '<div class="video-wrapper">';
                    echo '<span class="close-button">&times;</span>';
                    echo "<iframe width='753' height='423' src='https://www.youtube.com/embed/" . $row["trailer"] . "' title='" . $row["mota"] . "' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' referrerpolicy='strict-origin-when-cross-origin' allowfullscreen></iframe>";
                    echo ' </div>';
                    echo '</div>';
                    echo '</li>';
                }
                echo '</ul>';
            } else {
                echo "Không có dữ liệu";
            }
            ?>
</div>
              
        </section>
        <script src="../js/trailer.js"></script>
        <!------------------------------------------- phần khánh ---------------------------------------------------->
        <?php require("../Home/footer.php")?>
    </div>
</body>

</html>