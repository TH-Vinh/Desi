<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch chiếu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/lichchieuphim.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
    <style>
        .disabled {
            pointer-events: none;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <!--------------------------------------- phần trân -------------------------------------------------->
            <?php  require("../Home/header.php") ?>
        </header>

        <!-------------------------------------------------body------------------------------------------------------------------>
        <section class="container-1">
            <div class="cinema-info">
                <h1>DESI QUY NHƠN</h1>
                <p>0256 2227777 - 0378459621</p>
                <p>312 Phan Bội Châu, Thành phố Quy Nhơn, tỉnh Bình Định</p>
            </div>

            <div class="days">
                <button class="day" id="day1" onclick="updateDate('<?php echo date('d/m/Y'); ?>')"></button>
                <button class="day" id="day2" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+1 day')); ?>')"></button>
                <button class="day" id="day3" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+2 days')); ?>')"></button>
                <button class="day" id="day4" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+3 days')); ?>')"></button>
                <button class="day" id="day5" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+4 days')); ?>')"></button>
                <button class="day" id="day6" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+5 days')); ?>')"></button>
                <button class="day" id="day7" onclick="updateDate('<?php echo date('d/m/Y', strtotime('+6 days')); ?>')"></button>

                <form id="dateForm" action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                    <input type="hidden" id="ngay_chieu" name="ngay_chieu" value="">
                </form>
            </div>
            <script src="../js/cap_nhap_ngay_lich_chieu.js"></script>
            <?php
            
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $ngay_chieu = $_POST['ngay_chieu'];
                    require "../Admin/connect.php";            
                    $sql = "SELECT * FROM lich_chieu where ngay_chieu ='$ngay_chieu';" ;
                    $result = $conn->query($sql);
              
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $maphim = $row["maphim"];
                            $Tenphim = $row["Tenphim"];
                            $anh = $row["anh"];
                            $Dienvien = $row["Dienvien"];
                            $Daodien = $row["Daodien"];
                            $Theloai = $row["Theloai"];
                            $khung_gio = $row["khung_gio"];

                            echo "<div class='movie'>";
                            echo "<a href='#'><img src='../img/$anh' alt='Movie Poster' class='movie-poster'></a>";
                            echo "<div class='movie-details'>";
                            echo "<div class='movie-info'>";
                            echo "<h3>$Tenphim</h3>"; 
                            echo "<p>Thể loại: $Theloai</p>";
                            echo "<p>Diễn viên: $Dienvien</p>";
                            echo "<p>Đạo diễn: $Daodien</p>";
                            echo "</div>";
                            echo "<div class='showtimes'>";   
                            date_default_timezone_set('Asia/Ho_Chi_Minh');       
                            $khung_gio_arr = explode(",", $khung_gio);
                            foreach ($khung_gio_arr as $time) {
                                $current_time = date("H:i"); 
                                $show_time = strtotime("$ngay_chieu $time");
                                if ($current_time < $time) {
                                    echo "<a href='../Home/TrangdatVe.php?maphim=$maphim&time=$time'>$time</a>";
                                } else {
                                    echo "<a class='disabled'>$time</a>";
                                }
                            }
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "Không có lịch phim mới!";
                    }
                    $conn->close();
                } else {
                    echo "Vui lòng chọn ngày cần tìm!";
                }
            ?>
        </section>
        <!---------------------------------------------------khánh------------------------------------------------------------------->
        <?php require("../Home/footer.php")?>
    </div>
</body>

</html>
