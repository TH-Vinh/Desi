-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 09, 2024 lúc 05:59 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `web_phim`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin`
--

CREATE TABLE `admin` (
  `adminname` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `password` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `email` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `admin`
--

INSERT INTO `admin` (`adminname`, `password`, `email`) VALUES
('anvo10981', 'Anvo10981@', 'voan10981@gmail.com'),
('Nguyễn Thị Bao Trân', 'baotrao21022', 'baotran2634@gmail.com'),
('Trần hoàng vinh', 'hoangvinh46', 'hoangvinh25526@gmail.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `anh_banner`
--

CREATE TABLE `anh_banner` (
  `maanh` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `anh` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `tenanh` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `anh_banner`
--

INSERT INTO `anh_banner` (`maanh`, `anh`, `tenanh`) VALUES
('100', 'anmanglau4BANNER.jpg', 'Án Mạng lầu 4'),
('1005', 'ngoidenkyquai4BANNER.jpg', 'Ngồi đến kỳ quái'),
('1007', 'doraemon2024BANNER.jpg', 'Doraemon 2024'),
('1008', 'garfield2024BANNER.jpg', 'Garfield 2024'),
('101', 'hanhtinhkhi2024BANNER.jpg', 'hành tinh khỉ'),
('104', 'if2024BANNER.jpg', 'Những người bạn tưởng tượng'),
('105', 'furiosaBANNER.jpg', 'Furiosa 2024'),
('106', 'abigailBANNER.jpg', 'Abigail'),
('107', 'lm7BANNER(1).jpg', 'Lật mặt 7'),
('108', 'caigiacuahanhphucBANNER.jpg', 'Cái giá của hạnh phúc');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dang_ky`
--

CREATE TABLE `dang_ky` (
  `username` varchar(50) NOT NULL,
  `CCCD` int(20) NOT NULL,
  `gender` enum('Nam','Nữ') NOT NULL DEFAULT 'Nam',
  `Email` varchar(200) NOT NULL,
  `Phone` text NOT NULL,
  `address` varchar(400) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `repassword` varchar(50) NOT NULL,
  `BirthDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `dang_ky`
--

INSERT INTO `dang_ky` (`username`, `CCCD`, `gender`, `Email`, `Phone`, `address`, `fullname`, `password`, `repassword`, `BirthDate`) VALUES
('baotranxsb123', 2147483647, 'Nữ', 'baotranxsb@gmail.com', '123321123', 'thôn Tân Bình, Xã Xuân Sơn Bắc,huyện Đồng Xuân, Tỉnh Phú Yên', 'Nguyễn Thị Bảo Trân', 'f019e5c665d37ebc910ade425b47486e', 'f019e5c665d37ebc910ade425b47486e', '2002-10-20'),
('ha7366', 2147483647, 'Nữ', 'ha82773@gmail.com', '0956552522', '73 trung hoa, hà nội', 'Nguyễn Thị Hà', '9803a1d124fd1f9b19cc75997aa62095', '9803a1d124fd1f9b19cc75997aa62095', '2001-08-23'),
('hang49288', 2147483647, 'Nữ', 'hangnguyen33@gmail.com', '03529547647', '47 thái quốc , Sóc trăng', 'nguyễn Thị Bích Hằng', '778eb91541b993424f24ae8a2b1e8f44', '778eb91541b993424f24ae8a2b1e8f44', '1954-02-13'),
('hien4629', 2147483647, 'Nữ', 'hien123@gamil.com', '0522145554', 'Bình chiểu, Hà nội', 'Nguyễn thị hiền1', '098c7466e8ff20bce26becfe28d5de10', '098c7466e8ff20bce26becfe28d5de10', '2000-07-25'),
('huy69', 2147483647, 'Nam', 'huy133@gmail.com', '05221455545', 'nguyễn văn cừ, Quy nhơn', 'Nguyễn Quốc Huy', 'f08f8c32e7827ba3ce8efedeaa283eb8', 'f08f8c32e7827ba3ce8efedeaa283eb8', '2003-03-12'),
('Nam4628', 2147483647, 'Nam', 'Nam3762@gmail.com', '03568568288', 'Nguyễn văn trú, thái bình', 'Hồ Văn Nam', '059009a1d15076c2ce11334e8d3a421b', '059009a1d15076c2ce11334e8d3a421b', '2009-01-19'),
('phu4938', 2147483647, 'Nam', 'phunguyen33@gmail.com', '0256858684', '34 nguyễn phú nhận, bình Định', 'Nguyễn Văn Phú', '9bf51f9ab8246a19c8bbe02c34e042dc', '9bf51f9ab8246a19c8bbe02c34e042dc', '2001-04-25'),
('thai30993', 2147483647, 'Nam', 'Thainguyen3223@gmail.com', '0935575417', '67 đường b, Nha trang', 'Nguyễn Quốc Thái', '5db136e2a8079ad5ef625aad6d8e1466', '5db136e2a8079ad5ef625aad6d8e1466', '2003-08-16'),
('thanhan109814', 2147483647, 'Nam', 'hien123@gamil.com', '03568568288', 'nguyễn văn cừ, Đà nẵng', 'Võ thanh An', '002953849520f817714832ca9faaab83', '002953849520f817714832ca9faaab83', '2024-05-14'),
('Tu2347', 2147483647, 'Nam', 'Tunguyen232@gmail.com', '0955541183', 'nguyễn văn cừ, Đà nẵng', 'Nguyễn Văn Tú', 'd9bb622d1c015fd7b9f487a8ae5075cb', 'd9bb622d1c015fd7b9f487a8ae5075cb', '1999-01-31'),
('tunguyen333', 2147483647, 'Nam', 'tunguyen287@gmai.com', '0352558847', '48 nguyễn trú, thái bình', 'Nguyễn Minh Tú', '10b9ecf858363f50a62cecf030f06c2e', '10b9ecf858363f50a62cecf030f06c2e', '1999-07-25'),
('voan10981', 2147483647, 'Nam', 'voan10981@gmail.com', '0932541103', 'quy nhơn, bình định', 'Võ thanh An', '90d982a7e6c69f355696d8d0845f9bd0', '90d982a7e6c69f355696d8d0845f9bd0', '2004-07-13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoa_don`
--

CREATE TABLE `hoa_don` (
  `id` int(11) NOT NULL,
  `maphim` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `khung_gio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `maghe` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `username` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `tong_tien` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `trangthai` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL DEFAULT 'Thành công',
  `ngayhoadon` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `soluong` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoa_don`
--

INSERT INTO `hoa_don` (`id`, `maphim`, `khung_gio`, `maghe`, `username`, `tong_tien`, `trangthai`, `ngayhoadon`, `soluong`) VALUES
(1, '1008', '12:55', 'K03', 'voan10981', '80000', 'Thành công', '2024-06-01 11:10:39', 1),
(2, '10013', '20:30', 'K07', 'voan10981', '90000', 'Thành công', '2024-06-02 11:41:16', 1),
(9, '1001', '22:50', 'G07, G09, K11', 'voan10981', '215000', 'Thành công', '2024-06-03 14:41:31', 3),
(10, '1001', '22:50', 'G10', 'voan10981', '65000', 'Thành công', '2024-06-04 15:58:19', 1),
(11, '1006', '15:00', 'D10, E10', 'voan10981', '130000', 'Thành công', '2024-06-02 03:00:39', 2),
(12, '1005', '19:30:00', 'E11, F12, F11, G11', 'voan10981', '260000', 'Thành công', '2024-06-02 04:05:25', 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_chieu`
--

CREATE TABLE `lich_chieu` (
  `maphim` int(11) NOT NULL,
  `ngay_chieu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `Tenphim` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_nopad_ci NOT NULL,
  `Dienvien` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `Daodien` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `Theloai` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `anh` text NOT NULL,
  `khung_gio` text NOT NULL,
  `ma_chieu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_chieu`
--

INSERT INTO `lich_chieu` (`maphim`, `ngay_chieu`, `Tenphim`, `Dienvien`, `Daodien`, `Theloai`, `anh`, `khung_gio`, `ma_chieu`) VALUES
(1001, '11/06/2024', 'ABIGAIL', 'GIANCARLO ESPOSITO, ALISHA WEIR, KATHRYN NEWTON, DAN STEVENS,...', 'MATT BETTINELLI-OLPIN, TYLER GILLETT', 'Kinh Dị', 'ABIGAIL.jpg', '10:05,11:35,13:20', 1),
(1001, '12/06/2024', 'ABIGAIL', 'GIANCARLO ESPOSITO, ALISHA WEIR, KATHRYN NEWTON, DAN STEVENS,...', 'MATT BETTINELLI-OLPIN, TYLER GILLETT', 'Kinh Dị', 'ABIGAIL.jpg', '09:05,10:45,13:20,16:50', 2),
(1001, '13/06/2024', 'ABIGAIL', 'GIANCARLO ESPOSITO, ALISHA WEIR, KATHRYN NEWTON, DAN STEVENS,...', 'MATT BETTINELLI-OLPIN, TYLER GILLETT', 'Kinh Dị', 'ABIGAIL.jpg', '10:05,12:15,14:30,16:50,19:40', 3),
(1005, '11/06/2024', 'LẬT MẶT 7: MỘT ĐIỀU ƯỚC', 'THANH HIỀN, TRƯƠNG MINH CƯỜNG, ĐINH Y NHUNG, QUÁCH NGỌC TUYÊN, TRÂM ANH, TRẦN KIM HẢI', 'LÝ HẢI', 'Tình Cảm, Gia Đình, Tâm Lý - 2D', 'latmat7.jpg', '09:45,10:30,12:15,18:00,20:25', 4),
(1005, '12/06/2024', 'LẬT MẶT 7: MỘT ĐIỀU ƯỚC', 'THANH HIỀN, TRƯƠNG MINH CƯỜNG, ĐINH Y NHUNG, QUÁCH NGỌC TUYÊN, TRÂM ANH, TRẦN KIM HẢI', 'LÝ HẢI', 'Tình Cảm, Gia Đình, Tâm Lý - 2D', 'latmat7.jpg', '09:45,10:45,13:20,15:45,19:05', 5),
(1005, '13/06/2024', 'LẬT MẶT 7: MỘT ĐIỀU ƯỚC', 'THANH HIỀN, TRƯƠNG MINH CƯỜNG, ĐINH Y NHUNG, QUÁCH NGỌC TUYÊN, TRÂM ANH, TRẦN KIM HẢI', 'LÝ HẢI', 'Tình Cảm, Gia Đình, Tâm Lý - 2D', 'latmat7.jpg', '09:45,11:05,13:20,16:50,19:40', 6),
(1006, '11/06/2024', 'TAROT', 'AVANTIKA, JACOB BATALON, OLWEN FOUÉRÉ', 'SPENSER COHEN, ANNA HALBERG', 'Kinh Dị', 'tarot (1).jpg', '09:30,10:45,12:15,14:30,16:50,19:40,21:35', 7),
(1006, '12/06/2024', 'TAROT', 'AVANTIKA, JACOB BATALON, OLWEN FOUÉRÉ', 'SPENSER COHEN, ANNA HALBERG', 'Kinh Dị', 'tarot (1).jpg', '09:05,10:05,11:35,14:30,18:00,20:25', 8),
(1006, '13/06/2024', 'TAROT', 'AVANTIKA, JACOB BATALON, OLWEN FOUÉRÉ', 'SPENSER COHEN, ANNA HALBERG', 'Kinh Dị', 'tarot (1).jpg', '09:05,11:35,13:20,16:50,19:05,20:25', 9);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhan_vien`
--

CREATE TABLE `nhan_vien` (
  `manv` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `tennv` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `gioitinh` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `ngaysinh` date NOT NULL,
  `diachi` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `chucvu` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhan_vien`
--

INSERT INTO `nhan_vien` (`manv`, `tennv`, `gioitinh`, `ngaysinh`, `diachi`, `chucvu`) VALUES
('nv01', 'Trần Tuệ Khánh', 'Nữ', '2004-02-19', '155-157 Trần Quốc Thảo, Quận 3, Hồ Chí Minh', 'Phục vụ'),
('nv02', 'Nguyễn Tấn Trung', 'Nam', '2024-05-19', '6 Nguyễn Lương Bằng, Tân Phú, Quận 7, Hồ Chí Minh', 'Dịch Vụ'),
('nv03', 'Trần Trúc An', 'Nữ', '2024-05-24', 'Số 3 Hòa Bình, Phường 3, Quận 11, Hồ Chí Minh', 'Phục Vụ'),
('nv04', 'Phạm Thu Cúc', 'Nữ', '2024-06-01', '19 Đường Nguyễn Hữu Thọ, Tân Hưng, Quận 7, Hồ Chí Minh', 'Thu Ngân'),
('nv06', 'Nguyễn Thị Kim Ngân', 'Nữ', '2024-04-10', 'Số 13, Tân Thuận Đông, Quận 7, Hồ Chí Minh', 'Phục Vụ'),
('nv07', 'Nguyễn Anh Tuấn', 'Nam', '2023-12-15', '59C Nguyễn Đình Chiểu, Quận 3, Hồ Chí Minh', 'Dịch Vụ'),
('nv08', 'Huỳnh Cẩm Thu', 'Nữ', '2022-09-08', '764 Võ Văn Kiệt, Phường 1, Quận 5, Hồ Chí Minh', 'Tư Vấn');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phan_hoi_khach_hang`
--

CREATE TABLE `phan_hoi_khach_hang` (
  `id` int(11) NOT NULL,
  `hoten` text NOT NULL,
  `Email` text NOT NULL,
  `phone` text NOT NULL,
  `mota` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `phan_hoi_khach_hang`
--

INSERT INTO `phan_hoi_khach_hang` (`id`, `hoten`, `Email`, `phone`, `mota`) VALUES
(2, 'vo thanh an', 'voan10981@gmail.com', '0932541103', 'mua vé được rồi'),
(3, 'Nguyen Thi Bao Tran', 'baotranxsb@gmail.com', '123321123', 'jjj');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phim_dang_chieu`
--

CREATE TABLE `phim_dang_chieu` (
  `maphim` int(11) NOT NULL,
  `anh` text NOT NULL,
  `Tenphim` varchar(500) NOT NULL,
  `theloai` text NOT NULL,
  `ngayphathanh` date NOT NULL,
  `mota` text NOT NULL,
  `trailer` text NOT NULL,
  `ten` varchar(500) NOT NULL,
  `thoiluong` text NOT NULL,
  `mota2` text NOT NULL,
  `khung_gio` text NOT NULL,
  `daodien` text NOT NULL,
  `dienvien` text NOT NULL,
  `ngay_chieu_phim` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `phim_dang_chieu`
--

INSERT INTO `phim_dang_chieu` (`maphim`, `anh`, `Tenphim`, `theloai`, `ngayphathanh`, `mota`, `trailer`, `ten`, `thoiluong`, `mota2`, `khung_gio`, `daodien`, `dienvien`, `ngay_chieu_phim`) VALUES
(1001, 'ABIGAIL.jpg', '                 ABIGAIL', 'Kinh dị', '2024-05-17', '2024-05-17', 'Pyg3Zho3v3Y', 'ABIGAIL', '1 GIỜ 49 PHÚT', 'Một nhóm tội phạm bắt cóc một diễn viên ba lê nhí - con gái của một ông trùm quyền lực trong thế giới ngầm. Chúng trốn đến một biệt thự biệt lập, nhưng không hề hay biết mình đang bị giam c� ...', '10:50,18:45,22:50', 'MATT BETTINELLI-OLPIN, TYLER GILLETT', 'GIANCARLO ESPOSITO, ALISHA WEIR, KATHRYN NEWTON, DAN STEVENS,...', '2024-06-01'),
(1005, 'latmat7.jpg', '  LẬT MẶT 7: MỘT ĐIỀU ƯỚC', 'Tình Cảm, Gia Đình, Tâm Lý - 2D', '2024-04-26', 'LẬT MẶT 7: MỘT ĐIỀU ƯỚC | Official Trailer | Khởi chiếu: 26.04.2024', 'QBgkhr0wL84', 'FACE OFF 7: ONE WISH', '2 GIỜ 18 PHÚT', 'Qua những lát cắt đan xen, ẩn chứa nhiều nụ cười và cả nước mắt, ', '13:30,22:05', 'LÝ HẢI', 'THANH HIỀN, TRƯƠNG MINH CƯỜNG, ĐINH Y NHUNG, QUÁCH NGỌC TUYÊN, TRÂM ANH, TRẦN KIM HẢI', NULL),
(1006, 'tarot (1).jpg', '              TAROT', 'Kinh dị', '2024-05-03', '2024-05-03', 'mqiEnk8Lrco', 'TAROT', '1 GIỜ 32 PHÚT', 'Một nhóm bạn vô tình phạm phải quy tắc khi xem bài Tarot: không bao giờ sử dụng bộ bài của người khác. Họ đã vô tình giải phóng những thế lực ma quỷ bị mắc kẹt trên những lá bài ấy. Kỳ l� ...', '15:00,20:30,21:30', 'SPENSER COHEN, ANNA HALBERG', 'AVANTIKA, JACOB BATALON, OLWEN FOUÉRÉ', NULL),
(1008, 'arthurdog.jpg', '      ARTHUR: CHÚ CHÓ KIÊN CƯỜNG', 'Thần Thoại', '2024-05-03', '2024-05-03', 'VXJXNHI59-M', 'ARTHUR THE KING', ' 1 GIỜ 47 PHÚT', '“Arthur The King” dựa trên một câu chuyện có thật của Mikael Lindnord, tay đua từng tham gia chinh phục giải thi đấu thể thao mạo hiểm nhất trên thế giới mang tên Adventure Races Worldwide (ARW) - giải đua  ...', '12:55', 'SIMON CELLAN JONES', 'MARK WAHLBERG, SIMU LIU, JULIET RYLANCE', NULL),
(10013, 'meomap10mang.jpg', '        LỒNG TIẾNG - MÈO MẬP MANG 10 MẠNG', 'Hoạt hình', '2024-04-26', 'MÈO MẬP MANG 10 MẠNG | TRAILER LỒNG TIẾNG Khởi chiếu: 26.04.2024', 'EVKnCK5l2oA', 'DUB - 10 LIVES', '1 GIỜ 28 PHÚT', 'Một chú mèo được nuông chiều tới mức sinh ra ích kỷ, không trân trọng những may mắn mà mình đang tận hưởng khi được Rose - một cô sinh viên tốt bụng cứu giúp và yêu thương. Nhưng tất cả sắp sửa thay đổi khi cậu ta bất cẩn làm mất đi 9 mạng sống của mình.', '10:20,20:30', 'Christopher Jenkins', 'MO GILLIGAN, SIMONE ASHLEY, SOPHIE OKONEDO, ZAYN MALIK, DYLAN LLEWELLYN', NULL),
(10014, 'giataicuangoai.jpg', '    GIA TÀI CỦA NGOẠI', 'Tâm Lý', '2024-06-07', '07/06/2024', 'RK6_EjLS47k', 'How to Make Millions Before Grandma Dies', '2 giờ 7 phút', 'Gia Tài Của Ngoại xoay quanh câu chuyện về M (do Billkin Putthipong thủ vai) là một chàng trai thất nghiệp và đang tìm mọi cách để làm giàu. Một ngày nọ, M nhận ra có một cách làm giàu nhanh chóng: chăm sóc người bà đang mắc ung thư giai đoạn cuối để lấy tài sản thừa kế. Vì vậy, M quyết định đến chăm sóc người bà của mình. Tuy nhiên, trong khoảng thời gian sống cùng bà, M đã nhận ra những điều còn giá trị hơn cả tài sản.', '9:45,11:00,12:45,15:30,17:25,20:30,22:00', ' Pat Boonnitipat', 'Putthipong Assaratanakul (Billkin), Usha Seamkhum, Tontawan Tantivejakul,…', NULL),
(10015, 'Nhunggatraihu_.jpg', '  NHỮNG GÃ TRAI HƯ: CHƠI HAY BỊ XƠI', 'Hài, Hành Động, Phiêu Lưu', '2024-06-07', '07/06/2024', 'JD_LiQHlOeE', 'Bad Boys: Ride or Die', '1 giờ 55 phút', 'Mùa hè này, bom tấn hài hành động Bad Boys đã quay trở lại nhưng lần này có một sự thay đổi lớn: dân chơi Miami hiện đang bị truy nã. Cảnh sát trưởng mà họ kính trọng bị nghi ngờ đã tham gia vào đường dây tham nhũng điều này khiến Mike và Marcus không thể ngồi yên. Từ đây, hàng loạt bất ngờ xảy ra đẩy Mike và Marcus trở thành kẻ bị tình nghi số 01 mà không có cách nào minh oan.', '9:00,10:50,12:45,15:45,17:50,19:30,21:35', 'Adil El Arbi, Bilall Fallah', 'Will Smith, Martin Lawrence, Vanessa Hudgens', NULL),
(10016, 'mongvuot.jpg', '  MÓNG VUỐT', 'Hồi hộp, Kinh Dị', '2024-06-07', '07/06/2024', 'uVuARLQdC8Y', 'Claws', '1 giờ 36 phút', 'Móng Vuốt dẫn dắt câu chuyện đi từ buổi tiệc dã ngoại náo nhiệt của một nhóm bạn đến một kết cục kinh hoàng khi phải đấu tranh sinh tồn với một con ác thú.', '10:00,11:45,13:45,16:00,18:45,19:30,21:00,22:50', ' Lê Thanh Sơn', ' Tuấn Trần, Thảo Tâm, Rocker Nguyễn, Gi A Nguyễn, Quốc Khánh, Naomi, Ceri, Hồng Thanh', NULL),
(10017, 'toiachoanhao.jpg', ' TỘI ÁC HOÀN HẢO', 'Hồi hộp', '2024-05-31', '31/05/2024', '3q0-A-JEs4k', 'STALKER', '1 giờ 43 phút', 'Lợi dụng công việc môi giới bất động sản của mình, Koo Jung-tae thường xuyên đột nhập vào những căn nhà bằng chìa khoá được khách hàng giao để thoả mãn sở thích rình rập và trộm các món đồ không cần thiết. Mọi rắc rối bắt đầu khi anh bí mật theo dõi cuộc sống của Han Sora - cô gái xinh đẹp, nổi tiếng trên mạng xã hội. Đến một ngày, Han Sora trở thành khách hàng của văn phòng môi giới bất động sản mà Koo Jung-tae làm việc. Có được chìa khoá căn hộ của Han Sora, theo “thói quen”, Koo Jung-tae lẻn vào nhà và bất ngờ chứng kiến cảnh Han Sora chết trên sofa. Bị thám tử Oh Young-joo buộc tội giết người, Koo Jung-tae buộc phải tìm kiếm tên tội phạm thực sự và khám phá ra nhiều bí mật động trời phía sau cái chết của Han Sora.', '10:00,11:45,13:45,16:00,18:45,19:30,21:00,22:50', 'Kim Sehwi', 'Byun Yo-han, Shin Hye-sun, Lee El', NULL),
(10018, 'garfield.jpg', '  MÈO BÉO SIÊU QUẬY', 'Hài, Hoạt Hình, Phiêu Lưu', '2024-05-31', 'GARFIELD - MÈO BÉO SIÊU QUẬY - Trailer - DCKC: 31-05-2024', 'hlBA_G5_PGk', 'Garfield', '1 giờ 41 phút', 'Garfield (Chris Pratt) là một chú mèo nổi tiếng khắp thế giới, hướng nội, siêu ghét thứ hai và cực yêu món lasagna bị cuốn vào một chuyến phiêu lưu ngoài trời. Sau cuộc hội ngộ đầy bất ngờ với người cha đã mất từ lâu của mình là chú mèo đường phố lôi thôi Vic - Vic (Samuel L. Jackson), Garfield và người bạn chó Odie bị buộc phải từ bỏ cuộc sống được nuông chiều của mình để tham gia cùng Vic trong một vụ cướp vui nhộn, với nhiều rủi ro.', '9:45,11:00,12:45,15:30,17:25,20:30,22:00', 'Mark Dindal', 'Hannah Waddingham, Chris Pratt, Samuel L. Jackson, Brett Goldstein, Cecily Strong', NULL),
(10019, 'totto-chan_1.jpg', '  TOTTO-CHAN: CÔ BÉ BÊN CỬA SỔ', 'Hoạt Hình', '2024-05-31', '31/05/2024', 'UW_vez2DAGQ', 'TOTTO-CHAN', '1 giờ 54 phút', 'Sau khi không phù hợp với trường tiểu học ban đầu, Totto Chan đi học tại Tomoe Gakuen. Tại đây, cô gặp những học sinh đặc biệt và học được những điều mới mẻ, ngay cả khi Nhật Bản rơi vào chiến tranh.', '9:50,11:30,13:45,15:30,17:00,19:30,22:00', 'Shinnosuke Yakuwa', ' Liliana Ohno, Koji Yakusho, Shun Oguri, Anne Watanabe, Karen Takizawa', NULL),
(10020, 'peenak.jpg', 'NGÔI ĐỀN KỲ QUÁI 4', 'Hài, Kinh Dị', '2024-05-27', ' 27/05/2024', 'w0olAmjfses', 'Pee Nak 4', '1 giờ 51 phút', 'Hồn ma Nak với sức mạnh khủng khiếp nhất, đáng sợ nhất mà bộ đôi mỏ hỗn Balloon & First phải đối mặt để giải cứu cho trai đẹp Min Joon. Liệu hội bạn này sẽ giải được nghiệp mình tạo ra hay sẽ tan rã từ đây?', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 'Phontharis Chotkijsadarsopon', 'Witthawat Rattanaboonbaramee, Bhuripat Vejvongsatechawat, Phiravich Attachitsataporn', NULL),
(10021, 'furiosa.jpg', 'CÂU CHUYỆN TỪ MAX ĐIÊN', 'Hành Động, Phiêu Lưu', '2024-05-24', '24/05/2024', 'XJMuhwVlca4', 'FURIOSA', '2 giờ 28 phút', 'Câu chuyện bắt đầu từ lúc Thế giới sụp đổ, Furiosa phải tự cứu lấy mình để trở về nhà. Một cuộc phiêu lưu hành động độc lập khốc liệt, tiền truyện về quái nữ đồng hành với Max Rockatansky ra rạp 2024.', '9:00,10:50,12:45,15:45,17:50,19:30,21:35', 'George Miller', 'Anya Taylor-Joy, Chris Hemsworth, Nathan Jones', NULL),
(10022, 'nhungnguoibantuongtuong.jpg', 'NHỮNG NGƯỜI BẠN TƯỞNG TƯỢNG', 'Gia đình, Hài', '2024-05-17', '17/05/2024', 'ss2KvK-w6w8', 'Imaginary Friends', '1 giờ 44 phút', 'Bộ phim xoay quanh một cô bé bất ngờ phát hiện ra mình có thể nhìn thấy những người bạn tưởng tượng của mọi người. Và cuộc hành trình bắt đầu khi cô bé sử dụng siêu năng lực của mình để giúp đỡ những người bạn tưởng tượng này tránh khỏi việc bị bỏ rơi và lãng quên bằng cách tìm kiếm, kết nối chúng với những đứa trẻ.', '9:45,11:00,12:45,15:30,17:25,20:30,22:00', ' John Krasinski', 'Ryan Reynolds, Cailey Fleming, John Krasinski', NULL),
(10023, 'hanhtinhkhi.jpg', 'HÀNH TINH KHỈ: VƯƠNG QUỐC MỚI', 'Hành Động, Phiêu Lưu', '2024-05-10', '10/05/2024', 'Z0EL1PDgPS0', 'Planet of the Apes', '2 giờ 24 phút', 'Đạo diễn Wes Ball mang một hơi thở mới đến loạt phim điện ảnh danh tiếng này. Lấy bối cảnh nhiều đời sau sự ra đi của Vua Khỉ Caesar, hành tinh này là nơi loài khỉ thống trị, còn loài người dần lui về trong bóng tối. Khi một thủ lĩnh khỉ có tên Proximus Caesar xây dựng đế chế của mình, chú khỉ trẻ tuổi Noa bắt đầu một hành trình gian khổ, đặt câu hỏi về tất cả những gì anh ta đã biết về quá khứ và đưa ra những lựa chọn định hình lại tương lai cho cả loài khỉ và loài người.', '10:00,11:45,13:45,16:00,18:45,19:30,21:00,22:50', ' Wes Ball', 'Owen Teague, Freya Allan, Kevin Durand, Peter Macon, and William H. Macy', NULL),
(10024, 'vayham.jpg', 'VÂY HÃM: KẺ TRỪNG PHẠT', ' Hành Động, Tội phạm', '2024-04-26', '26/04/2024', 'XTI1j_bgREY', 'The Roundup: Punishment', '1 giờ 49 phút', 'Siêu cớm Ma Seok-do tái xuất để đối đầu với những tội phạm tinh vi trong giới công nghệ. Nắm đấm trứ danh liệu có phát huy được sức mạnh trước liên minh tội phạm của thiên tài công nghệ và ông trùm nhà cái lớn nhất châu Á?', '9:45,11:00,12:45,15:30,17:25,20:30,22:00', 'Heo Myeong Haeng', 'Ma Dong-seok, Kim Mu-yeol, Lee Joo-bin', NULL),
(10025, 'tranchienbaiphelieu.jpg', 'Trận Chiến Bãi Phế Liệu', 'Hoạt Hình', '2024-05-17', '17/05/2024', 'OFB4mrupFX0', 'Haikyu!!', '1 giờ 25 phút', 'Một trong những series manga và anime thể thao về bóng chuyền nổi tiếng nhất mọi thời đại. Cuộc đối đầu bóng chuyền giữa hai đối thủ đầy \"duyên nợ\" Cao trung Karasuno và THPT Nekoma hứa hẹn sẽ vô cùng kịch tính và không kém phần thú vị. Bạn sẽ theo team Quạ hay team Mèo?', '11:00,13:30,15:45,17:00,19:45,21:30,23:00', 'Susumu Mitsunaka', '  ', NULL),
(10026, 'dungmocua.jpg', '  ĐỪNG MỞ CỬA', 'Kinh Dị,Bí Ẩn, Gây Cấn', '2024-06-07', '07/06/2024', 'vM10Wnp8Pd8&t=91s', 'DOOR', '1 giờ 35 phút', 'Yasuko – một phụ nữ nội trợ sống cùng chồng và con trai tại chung cư cảm thấy phiền với các cuộc gọi rác và nhân viên tiếp thị gõ cửa tận nhà. Cô đã đóng sầm cửa vào ngón tay một nhân viên bán hàng dẫn đến chuỗi ngày ác mộng sau đó.', '10:00,11:45,13:45,16:00,18:45,19:30,21:00,22:50', 'Banmei Takahashi', 'Keiko Takahashi, Daijiro Tsutsumi, Shirō Shimomoto, Takuto Yonezu, Masao Ishida', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sap_chieu`
--

CREATE TABLE `sap_chieu` (
  `maphim` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `anh` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `loai` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `tenphim` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `khoichieu` date NOT NULL,
  `mota` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `trailer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `ten` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `daodien` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `dienvien` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `thoiluong` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `mota2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sap_chieu`
--

INSERT INTO `sap_chieu` (`maphim`, `anh`, `loai`, `tenphim`, `khoichieu`, `mota`, `trailer`, `ten`, `daodien`, `dienvien`, `thoiluong`, `mota2`) VALUES
('10001', 'nhungmanhghepcamxuc.jpg', 'Hài, Hoạt Hình, Phiêu Lưu', 'NHỮNG MẢNH GHÉP CẢM XÚC 2', '2024-06-25', '25/06/2024', '9phK0prtuJM', 'Inside Out 2', 'Kelsey Mann', '(Lồng tiếng) Amy Poehler, Maya Hawke, Lewis Black, Phyllis Smith, Tony Hale, Liza Lapira, Ayo Edebiri, Adèle Exarchopoulos, Paul Walter Hauser,....', '     ', 'Cuộc sống tuổi mới lớn của cô bé Riley lại tiếp tục trở nên hỗn loạn hơn bao giờ hết với sự xuất hiện của 4 cảm xúc hoàn toàn mới: Lo u, Ganh Tị, Xấu Hổ, Chán Nản. Mọi chuyện thậm chí còn rối rắm hơn khi nhóm cảm xúc mới này nổi loạn và nhốt nhóm cảm xúc cũ gồm Vui Vẻ, Buồn Bã, Giận Dữ, Sợ Hãi và Chán Ghét lại, khiến cô bé Riley rơi vào những tình huống dở khóc dở cười.'),
('100010', 'deadpoolpng.png', 'Hành Động', 'Deadpool 3: DEADPOOL & WOLVERINE', '2024-07-26', '26/07/20024', 'WXLunaC5nWk', 'Deadpool 3', 'Shawn Levy', 'Josh Brolin, Ryan Reynolds, Morena Baccarin', '2 giờ 10 phút', 'DEADPOOL tung teaser, ấn định ngày trở lại với phần phim thứ 3 mang tên: DEADPOOL & WOLVERINE '),
('100011', 'caybutphepthuat.jpg', 'Hài, Phiêu Lưu', 'HAROLD VÀ CÂY BÚT PHÉP THUẬT', '2024-08-02', '02/08/2024', '4czuJSq9EFA', 'Harold and the purple crayon', 'Carlos Saldanha', 'Zooey Deschanel, Zachary Levi, Camille Guaty', '            ', 'Cốt truyện dựa trên bộ truyện cùng tên - được xuất bản vào năm 1955. Cuốn sách của Crockett Johnson kể về Harold, một cậu bé 4 tuổi, với sức mạnh của cây bút chì màu, đã tạo ra thế giới xung quanh mình. Harold sử dụng cây bút chì màu tím kì diệu của mình để vẽ một cánh cửa dẫn vào Thế giới Thực, nơi anh và những người bạn của mình dấn thân vào một cuộc phiêu lưu mới lạ.'),
('100012', 'alien.jpg', 'Khoa Học Viễn Tưởng, Kinh Dị', 'QUÁI VẬT KHÔNG GIAN', '2024-08-16', '16/08/2024', 'EbODp2rMLno', 'Alien: Romulus', ' Fede Alvarez', 'Cailee Spaeny, Isabela Merced, Archie Renaux', '       ', 'Tiêu đề của bộ phim đề cập đến một sinh vật ngoài Trái Đất hung hăng mang tên Xenomorph tấn công phi hành đoàn của một tàu vũ trụ. '),
('100013', 'masieuquay.jpg', ' Hài, Kinh Dị', 'MA SIÊU QUẬY', '1024-09-06', '06/09/2024', 'HPyIt4RQAwg', ' Beetlejuice Beetlejuice', 'Tim Burton', ' Jenna Ortega, Michael Keaton, Winona Ryder, Monica Bellucci, Jenna Ortega, Willem Dafoe, Justin Theroux   Hài, Kinh Dị', '              ', 'Sau một bi kịch gia đình bất ngờ, ba thế hệ của gia đình Deetz trở về nhà ở Winter River. Vẫn bị ám ảnh bởi Beetlejuice, cuộc sống của Lydia bị đảo lộn khi cô con gái tuổi teen nổi loạn của cô, Astrid, phát hiện ra mô hình bí ẩn của thị trấn trên gác mái và cánh cổng dẫn đến Thế giới bên kia vô tình mở ra. Với những rắc rối đang diễn ra ở cả hai thế giới, chỉ là vấn đề thời gian cho đến khi ai đó gọi tên Beetlejuice ba lần và con quỷ tinh quái quay trở lại để gây ra thương hiệu hỗn loạn của riêng mình.'),
('100014', 'khongnoidieudu.jpg', 'Hồi hộp, Kinh Dị, Tâm Lý', 'KHÔNG NÓI ĐIỀU DỮ', '2024-09-13', '13/09/2024', 'VypozL0dbj4', 'Speak No Evil', 'James Watkins', 'James McAvoy, Mackenzie Davis, Scoot McNairy,...', '             ', 'Một gia đình người Mỹ được mời đến nghỉ cuối tuần tại khu đất nông thôn bình dị của một gia đình người Anh thiện lành mà họ kết bạn trong kỳ nghỉ, câu chuyện bắt đầu khi kỳ nghỉ trong này mơ sớm biến thành một cơn ác mộng tâm lý kinh hoàng.'),
('10002', 'vaythanh.jpg', 'Hành Động', 'CỬU LONG THÀNH TRẠI: VÂY THÀNH', '2024-06-24', '24/06/2024', '4slIl4BFveI', 'Twilight of the Warriors: Walled In', 'Trịnh Bảo Thụy', 'Cổ Thiên Lạc, Hồng Kim Bảo, Nhậm Hiền Tề, Quách Phú Thành, Lâm Phong, Lưu Tuấn Khiêm, Huỳnh Đức Bân, Ngũ Doãn Long, Hồ Tử Đồng, Trương Văn Kiệt', '    ', 'Lạc Quân nhập cảnh trái phép vào Hồng Kông và được Quyền Phong giúp đỡ để tồn tại ở Cửu Long Thành Trại - khu vực phức tạp có rất nhiều băng đảng xã hội đen. Trong lúc gặp nạn họ vô tình phát hiện ra quy luật ngầm giữa sự hỗn loạn phía sau nó. Đứng trước những thế lực tội ác, họ đứng lên chống lại âm mưu đen tối của kẻ thù để giữ lời thề bảo vệ sự bình yên của nơi này.'),
('10003', 'nhung_ke_theo_doi.jpg', 'Bí ẩn, Kinh Dị, Thần thoại', 'NHỮNG KẺ THEO DÕI', '2024-06-25', '25/06/2024', '5SVmDLkqMrQ', 'The Watchers', 'Ishana Shyamalan', 'Dakota Fanning, Georgina Campbell, Oliver Finnegan, Olwen Fouere,…', '     ', 'Theo chân Mina, một họa sĩ 28 tuổi bị lạc trong khu rừng hoang sơ ở phía tây Ireland. Khi Mina tìm được nơi trú ẩn, cô không hề biết rằng mình đã bị mắc kẹt cùng ba người lạ khác, mà tất cả đều đang bị theo dõi và săn lùng bởi những sinh vật bí ẩn mỗi đêm.'),
('10004', 'thaytruta.jpg', 'Hồi hộp, Kinh Dị', 'THẦY TRỪ TÀ', '2024-06-25', '25/06/2024', '8QzL_SODMNk', 'The Exorcist', 'Joshua John Miller', ' Russell Crowe, Ryan Simpkins, Sam Worthington, Chloe Bailey, Adam Goldberg, David Hyde Pierce', '  ', 'Nam diễn viên đoạt giải Oscar Russell Crowe vào vai Anthony (Tony) Miller, một diễn viên với nhiều phiền muộn vừa nhận một vai diễn mới trong một bộ phim kinh dị, siêu nhiên. Tony bắt đầu có những cư xử kì lạ khiến con gái của ông - Lee (Ryan Simpkins) tự hỏi liệu cha của mình có đang dấn thân vào con đường cũ hay có gì đó tồi tệ và đen tối hơn đang đứng đằng sau'),
('10005', 'baynuotmang.jpg', 'Hồi hộp, Tâm Lý', 'BẪY NUỐT MẠNG', '2024-06-26', '26/06/2024', 'pjpKuRaL3FE', 'The plot', ' Lee Yo-sup', 'Gang Dong-won, Lee Moo-saeng, Lee Hyun-wook, Lee Mi-sook, Tang Jun-sang, Kim Hong-pa, Jung Eun-chae,...', '       ', 'Phim mở màn với loạt sự cố chết người gây xôn xao dư luận Hàn Quốc, tuy nhiên, sự thật đằng sau những tai nạn ngẫu nhiên này là một cái “bẫy nuốt mạng” tinh vi của nhóm sát thủ chuyên giết người theo hợp đồng. Đứng đầu là Young Il (Gang Dong-won) cùng các cộng sự bao gồm: cố vấn Jackie (Lee Mi-sook), chuyên gia cải trang (Lee Hyun-woo) và “thực tập” Jum Man (Tang Jun-sang) - thành viên trẻ tuổi nhất đội. Trong một lần đảm nhận nhiệm vụ đầy mạo hiểm là triệt tiêu một chính trị gia cấp cao, Young Il đã phải đối mặt với hàng loạt sự kiện kỳ lạ và đáng ngờ. Khi nhận thấy bản thân chính là mục tiêu tiếp theo của “bẫy nuốt mạng”, Young Il bắt đầu rơi vào tình thế không thể tin tưởng bất kỳ ai. Từ đó, phim mở ra một cuộc loại trừ đẫm máu ly kỳ và hấp dẫn.'),
('10006', 'lilyhill.jpg', 'Tình Cảm', 'NẾU GẶP LẠI EM TRÊN NGỌN ĐỒI HOA NỞ', '2024-06-21', '21/06/2024', 'UEdxgdPB-Eo', ' TILL WE MEET AGAIN ON THE LILY HILL ', 'Yoichi Narita', 'Haruka Fukuhara, Okada Kenshi, Ito Kentaro, Deguchi Natsuki', '2 giờ 7 phút', 'Là một kỳ tích xúc động từ phòng vé Nhật Bản với 3,5 triệu vé được bán ra, bộ phim xoay quanh Yuri, một nữ sinh trung học đã vô tình xuyên không về Nhật Bản 70 năm trước. Tại đây, cô gặp gỡ một chàng trai tên Akira là một phi công cảm tử. Sau những ngày tháng kề bên, Yuri dần đem lòng cảm mến người con trai này.'),
('10007', 'vungdatcamlang.jpg', 'Kinh Dị', 'VÙNG ĐẤT CÂM LẶNG: NGÀY MỘT', '2024-06-28', '28/06/2024', '9wVj8AxpT8A', 'A Quiet Place: Day One', 'Michael Sarnoski', ' Joseph Quinn, Alex Wolff, Djimon Hounsou   Kinh Dị', '          ', 'Lấy bối cảnh thành phố New York ngày đầu thảm họa, Sam cùng chú mèo cưng đang dạo phố thì gặp cảnh bất ngờ. Quái vật đột ngột xuất hiện, cả người dân và chính phủ đều không biết đối phó thế nào. Giữa thành phố New York ồn ào, mỗi cử động đều có thể tạo ra tiếng ồn, hành trình tìm đường sống khó khăn hơn rất nhiều'),
('10008', 'ketrommattrang.jpg', 'Hài, Hoạt Hình, Phiêu Lưu', 'KẺ TRỘM MẶT TRĂNG', '2024-07-05', '05/07/2024', '1EHAxur2a2E', 'Despicable Me 4', 'Chris Renaud, Patrick Delage', 'Steve Carell, Kristen Wiig, Joey King', '             ', 'Gru phải đối mặt với kẻ thù mới là Maxime Le Mal và Valentina đang lên kế hoạch trả thù anh, buộc gia đình anh phải lẩn trốn đi nơi khác. Bên cạnh việc đấu tranh bảo vệ gia đình, Gru đồng thời còn phải tìm ra điểm chung với thành viên mới nhất trong nhà đó là Gru Jr.\r\n'),
('10009', 'locxoaytuthan.jpg', 'Hành Động,Hồi Hộp, Phiêu Lưu', 'LỐC XOÁY TỬ THẦN', '2024-07-19', '19/07/2024', 'rOw9AitiBIs', 'Twisters', '  Lee Isaac Chung', 'Glen Powell, Daisy Edgar-Jones, Anthony Ramos, Kiernan Shipka,…', '                     ', 'Kate Cooper, một nhà săn bão từng trải qua cơn lốc xoáy thời đại học hiện tại đang làm nhà nghiên cứu đặc điểm, hiện tượng của những cơn bão thông qua màn hình tại thành phố New York. Cô được Javi - một người bạn cũ, mời đến một vùng đồng bằng để thử nghiệm hệ thống theo dõi mới mang tính đột phá. Tại đó, cô tình cờ gặp Tyler Owens - một ngôi sao truyền thông mạng xã hội đầy sức quyến rũ, nổi tiếng với việc đăng tải những chuyến phiêu lưu săn bão nghẹt thở cùng với đoàn nhân viên ồn ào, thích thú với những sự nguy hiểm. Khi mùa bão trở nên khắc nghiệt hơn, những hiện tượng kỳ lạ chưa từng thấy trước đây dần được hé lộ. Kate, Tyler và đội nhóm của họ thấy mình bị cuốn vào hệ thống những cơn bão khó lường hội tụ tại trung tâm Oklahoma, tại đây, họ sẽ phải đối mặt với những thử thách chưa từng có để có thể sống sót.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suatchieu`
--

CREATE TABLE `suatchieu` (
  `masuatchieu` int(11) NOT NULL,
  `ngaychieu` date NOT NULL,
  `giochieu` text NOT NULL,
  `maphim` int(11) DEFAULT NULL,
  `tenphim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `suatchieu`
--

INSERT INTO `suatchieu` (`masuatchieu`, `ngaychieu`, `giochieu`, `maphim`, `tenphim`) VALUES
(1, '2024-06-01', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 1001, 'ABIGAIL'),
(2, '2024-06-02', '11:35,12:30,14:00,15:30,18:45,20:00,21:30,22:45', 1001, 'ABIGAIL'),
(3, '2024-06-03', '10:35,11:30,13:45,14:00,18:30,22:45', 1001, 'ABIGAIL'),
(4, '2024-06-04', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 1001, 'ABIGAIL'),
(5, '2024-06-05', '9:30,11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1001, 'ABIGAIL'),
(6, '2024-06-01', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 1005, 'Lật Mặt 7-Một Điều Ước'),
(7, '2024-06-02', '11:35,12:30,14:00,15:30,18:45,20:00,21:30,22:45', 1005, 'Lật Mặt 7-Một Điều Ước'),
(8, '2024-06-03', '9:30,11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1005, 'Lật Mặt 7-Một Điều Ước'),
(9, '2024-06-04', '11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1005, 'Lật Mặt 7-Một Điều Ước'),
(10, '2024-06-05', '9:30,11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1005, 'Lật Mặt 7-Một Điều Ước'),
(11, '2024-06-01', '09:45,10:30,11:15,13:45,15:00,20:30,21:30,22:45', 1006, 'TAROT'),
(12, '2024-06-02', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 1006, 'TAROT'),
(13, '2024-06-03', '09:45,10:30,12:00,11:15,13:45,15:00,20:30,21:30,22:45', 1006, 'TAROT'),
(14, '2024-06-04', '11:35,12:30,14:00,15:30,18:45,20:00,21:30,22:45', 1006, 'TAROT'),
(15, '2024-06-05', '9:30,11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1006, 'TAROT'),
(16, '2024-06-01', '10:30,12:35,15:45,16:30,18:00,19:30,20:45,22:00', 1008, 'ARTHUR: CHÚ CHÓ KIÊN CƯỜNG'),
(17, '2024-06-02', '9:30,11:45,15:45,16:00,18:30,19:30,20:45,22:30', 1008, 'ARTHUR: CHÚ CHÓ KIÊN CƯỜNG'),
(18, '2024-06-03', '9:30,11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1008, 'ARTHUR: CHÚ CHÓ KIÊN CƯỜNG'),
(19, '2024-06-04', '11:45,15:45,16:30,18:00,19:30,20:45,22:00', 1008, 'ARTHUR: CHÚ CHÓ KIÊN CƯỜNG'),
(20, '2024-06-01', '10:30,12:35,15:45,16:30,18:00,19:30,20:45,22:00', 10013, 'LỒNG TIẾNG - MÈO MẬP MANG 10 MẠNG'),
(21, '2024-06-02', '11:45,15:45,16:30,18:00,19:30,20:45,22:00', 10013, 'LỒNG TIẾNG - MÈO MẬP MANG 10 MẠNG'),
(22, '2024-06-03', '10:30,12:35,15:45,16:30,18:00,19:30,20:45,22:00', 10013, 'LỒNG TIẾNG - MÈO MẬP MANG 10 MẠNG'),
(23, '2024-06-04', '10:50,11:45,13:50,15:30,18:45,20:00,21:30,22:45', 10013, 'LỒNG TIẾNG - MÈO MẬP MANG 10 MẠNG');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admin`
--
ALTER TABLE `admin`
  ADD UNIQUE KEY `adminname` (`adminname`(100));

--
-- Chỉ mục cho bảng `anh_banner`
--
ALTER TABLE `anh_banner`
  ADD PRIMARY KEY (`maanh`);

--
-- Chỉ mục cho bảng `dang_ky`
--
ALTER TABLE `dang_ky`
  ADD PRIMARY KEY (`username`);

--
-- Chỉ mục cho bảng `hoa_don`
--
ALTER TABLE `hoa_don`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `lich_chieu`
--
ALTER TABLE `lich_chieu`
  ADD PRIMARY KEY (`ma_chieu`),
  ADD KEY `fk_maphim` (`maphim`);

--
-- Chỉ mục cho bảng `nhan_vien`
--
ALTER TABLE `nhan_vien`
  ADD PRIMARY KEY (`manv`);

--
-- Chỉ mục cho bảng `phan_hoi_khach_hang`
--
ALTER TABLE `phan_hoi_khach_hang`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `phim_dang_chieu`
--
ALTER TABLE `phim_dang_chieu`
  ADD PRIMARY KEY (`maphim`);

--
-- Chỉ mục cho bảng `sap_chieu`
--
ALTER TABLE `sap_chieu`
  ADD PRIMARY KEY (`maphim`);

--
-- Chỉ mục cho bảng `suatchieu`
--
ALTER TABLE `suatchieu`
  ADD PRIMARY KEY (`masuatchieu`),
  ADD KEY `maphim` (`maphim`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `hoa_don`
--
ALTER TABLE `hoa_don`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `phan_hoi_khach_hang`
--
ALTER TABLE `phan_hoi_khach_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `suatchieu`
--
ALTER TABLE `suatchieu`
  MODIFY `masuatchieu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `lich_chieu`
--
ALTER TABLE `lich_chieu`
  ADD CONSTRAINT `fk_maphim` FOREIGN KEY (`maphim`) REFERENCES `phim_dang_chieu` (`maphim`);

--
-- Các ràng buộc cho bảng `suatchieu`
--
ALTER TABLE `suatchieu`
  ADD CONSTRAINT `suatchieu_ibfk_1` FOREIGN KEY (`maphim`) REFERENCES `phim_dang_chieu` (`maphim`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
