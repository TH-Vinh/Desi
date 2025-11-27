<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Đăng nhập Desi.vn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/Trangdangnhap.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />

</head>

<body>
    <div class="container">
        <header>
            <!--------------------------------------- phần trân -------------------------------------------------->
            <?php  require("../Home/header.php") ?>
        </header>
        <!-------------------------------------------------body------------------------------------------------------------------>
        <section class="container-r">
            <div class="container-register">
                <form action="login.php" method="post" class="form-grid">
                    <h2 class="register-title"> ĐĂNG NHẬP </h2>
                    <div class="input-container">
                        <input type="text" id="input" name="username" required="">
                        <label for="input" class="label"> Email/Tên Đăng Nhập </label>
                        <div class="input-container">
                        </div>
                        <div class="input-container">
                            <input type="password" name="password" id="input" required="">
                            <label for="password" class="label">Mật khẩu</label>
                            <div class="underline"></div>
                        </div>
                        <div id="error-message" style="display: <?php echo isset($_GET['error']) ? 'block' : 'none'; ?>;">
                            <?php
                                 if(isset($_GET['error'])) {
                                     echo '<p style="color: red;">' . $_GET['error'] . '</p>';
                            }
                            ?>
                         </div>
                         <div class="quen-mk">  
                            <a href="../Home/lay_mat_khau.php">Bạn quên mật khẩu!</a>
                            </div>
                        <p><button type="submit" name="btn-login"> Đăng nhập </button></p>
                        
                        <div class="navigation">Có thể đăng ký
                            <a href="../Home/Trangdangky.php">Tại Đây!</a>
                        </div>
                </form>
                </div>
        </section>
      
        <!---------------------------------------------------khánh------------------------------------------------------------------->
        <?php require("../Home/footer.php")?>
        </div>
</body>

</html>