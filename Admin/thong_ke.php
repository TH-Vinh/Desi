<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống Kê</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" type="image/png" href="../img/anh_admin.png" />
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Bảng', 'Số lượng', { role: 'style' }],
          ['Đang Chiếu', <?php echo getCount("phim_dang_chieu"); ?>, 'color: #76A7FA'],
          ['Sắp Chiếu', <?php echo getCount("sap_chieu"); ?>, 'color: #e5e4e2']
        ]);

        var options = {
          title: 'Thống kê số lượng phim trong DESI',
          chartArea: {width: '60%'},
          hAxis: {
            title: 'Tổng Số Lượng',
            minValue: 0
          },
          vAxis: {
            title: 'Bảng'
          },
          legend: { position: 'none' },
          bar: { groupWidth: '75%' }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_values'));
        chart.draw(data, options);
      }

      <?php
      session_start(); 
      if (isset($_SESSION['adminname'])) { 
          $adminname = $_SESSION['adminname'];
      } else {
          header("Location: ../Admin/dangnhapadmin.php");
          exit;
      }

      function getCount($tableName) {
          require "connect.php"; 

          $sql = "SELECT COUNT(*) as count FROM $tableName";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
              $row = $result->fetch_assoc();
              return $row["count"];
          } else {
              return 0;
          }
      }
      ?>
    </script>
 
    <script type="text/javascript">
        google.charts.load('current', {'packages':['line']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Ngày');
            data.addColumn('number', 'Doanh số (VNĐ)');

            <?php
            // Connect to the database
            require "../Admin/connect.php";

             $sql_sales = "SELECT DATE(ngayhoadon) AS ngay, SUM(tong_tien) AS doanhso 
                      FROM hoa_don 
                      GROUP BY DATE(ngayhoadon)";
        $result_sales = $conn->query($sql_sales);

        // Check if there are results
        if ($result_sales->num_rows > 0) {
            echo "data.addRows([";
            while ($row_sales = $result_sales->fetch_assoc()) {
                echo "['" . $row_sales["ngay"] . "', " . $row_sales["doanhso"] . "],";
            }
            echo "]);";
        }

        $conn->close();
        ?>
        
        var options = {
            title: 'Doanh số hàng ngày',
            subtitle: 'Doanh số (VNĐ)',
            width: 1460,
            height: 700
        };

        var chart = new google.charts.Line(document.getElementById('linechart_material'));
        chart.draw(data, google.charts.Line.convertOptions(options));
      }
    </script>
    <style>
        .chart-container {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        #columnchart_values {
            width: 100%;
            height: 700px;
        }

      
        </style>
    </script>
</head>
<body>
    <div class="container">
        <div class="container-head">
            <div class="name-admin">
                <h3>
                    <span><i class="fa-solid fa-user-secret"></i></span>
                    THỐNG KÊ
                </h3>
            </div>
        </div>
        <?php require("../Admin/header_admin.php"); ?>
        <div class="content-container">
            <div class="clock"><i class="fa-regular fa-clock"></i></div>
            <div id="DateTime" class="date">
                <script src="../js/gio.js"></script>
            </div>
        </div>
        <script src="../js/menuAdmin.js"></script>
        <br><br><br>
        <div class="chart-container">
            <div id="columnchart_values"></div>
            <br>
            <div id="linechart_material" ></div>
        </div>
        <?php require("../Admin/footer_admin.php"); ?>
    </div>
</body>
</html>
