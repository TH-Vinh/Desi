<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh mã</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/Trangdangnhap.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
</head>
<body>
    <div class="container">
        <header>
            <?php require("../Home/header.php"); 
     
            ?>
        </header>
        <section class="container-r">
            <div class="container-register">
                <form action="../Home/xu_ly_xac_nhan.php" method="post" class="form-grid">
                    <h2 class="register-title"> NHẬP MÃ XÁC NHẬN </h2>
                    <div class="input-container">
                        <input class="input" type="text" name="verification_code" id="verification_code" required />
                        <label for="verification_code" class="label">Nhập mã xác nhận</label>
                    </div>
                    <p><button type="submit" name="btn-verify">Gửi</button></p>
                </form>
            </div>
        </section>
        <footer>
            <?php require("../Home/footer.php"); ?>
        </footer>
    </div>
</body>
</html>

