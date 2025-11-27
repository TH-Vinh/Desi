<?php
require_once "../PHPMailer/src/PHPMailer.php";
require_once "../PHPMailer/src/Exception.php";
require_once "../PHPMailer/src/POP3.php";
require_once "../PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


    if (isset($_GET["email"])) {
        $email = $_GET["email"];
        $confirmationCode = mt_rand(100000, 999999);
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['code'] = $confirmationCode;
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com;';
            $mail->SMTPAuth = true;
            $mail->Username = 'hanhan3316@gmail.com'; 
            $mail->Password = 'mxfh uazf bhim lmgp'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->setFrom('hanhan3316@gmail.com', 'DESI Admin');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password recovery confirmation code';
            $mail->Body = 'Your confirmation code is: ' . $confirmationCode;
            $mail->send();
            header('Location: ../Home/xac_nhan_email_nguoi_dung.php?email=' . $email);
            exit();
        } catch (Exception $e) {
            echo 'Không thể gửi tin nhắn. Lỗi gửi thư: ', $mail->ErrorInfo;
        }
    } else {
        echo "Không nhận được địa chỉ email từ form";
    }

?>
