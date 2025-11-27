<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký desi.vn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/dangky.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
</head>

<body>
    <div class="container">
        <header>
            <!--------------------------------------- phần trân -------------------------------------------------->
            <?php  require("../Home/header.php") ?>
        </header>

        <!-----------------------------------------body----------------------------------------->
        <section class="container-r">
            <div class="container-register">
            <?php
           
            if(isset($_SESSION['error_message'])) {
                echo '<p style="color:red;">' . $_SESSION['error_message'] . '</p>';
                unset($_SESSION['error_message']); // Xóa thông báo lỗi sau khi đã hiển thị
            }
            ?>
                    <form class="form-grid" id="registrationForm" action="../Home/reg.php" method="post" onsubmit="return validateForm()" onsubmit="return validatePassword()">
                    <h2 class="register-title">Đăng ký</h2>
                    <div class="input-container">
                        <input type="text" name="fullname" id="fullname" required="">
                        <label for="fullname" class="label">Họ và tên</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="text" name="CCCD" id="CCCD" required="">
                        <label for="CCCD" class="label">CCCD</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="text" name="Email" id="Email" required="">
                        <label for="Email" class="label">Email</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="text" name="Phone" id="Phone" required="">
                        <label for="Phone" class="label">Điện thoại</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="text" name="address" id="address" required="">
                        <label for="address" class="label">Địa chỉ</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="text" name="username" id="username" required="">
                        <label for="username" class="label">Tên đăng nhập</label>
                        <div class="underline"></div>
                        <?php
                            if(isset($_SESSION['duplicate_username'])) {
                                echo '<p style="color:red;">' . $_SESSION['duplicate_username'] . '</p>';
                                unset($_SESSION['duplicate_username']); 
                            }
                            ?>
                    </div>
                    

                    <div class="input-container">
                        <input type="password" name="password" id="password" required="">
                        <label for="password" class="label">Mật khẩu</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <input type="password" name="repassword" id="repassword" required="">
                        <label for="repassword" class="label">Nhập lại mật khẩu</label>
                        <div class="underline"></div>
                    </div>
                    <div class="input-container">
                        <label class="birthday-box">Nhập ngày sinh</label>
                        <input required="" name="BirthDate" placeholder="Enter birth date" type="date">
                    </div>

                    <div class="gender-box">
                        <label>Giới tính</label>
                        <div class="gender-option">
                            <div class="gender">
                                <input checked id="check-male" name="gender" type="radio" value="Nam">
                                <label for="check-male">Nam</label>
                            </div>
                            <div class="gender">
                                <input id="check-female" name="gender" type="radio" value="Nữ">
                                <label for="check-female">Nữ</label>
                            </div>
                        </div>
                    </div>
                   
                    <button type="submit" name="btn-reg">Đăng ký</button>

                </form>
                <div class="navigation">Đã có tài khoản vui lòng!
                    <a href="../Home/trangdangnhap.php"> Tại Đây!</a>
                </div>
            </div>

        </section>
        <script>
            function validatePassword() {
                var password = document.getElementById("password").value;
                var repassword = document.getElementById("repassword").value;

                if (password !== repassword) {
                    alert("Mật khẩu nhập lại không khớp. Vui lòng nhập lại.");
                    return false; // Ngăn form submit nếu mật khẩu không khớp
                }
                return true;
            }
            function validateForm() {
                var username = document.getElementById("username").value;
                if (username.length > 15) {
                    alert("Tên đăng nhập không được dài hơn 15 ký tự.");
                    return false;
                }
                return true;
    }
        </script>

        <!------------------------------------------- phần khánh ---------------------------------------------------->
        <?php require("../Home/footer.php")?>
    </div>


</body>

</html>