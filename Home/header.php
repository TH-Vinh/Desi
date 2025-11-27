<section class="content">
                        <div class="head">
                            <li>
                                <a href="../Home/Index.php"><img class="imageChange" src="../img/logo.png" alt="Logo"></a>
                            </li>
                            <a href="#" class="icon"><i class="fa fa-search"></i></a>
                            <input type="search" id="search" placeholder="Tìm tên phim">
                            <ul class="button">
                                <i class="fa fa-user"></i>
                                <li id="dk"><a href="../Home/thongtinngdung.php">
                                    <?php
                                                session_start(); 
                                                // Kiểm tra xem người dùng đã đăng nhập hay chưa
                                                if(isset($_SESSION['username'])) {
                                                    $username = $_SESSION['username'];
                                                    // Hiển thị tên người dùng trên trang
                                                    echo"$username";
                                                    echo "<style>.head .icon { right: 23%; }</style>";
                                                }else{
                                                    echo "<li id='dk' ><a href='../Home/trangdangky.php'>Đăng ký</a></li>";
                                                    echo "<li id='dn' ><a href='../Home/trangdangnhap.php'>Đăng nhập</a></li>"; 
                                                    echo "<style>.head .icon { right: 27%; }</style>";
                                               }
                                    ?>
                                    </a>
                                 </li>                    
                            </ul>
                          
                        </div>
                        <div class="menu">
                            <ul class="title">
                                <li id="only"><a class="title1" href="../Home/Lichchieuphim.php">LỊCH CHIẾU</a></li>
                                <li class="title2"><a class="title1" href="">PHIM</a>
                                    <ul class="dropdown">
                                        <li class="dd"><a href="../Home/sapchieu.php">Phim sắp chiếu</a></li>
                                        <li class="dd"><a href="../Home/dangchieu.php">Phim đang chiếu</a></li>
                                    </ul>
                                </li>
                             
                                <li class="title2"><a class="title1" href="../Home/uudai.php">ƯU ĐÃI</a></li>
                                <li class="title2"><a class="title1" href="../Home/thanh_vien.php">THÀNH VIÊN</a></li>
                            </ul>
                        </div>
                        <script src="../js/thanh_tim_kiem_header.js">
                        </script>
                    </section>