<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt vé Desi.vn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/datve.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" type="image/png" href="../img/logo.png" />
    <style>
      
   
button.color-blu[name="maghe"] {
    pointer-events: none;
    background-color: gray;
}
    </style>
</head>

<body>
    <div class="container">
        <header>
            <?php
            $maphim ="";
            $time="";
            require("../Home/header.php");
            if(isset($_GET["maphim"])){
                $maphim=$_GET["maphim"];
               
            }
            if(isset($_GET["time"])){
                $time=$_GET["time"];
            }
            require "../Admin/connect.php"; 

            $sql = "SELECT * FROM hoa_don WHERE khung_gio='$time'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $ghedadat = explode(",", $row["maghe"]);
                    foreach ($ghedadat as $ghesudung) {
                        $ghesudung = str_replace(' ', '', $ghesudung);
                        echo '<style>
                                .button-chon-ghe button.color-blu[name="' . $ghesudung . '"] {
                                    pointer-events: none;
                                    background-color: gray;
                                }
                                .button-chon-ghe button.color-purple[name="' . $ghesudung . '"] {
                                    pointer-events: none;
                                    background-color: gray;
                                }
                                .button-chon-ghe button.color-red[name="' . $ghesudung . '"] {
                                    pointer-events: none;
                                    background-color: gray;
                                }
                              </style>';
                              
                    }
                }
            }
 
            ?>
        </header>
        <!-----------------------------------------phần an body----------------------------------------->
       
        <tr>
            <th>
                <h1 class="chon">BƯỚC 1: CHỌN GHẾ</h1>
            </th>
        </tr>
        <tr>
            <th>
                <p class="chon">Màn hình</p>
            </th>
        </tr>
        <tr>
            <th>
                <div class="thanh-ngang4"></div>
            </th>
        </tr>
        <div class="button-chon-ghe">
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="A01">A01</button></th>
            <th><button class="color-blu" data-price="60" name="A02">A02</button></th>
            <th><button class="color-blu" data-price="60" name="A03">A03</button></th>
            <th><button class="color-blu" data-price="60" name="A04">A04</button></th>
            <th><button class="color-blu" data-price="60" name="A05">A05</button></th>
            <th><button class="color-blu" data-price="60" name="A06">A06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="A07">A07</button></th>
            <th><button class="color-blu" data-price="60" name="A08">A08</button></th>
            <th><button class="color-blu" data-price="60" name="A09">A09</button></th>
            <th><button class="color-blu" data-price="60" name="A10">A10</button></th>
            <th><button class="color-blu" data-price="60" name="A11">A11</button></th>
            <th><button class="color-blu" data-price="60" name="A12">A12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="B01">B01</button></th>
            <th><button class="color-blu" data-price="60" name="B02">B02</button></th>
            <th><button class="color-blu" data-price="60" name="B03">B03</button></th>
            <th><button class="color-blu" data-price="60" name="B04">B04</button></th>
            <th><button class="color-blu" data-price="60" name="B05">B05</button></th>
            <th><button class="color-blu" data-price="60" name="B06">B06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="B07">B07</button></th>
            <th><button class="color-blu" data-price="60" name="B08">B08</button></th>
            <th><button class="color-blu" data-price="60" name="B09">B09</button></th>
            <th><button class="color-blu" data-price="60" name="B10">B10</button></th>
            <th><button class="color-blu" data-price="60" name="B11">B11</button></th>
            <th><button class="color-blu" data-price="60" name="B12">B12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="C01">C01</button></th>
            <th><button class="color-blu" data-price="60" name="C02">C02</button></th>
            <th><button class="color-blu" data-price="60" name="C03">C03</button></th>
            <th><button class="color-blu" data-price="60" name="C04">C04</button></th>
            <th><button class="color-blu" data-price="60" name="C05">C05</button></th>
            <th><button class="color-blu" data-price="60" name="C06">C06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-blu" data-price="60" name="C07">C07</button></th>
            <th><button class="color-blu" data-price="60" name="C08">C08</button></th>
            <th><button class="color-blu" data-price="60" name="C09">C09</button></th>
            <th><button class="color-blu" data-price="60" name="C10">C10</button></th>
            <th><button class="color-blu" data-price="60" name="C11">C11</button></th>
            <th><button class="color-blu" data-price="60" name="C12">C12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="D01">D01</button></th>
            <th><button class="color-red" data-price="65" name="D02">D02</button></th>
            <th><button class="color-red" data-price="65" name="D03">D03</button></th>
            <th><button class="color-red" data-price="65" name="D04">D04</button></th>
            <th><button class="color-red" data-price="65" name="D05">D05</button></th>
            <th><button class="color-red" data-price="65" name="D06">D06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="D07">D07</button></th>
            <th><button class="color-red" data-price="65" name="D08">D08</button></th>
            <th><button class="color-red" data-price="65" name="D09">D09</button></th>
            <th><button class="color-red" data-price="65" name="D10">D10</button></th>
            <th><button class="color-red" data-price="65" name="D11">D11</button></th>
            <th><button class="color-red" data-price="65" name="D12">D12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="E01">E01</button></th>
            <th><button class="color-red" data-price="65" name="E02">E02</button></th>
            <th><button class="color-red" data-price="65" name="E03">E03</button></th>
            <th><button class="color-red" data-price="65" name="E04">E04</button></th>
            <th><button class="color-red" data-price="65" name="E05">E05</button></th>
            <th><button class="color-red" data-price="65" name="E06">E06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="E07">E07</button></th>
            <th><button class="color-red" data-price="65" name="E08">E08</button></th>
            <th><button class="color-red" data-price="65" name="E09">E09</button></th>
            <th><button class="color-red" data-price="65" name="E10">E10</button></th>
            <th><button class="color-red" data-price="65" name="E11">E11</button></th>
            <th><button class="color-red" data-price="65" name="E12">E12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="F01">F01</button></th>
            <th><button class="color-red" data-price="65" name="F02">F02</button></th>
            <th><button class="color-red" data-price="65" name="F03">F03</button></th>
            <th><button class="color-red" data-price="65" name="F04">F04</button></th>
            <th><button class="color-red" data-price="65" name="F05">F05</button></th>
            <th><button class="color-red" data-price="65" name="F06">F06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="F07">F07</button></th>
            <th><button class="color-red" data-price="65" name="F08">F08</button></th>
            <th><button class="color-red" data-price="65" name="F09">F09</button></th>
            <th><button class="color-red" data-price="65" name="F10">F10</button></th>
            <th><button class="color-red" data-price="65" name="F11">F11</button></th>
            <th><button class="color-red" data-price="65" name="F12">F12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="G01">G01</button></th>
            <th><button class="color-red" data-price="65" name="G02">G02</button></th>
            <th><button class="color-red" data-price="65" name="G03">G03</button></th>
            <th><button class="color-red" data-price="65" name="G04">G04</button></th>
            <th><button class="color-red" data-price="65" name="G05">G05</button></th>
            <th><button class="color-red" data-price="65" name="G06">G06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="G07">G07</button></th>
            <th><button class="color-red" data-price="65" name="G08">G08</button></th>
            <th><button class="color-red" data-price="65" name="G09">G09</button></th>
            <th><button class="color-red" data-price="65" name="G10">G10</button></th>
            <th><button class="color-red" data-price="65" name="G11">G11</button></th>
            <th><button class="color-red" data-price="65" name="G12">G12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="H01">H01</button></th>
            <th><button class="color-red" data-price="65" name="H02">H02</button></th>
            <th><button class="color-red" data-price="65" name="H03">H03</button></th>
            <th><button class="color-red" data-price="65" name="H04">H04</button></th>
            <th><button class="color-red" data-price="65" name="H05">H05</button></th>
            <th><button class="color-red" data-price="65" name="H06">H06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="H07">H07</button></th>
            <th><button class="color-red" data-price="65" name="H08">H08</button></th>
            <th><button class="color-red" data-price="65" name="H09">H09</button></th>
            <th><button class="color-red" data-price="65" name="H10">H10</button></th>
            <th><button class="color-red" data-price="65" name="H11">H11</button></th>
            <th><button class="color-red" data-price="65" name="H12">H12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="L01">L01</button></th>
            <th><button class="color-red" data-price="65" name="L02">L02</button></th>
            <th><button class="color-red" data-price="65" name="L03">L03</button></th>
            <th><button class="color-red" data-price="65" name="L04">L04</button></th>
            <th><button class="color-red" data-price="65" name="L05">L05</button></th>
            <th><button class="color-red" data-price="65" name="L06">L06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-red" data-price="65" name="L07">L07</button></th>
            <th><button class="color-red" data-price="65" name="L08">L08</button></th>
            <th><button class="color-red" data-price="65" name="L09">L09</button></th>
            <th><button class="color-red" data-price="65" name="L10">L10</button></th>
            <th><button class="color-red" data-price="65" name="L11">L11</button></th>
            <th><button class="color-red" data-price="65" name="L12">L12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <th><button class="size">v</button></th>
            <th><button class="color-purple" data-price="85" name="K01">K01</button></th>
            <th><button class="color-purple" data-price="85" name="K02">K02</button></th>
            <th><button class="color-purple" data-price="85" name="K03">K03</button></th>
            <th><button class="color-purple" data-price="85" name="K04">K04</button></th>
            <th><button class="color-purple" data-price="85" name="K05">K05</button></th>
            <th><button class="color-purple" data-price="85" name="K06">K06</button></th>
            <th><button class="size">v</button></th>
            <th><button class="color-purple" data-price="85" name="K07">K07</button></th>
            <th><button class="color-purple" data-price="85" name="K08">K08</button></th>
            <th><button class="color-purple" data-price="85" name="K09">K09</button></th>
            <th><button class="color-purple" data-price="85" name="K10">K10</button></th>
            <th><button class="color-purple" data-price="85" name="K11">K11</button></th>
            <th><button class="color-purple" data-price="85" name="K12">K12</button></th>
            <th><button class="size">v</button></th>
            <br>
            <img class="anh" src="../img/thanh.png">
            <div class="note">
                <h3 class="note-note">Chú thích màu sắc</h3>
                <h3 class="note-chon">Danh sách ghế đã chọn</h3>
                <div id="selectedProducts"></div>
                <div>Giá vé: <span id="totalPrice"></span> VNĐ</div>
                <table class="table-container">
                    <tr>
                        <td>
                            <p class="note-blu "></p>
                        </td>
                        <td>Ghế thường</td>
                        <td>
                            <p class="note-yellow "></p>
                        </td>
                        <td>Ghế đã chọn</td>
                        <td>
                            <p class="note-v ">v</p>
                        </td>
                        <td>Lối đi</td>
                        <td><button class="forward" onclick="submitForm()"><h3>Tiếp Theo</h3></button></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="note-red "></p>
                        </td>
                        <td>Ghế VIP</td>
                        <td>
                            <p class="note-purple "></p>
                        </td>
                        <td>Ghế đôi</td>
                    </tr>
                    <tr>
                        <td>
                            <p class="note-grey "></p>
                        </td>
                        <td>Ghế đã bán</td>
                        <td>
                            <p class="note-green "></p>
                        </td>
                        <td>LUXULY</td>
                    </tr>
                </table>
            </div>
            <?php

            ?>
            <script>
              
                var selectedProducts = [];
                var totalPrice = 0;
              ;

                function handleButtonClick(buttons) {
                    buttons.forEach(function(button) {
                        button.addEventListener("click", function() {
                            var productName = this.textContent;
                            var price = parseFloat(this.getAttribute("data-price"));
                            var index = selectedProducts.indexOf(productName);

                            if (index === -1) {
                            
                                selectedProducts.push(productName);
                                totalPrice += price;
                               
                            } else {
        
                                selectedProducts.splice(index, 1);
                                totalPrice -= price;
                              
                            }
                            var selectedProductsDiv = document.getElementById("selectedProducts");
                            selectedProductsDiv.textContent = selectedProducts.join(", ");
                            var totalPriceDiv = document.getElementById("totalPrice");
                            totalPriceDiv.textContent = totalPrice + "000";
                        });
                    });
                }

                var buttons = document.querySelectorAll(".color-purple");
                var buttonsss = document.querySelectorAll(".color-red");
                var buttonss = document.querySelectorAll(".color-blu");
                

                handleButtonClick(buttons);
                handleButtonClick(buttonsss);
                handleButtonClick(buttonss);

                function addClickEvent(buttons) {
                    buttons.forEach(function(button) {
                        button.addEventListener("click", function() {
                            var isActive = this.classList.contains("active");
                            if (!isActive) {
                                this.classList.add("active");
                            } else {
                                this.classList.remove("active");
                            }
                        });
                    });
                }

                var buttons = document.querySelectorAll(".color-purple");
                var buttonsss = document.querySelectorAll(".color-red");
                var buttonss = document.querySelectorAll(".color-blu");
                function submitForm() {
                    var selectedSeats = document.getElementById("selectedProducts").textContent.trim();
                    var totalPrice = document.getElementById("totalPrice").textContent.trim();

                    if (selectedSeats === "" || totalPrice === "") {
                        alert("Bạn chưa chọn ghế. Vui lòng chọn ghế để hoàn thành bước 1");
                        return;
                    }
                    
                    var form = document.createElement("form");
                    form.setAttribute("method", "post");
                    var maphim = <?php echo json_encode($maphim); ?>;
                    var time = <?php echo json_encode($time); ?>;
                    form.setAttribute("action", '../Home/thanhtoan.php?maphim=' + encodeURIComponent(maphim) + '&time=' + encodeURIComponent(time));

                    var inputSelectedSeats = document.createElement("input");
                    inputSelectedSeats.setAttribute("type", "hidden");
                    inputSelectedSeats.setAttribute("name", "selectedSeats");
                    inputSelectedSeats.setAttribute("value", selectedSeats);

                    var inputTotalPrice = document.createElement("input");
                    inputTotalPrice.setAttribute("type", "hidden");
                    inputTotalPrice.setAttribute("name", "totalPrice");
                    inputTotalPrice.setAttribute("value", totalPrice);
                    
                    form.appendChild(inputSelectedSeats);
                    form.appendChild(inputTotalPrice);
                    document.body.appendChild(form);
                    form.submit();
                }

                addClickEvent(buttons);
                addClickEvent(buttonsss);
                addClickEvent(buttonss);
            </script>
            <script>
            function handleSeatSelection(seat) {
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "save_seat.php?seat=" + seat + "&maphim=<?php echo $maphim; ?>&time=<?php echo $time; ?>", true);
                xhr.send();
                
            }
            </script>
        </div>
       
        <?php
        require("../Home/footer.php");
        ?>
    </div>
</body>

</html>