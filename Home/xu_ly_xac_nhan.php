<?php
session_start();
// Kiểm tra xem session có chứa email và mã code không
if (isset($_SESSION['email']) && isset($_SESSION['code'])) {
    $email = $_SESSION['email'];
    $code = $_SESSION['code'];
  
    
    if (isset($_POST["verification_code"])) {
        $code1 = $_POST["verification_code"];
        if ($code1 == $code) { 
               $_SESSION['email'] = $email;
                header("Location: ../Home/sua_mk_lay_lai.php?email=" . $email);   
            exit();
        } else {
          echo "<script>alert('Mã xác nhận không chính xác. Vui lòng thử lại.'); setTimeout(function(){ window.location.href = '../Home/xac_nhan_email_nguoi_dung.php'; }, 100);</script>";
        }
    }
} else {
    // Nếu session không chứa email hoặc mã code, hiển thị thông báo lỗi
    echo "<script>alert('Không có thông tin xác nhận email');</script>";
}
?>