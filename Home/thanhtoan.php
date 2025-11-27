<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanhtoan.Desi.vn</title>
    <link rel="stylesheet" href="../css/thanh_toan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
    <link rel="stylesheet" href="../css/footer.css">
</head>
<body>
    <div class="container">
        <header>
            <?php require("../Home/header.php") ?>
        </header>

        <main>
            <h2>BƯỚC 2: Thanh Toán</h2>
            <?php
            require "../Admin/connect.php"; 
            $time = "";
            $maghe = "";
            $tongtien = "";
            $tenphim="";
            // Lấy dữ liệu gửi từ trang HTML
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $maghe = $_POST["selectedSeats"];
                $tongtien = $_POST["totalPrice"];
                $time = $_GET['time'];
                $_SESSION['maghe'] = $maghe;
                $_SESSION['tongtien'] = $tongtien;
                $_SESSION['time'] = $time;
                $_SESSION['maphim'] = $_GET["maphim"];
            }
            
            echo '<form id="paymentForm" method="post" action="../atm/atm_momo.php?maghe='.$maghe.'">';
            echo '<label for="amount">Tổng Tiền: ';
            echo number_format($tongtien); 
            echo "VNĐ";
            echo '</label>';
            echo '<input type="hidden" name="amount" value="'.$tongtien.'">';

            echo '<label for="movie">Phim: ';
                                require("../Admin/connect.php");
                                if (isset($_GET["maphim"])) {
                                    $maphim = $_GET["maphim"];
                                    $sql = "SELECT Tenphim FROM phim_dang_chieu WHERE maphim ='$maphim'";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo $row["Tenphim"];
                                                $tenphim=$row["Tenphim"];
                                        }
                                    }
                                    
                                }
            echo '</label>';
            echo '<input type="hidden" name="movie" value="'.$maphim .'">';

            echo '<label for="show_time">Giờ Chiếu: '.$time.'</label>';
            echo '<input type="hidden" name="show_time" value="'.$time.'">';

            echo '<label for="seat_location">Mã Ghế: '.$maghe.'</label>';
            echo '<input type="hidden" name="seat_location" value="'.$maghe.'">';
            echo '<label for="httt">Hình Thức Thanh Toán</label>';
            echo '<label for="momo">MOMO<input type="radio" id="MOMO" name="httt" value="momo" checked></label>';
            echo '<button type="submit">Thanh Toán Ngay</button>';
            echo '</form>';
            echo '</main>';
            
            if(isset($_SESSION['username'])) {
            }else{
                header("Location: ../Home/trangdangnhap.php?");
            }
?>
        <?php require("../Home/footer.php"); ?>
    </div>
</body>
</html>
