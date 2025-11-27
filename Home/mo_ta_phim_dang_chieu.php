<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mô tả</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/mo_ta_phim.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" href="../img/logo.png">
</head>
<body>
    <div class="container">
    <header>
    <?php require("../Home/header.php") ?>
    </header>
<?php           
               if(isset($_GET['maphim'])) {
                 $maphim = $_GET['maphim'];
                
                require "../Admin/connect.php"; 
                $sql = "SELECT * FROM phim_dang_chieu where maphim='$maphim'" ;
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo '<table class="table_container">';
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<th>';
                        echo '<img class="table_container_img" src="../img/' . $row["anh"] . '" alt="Ảnh phim">';
                        echo '</th>';
                        echo '<th class="table_container_title">';
                        echo '<div>';
                        echo '<h1><u>' . $row["Tenphim"] . '</u></h1>';
                        echo '<h3>' . $row["ten"] . '<br>' . $row["theloai"] . '</h3>';
                        echo '<button class="trailer-button"><h3><i class="fa-solid fa-play"></i> TRAILER</h3></button>';
                        echo '<div class="video-container" style="display:none;">';
                        echo '<div class="video-wrapper">';
                        echo '<span class="close-button">&times;</span>';
                        echo "<iframe width='753' height='423' src='https://www.youtube.com/embed/" . $row["trailer"] . "' title='" . $row["mota"] . "' frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' referrerpolicy='strict-origin-when-cross-origin' allowfullscreen></iframe>";
                        echo '</div>';
                        echo '</div>';
                        echo '<div>';
                        echo '<br>';
                        echo '<h3><a class="table_container_title1">ĐẠO DIỄN</a> : ' . $row["daodien"] . '</h3>';
                        echo '<h3><a class="table_container_title1">NGÀY CHIẾU</a> : ' . $row["ngayphathanh"] . '</h3>';
                        echo '<h3><a class="table_container_title1">DIỄN VIÊN</a> : ' . $row["dienvien"] . '</h3>';
                        echo '<h3><a class="table_container_title1">THỜI LƯỢNG</a> : ' . $row["thoiluong"] . '</h3>';
                        echo '</div>';
                        echo '</tr>';
                        echo '<tr>';
                        echo '<td>';
                        echo '</td>';
                        echo '<td>';
                        echo '<h2 class="table_title_describe"><a>MÔ TẢ</a></h2>';
                        echo '<div class="table_div">';
                        echo '<div>';
                        echo '<h3>' . $row["mota2"] . '</h3>';
                        echo '</div>';
                        echo '<div class="table_container_content">';
                        echo '<div class="table_title_name">';
                        echo '<h1>DESI Quy Nhơn</h1>';
                        echo '<h3>312 Phan Bội Châu, Thành phố Quy Nhơn, tỉnh Bình Định</h3>';
                        echo '</div>';
                        echo '<div class="table_update">';
                        echo '<p class="table_bookingDate"><span id="bookingDate"></span></p>';
                        echo '<script>';
                        echo 'function updateBookingDate() {';
                        echo 'var bookingDateElement = document.getElementById("bookingDate");';
                        echo 'var currentDate = new Date();';
                        echo 'var bookingDate = new Date();';
                        echo 'bookingDate.setDate(currentDate.getDate());';
                        echo 'var day = bookingDate.getDate();';
                        echo 'var month = bookingDate.getMonth() + 1;';
                        echo 'var year = bookingDate.getFullYear();';
                        echo 'bookingDateElement.textContent = day + "/" + month + "/" + year;';
                        echo '}';
                        echo 'updateBookingDate();';
                        echo '</script>';
                        date_default_timezone_set('Asia/Ho_Chi_Minh'); 
                        $current_time = date("H:i"); 
                        $ngay_chieu = date("Y-m-d"); 
                        $khung_gio_arr = explode(",", $row["khung_gio"]);
                        
                        foreach ($khung_gio_arr as $time) {
                            $show_time = strtotime("$ngay_chieu $time"); 
                            if ($current_time < date("H:i", $show_time)) {
                                echo '<a href="../Home/TrangdatVe.php?maphim=' . $row["maphim"] . '&time=' . $time . '"><span class="time">' . $time . '</span></a>';
                            } else {
                                echo '<a href="#" class="disabled"><span class="disabled">' . $time . '</span></a>';
                            }
                        }
                        
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                } else {
                    echo "Không có dữ liệu";
                }
                } else {
                    echo "<div class='show'>";
                    echo "không có phim này!";
                    echo '</div>';
                }
                
                ?>
                <script>
            document.addEventListener("DOMContentLoaded", function() {
                var trailerButtons = document.querySelectorAll('.trailer-button');
                var closeButton = document.querySelectorAll('.close-button');
                var currentIframe = null; // Biến lưu trữ iframe hiện tại

                // Khi nhấp vào nút "Xem Trailer"
                trailerButtons.forEach(function(button, index) {
                    button.addEventListener('click', function() {
                        var videoContainer = this.parentNode.querySelector('.video-container');
                        videoContainer.style.display = 'block'; // Hiển thị video container tương ứng

                        // Lưu trữ iframe hiện tại
                        currentIframe = videoContainer.querySelector('iframe');
                    });
                });
                // Khi nhấp vào nút đóng
                closeButton.forEach(function(button) {
                    button.addEventListener('click', function() {
                        var videoContainer = this.parentNode.parentNode;
                        videoContainer.style.display = 'none'; // Ẩn video container khi nhấp vào nút đóng
                        // Dừng video
                        if (currentIframe) {
                            currentIframe.contentWindow.postMessage('{"event":"command","func":"stopVideo","args":""}', '*');
                        }
                        // Tải lại trang
                        window.location.reload();
                    });
                });
            });
        </script>

<!-----------------------------------------phần khánh---------------------------------------------------->
       <?php require("../Home/footer.php") ?>

    </body>
    
    </html>