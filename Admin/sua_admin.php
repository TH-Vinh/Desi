<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/sua_admin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
    <script>
        function showMessage(message) {
            alert(message);
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Sửa thông tin Admin</h1>
        <?php
        require "../Admin/connect.php";

        // Kiểm tra xem adminname của admin đã được truyền qua URL hay chưa
        if(isset($_GET['adminname'])) {
            $adminname = $_GET['adminname'];
            $sql = "SELECT * FROM admin WHERE adminname = '$adminname'";
            $result = $conn->query($sql);

            if($result->num_rows > 0) {
                $row = $result->fetch_assoc();
        ?>
        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
            <input type="hidden" name="adminname" value="<?php echo $adminname; ?>"> <!-- Truyền adminname của admin qua POST -->
            <label for="email">Email:</label><br>
            <input type="text" id="email" name="email" value="<?php echo $row['email']; ?>"><br>
            <label for="password">Mật khẩu:</label><br>
            <input type="text" id="password" name="password" value="<?php echo $row['password']; ?>"><br><br>
            <input type="submit" value="Lưu" onclick="showMessage('Thông tin đã được cập nhật thành công!'); return true;">
        </form>
        <?php
            } else {
                echo "Không tìm thấy admin!";
            }
        } else {
            echo "Không có thông tin admin được cung cấp!";
        }
        ?>
        <?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy thông tin từ form
    $adminname = $_POST['adminname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cập nhật thông tin admin vào cơ sở dữ liệu
    $sql = "UPDATE admin SET email='$email', password= '$password' WHERE adminname='$adminname'";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../Admin/taikhoanadmin.php");
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

$conn->close();
?>

    </div>
</body>
</html>
