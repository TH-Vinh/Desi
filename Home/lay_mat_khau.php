<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khôi Phục Mật Khẩu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/Trangdangnhap.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
</head>

<body>
    <div class="container">
        <header>
            <?php require("../Home/header.php"); ?>
        </header>
        
        <section class="container-r">
            <div class="container-register">
                <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post" class="form-grid">
                    <h2 class="register-title"> KHÔI PHỤC MẬT KHẨU </h2>
                    <div class="input-container">
                        <input type="text" id="input" name="email" required>
                        <label for="input" class="label">Email/Tên Đăng Nhập </label>
                    </div>
                    <p><button type="submit" name="btn-login"> Gửi </button></p> 
                    <div class="navigation">Có thể quay lại
                        <a href="../Home/trangdangnhap.php">Tại Đây!</a>
                    </div>
                </form>
            </div>
        </section>
        
        <footer>
            <?php require("../Home/footer.php"); ?>
        </footer>
    </div>
</body>

<?php
require "../Admin/connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $sql = "SELECT * FROM dang_ky WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            echo "<script>window.location.href = '../Home/xu_ly_Lay_mk.php?email=" . urlencode($email) . "';</script>";
            exit;
        } else {
            echo "<script>alert('Email không tồn tại.');</script>";
        }
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
$conn->close();
?>
</html>
