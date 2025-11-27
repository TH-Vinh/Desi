<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "web_phim";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}

$selected_phim = isset($_POST['select_phim']) ? $_POST['select_phim'] : '';
$selected_ngay_xem = isset($_POST['select_ngay_xem']) ? $_POST['select_ngay_xem'] : '';
$selected_suat_chieu = isset($_POST['select_suat_chieu']) ? $_POST['select_suat_chieu'] : '';

// Lấy danh sách phim
$result_phim = $conn->query("SELECT DISTINCT tenphim, maphim FROM suatChieu")->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách ngày chiếu dựa trên phim đã chọn
$result_ngay_xem = [];
if (!empty($selected_phim)) {
    $stmt = $conn->prepare("SELECT DISTINCT ngaychieu FROM suatChieu WHERE tenphim = ?");
    $stmt->execute([$selected_phim]);
    $result_ngay_xem = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy danh sách suất chiếu dựa trên phim và ngày chiếu đã chọn
$result_suat_chieu = [];
if (!empty($selected_phim) && !empty($selected_ngay_xem)) {
    $stmt = $conn->prepare("SELECT giochieu FROM suatChieu WHERE tenphim = ? AND ngaychieu = ?");
    $stmt->execute([$selected_phim, $selected_ngay_xem]);
    $suat_chieu_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($suat_chieu_data as $data) {
        $giochieu_list = explode(",", $data['giochieu']);
        foreach ($giochieu_list as $giochieu) {
            $result_suat_chieu[] = trim($giochieu);
        }
    }
}

// Xử lý khi nút submit được nhấn
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $maphim = '';
    foreach ($result_phim as $phim) {
        if ($phim['tenphim'] == $selected_phim) {
            $maphim = $phim['maphim'];
            break;
        }
    }
    $giochieu = $selected_suat_chieu;

    if (!empty($maphim) && !empty($giochieu)) {
        header("Location: TrangdatVe.php?maphim=$maphim&time=$giochieu");
        exit();
    }
}

// Tạo một mảng kết hợp giữa tên phim và mã phim
$phimMaPhimMapping = [];
foreach ($result_phim as $phim) {
    $phimMaPhimMapping[] = array(
        'tenphim' => $phim['tenphim'],
        'maphim' => $phim['maphim']
    );
}
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .submitButton {
            text-align: left;
            padding: 11px;
            width: 280px;
            background-color: white;
            font-size: 18px;
            margin-bottom: 60px;
            margin-top: 20px;
        }
        .color {
            background-color: #4f5b66;
        }
        .img {
            display: inline-block;
            width: 250px;
            height: 150px;
            margin-right: 120px;
            /* Khoảng cách giữa hình ảnh và các lựa chọn */
        }
        select {
            display: inline-block;
            width: 280px;
            height: 40px;
            font-size: 18px;
            margin-bottom: 20px;
            margin-top: 20px;
            margin-right: 100px;
        }
    </style>
</head>
<body>
<table class="color">
    <td>
        <img src="../img/book-bg.png" alt="Hình ảnh" class="img">
    <td>
    <td>
    <div class="select-group">
    <form id="bookingForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <select name="select_phim" onchange="this.form.submit()">
            <option value="">Chọn Phim</option>
            <?php foreach($result_phim as $phim) : ?>
                <option value="<?php echo $phim['tenphim']; ?>" <?php echo ($phim['tenphim'] == $selected_phim) ? 'selected' : ''; ?>>
                    <?php echo $phim['tenphim']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="select_ngay_xem" onchange="this.form.submit()">
            <option value="">Chọn Ngày Xem</option>
            <?php if(!empty($result_ngay_xem)): ?>
                <?php foreach($result_ngay_xem as $ngay_chieu): ?>
                    <option value="<?php echo $ngay_chieu['ngaychieu']; ?>" <?php echo ($ngay_chieu['ngaychieu'] == $selected_ngay_xem) ? 'selected' : ''; ?>>
                        <?php echo $ngay_chieu['ngaychieu']; ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        </div>
    </td>  
    <td>
        <br>
        <br>
        <div class="select-group">
        <select name="select_suat_chieu">
            <option value="">Chọn Suất Chiếu</option>
            <?php if(!empty($result_suat_chieu)): ?>
                <?php foreach($result_suat_chieu as $suat_chieu): ?>
                    <option value="<?php echo $suat_chieu; ?>" <?php echo ($suat_chieu == $selected_suat_chieu) ? 'selected' : ''; ?>>
                        <?php echo $suat_chieu; ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <section name="select_button">
        <button type="button" class="submitButton" onclick="goBook()">Đặt Vé</button>
        </section>
        </div>
    </td>
    </table>
    </form>

<script>
    function goBook() {
        // Lấy giá trị đã chọn từ dropdown
        var selectedPhim = document.getElementsByName("select_phim")[0].value;
        var selectedNgayXem = document.getElementsByName("select_ngay_xem")[0].value;
        var selectedSuatChieu = document.getElementsByName("select_suat_chieu")[0].value;

        // Kiểm tra xem các giá trị đã chọn có rỗng không
        if (selectedPhim && selectedNgayXem && selectedSuatChieu) {
            // Lấy maphim từ giá trị đã chọn
            var maphim = getMaPhim(selectedPhim);

            // Kiểm tra xem maphim có giá trị không
            if (maphim) {
                // Chuyển hướng đến trang TrangdatVe.php với các tham số maphim và time
                window.location.href = "TrangdatVe.php?maphim=" + maphim + "&time=" + selectedSuatChieu;
            } else {
                alert("Không tìm thấy mã phim cho phim đã chọn.");
            }
        } else {
            alert("Vui lòng chọn phim, ngày xem và suất chiếu trước khi đặt vé.");
        }
    }

    // Hàm để lấy maphim dựa trên tenphim
    function getMaPhim(selectedPhim) {
        // Lặp qua mảng chứa các phim và mã phim
        var phimMaPhimMapping = <?php echo json_encode($phimMaPhimMapping); ?>;

        // Tìm kiếm mã phim dựa trên tenphim
        for (var i = 0; i < phimMaPhimMapping.length; i++) {
            if (phimMaPhimMapping[i].tenphim === selectedPhim) {
                return phimMaPhimMapping[i].maphim;
            }
        }
        return null; // Trả về null nếu không tìm thấy
    }
</script>
</body>
</html>
