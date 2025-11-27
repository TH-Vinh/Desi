<div class="menu">
            <nav>
                <ul>
                    <li><a href="../Admin/Index.php"><i class="fa-solid fa-house-user"></i> Trang Chủ</a></li>
                    <li><a href="../Admin/nguoidungAdmin.php"><i class="fa-solid fa-users"></i> Người Dùng</a></li>
                    <li class="submenu">
                        <a href="#"><i class="fa-solid fa-film"></i> Phim</a>
                        <ul>
                            <li><a href="../Admin/phim_dang_chieu.php"><i class="fa-solid fa-screwdriver-wrench"></i> Đang Chiếu</a></li>
                            <li><a href="../Admin/sap_chieu_admin.php"><i class="fa-solid fa-screwdriver-wrench"></i> Sắp Chiếu</a></li>
                            <li><a href="../Admin/lich_chieu.php"><i class="fa-solid fa-screwdriver-wrench"></i> Lịch Chiếu</a></li>
                            <li><a href="../Admin/suat_chieu.php"><i class="fa-solid fa-screwdriver-wrench"></i> Suất Chiếu</a></li>
                            <li><a href="../Admin/banner_admin.php"><i class="fa-solid fa-screwdriver-wrench"></i> Banner</a></li>
                        </ul>
                    </li>
                    <li><a href="../Admin/thong_ke.php"><i class="fa-solid fa-chart-pie"></i> Thống Kê</a></li>
                    <li>
                        <a href="../Admin/taikhoanadmin.php">
                            <i class="fa-solid fa-user-gear"></i> Tài khoản
                            <sup>
                                <?php
                                require("../Admin/connect.php");
                                $sql = "SELECT COUNT(*) as count FROM phan_hoi_khach_hang";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                                    $so = $row['count'];
                                    echo "<span style='color:white;  background-color:red; border-radius: 50px;'>$so</span>";
                                } else {
                                    echo "<span></span>";
                                }
                                $conn->close();
                                ?>
                            </sup>
                         </a>
                    </li>

                </ul>
            </nav>
        </div>