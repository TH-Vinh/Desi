<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thành Viên</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/AboutDesi.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" href="../img/logo.png">
    <script src="login.js" defer></script>
</head>

<body>
    <div class="container">
        <header>
           <?php require("../Home/header.php");
           $tag = "";
           if (isset($_GET["tag"])) {
               $tag = $_GET["tag"];
           }
           ?>
        </header>
        <main>
            <div class="tags">
                <a class="tag" id="tag-gioi-thieu" href="#" onclick="showContent('gioi-thieu')">Giới thiệu</a>
                <a class="tag" id="tag-lien-he" href="#" onclick="showContent('lien-he')">Liên hệ</a>
                <a class="tag" id="tag-dieu-khoan" href="#" onclick="showContent('dieu-khoan')">Điều khoản chung</a>
                <a class="tag" id="tag-thanh-toan" href="#" onclick="showContent('thanh-toan')">Chính sách thanh toán</a>
                <a class="tag" id="tag-bao-mat" href="#" onclick="showContent('bao-mat')">Chính sách bảo mật</a>
                <a class="tag" id="tag-cau-hoi" href="#" onclick="showContent('cau-hoi')">Câu hỏi thường gặp</a>
            </div>
            <div class="content-form" id="content">
                <!-- Content will be loaded here based on the selected tag -->
            </div>
        </main>
        <?php require("../Home/footer.php") ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var tag = "<?php echo $tag; ?>";
            if (tag === "gioi-thieu" || tag === "lien-he" || tag === "dieu-khoan" || tag === "thanh-toan" || tag === "bao-mat" || tag === "cau-hoi") {
                showContent(tag);
            } else {
                showContent('gioi-thieu');
            }
        });

        function showContent(contentId) {  
            document.getElementById('content').innerHTML = 'Content for ' + contentId;
            console.log('Showing content:', contentId);
        }
    </script>
    <script src="../js/about.js"></script>
</body>

</html>
