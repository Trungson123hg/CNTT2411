-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 26, 2026 lúc 01:24 AM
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
-- Cơ sở dữ liệu: `futurephone`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `IdCTDH` int(11) NOT NULL,
  `IdHD` int(11) NOT NULL,
  `Id` varchar(50) NOT NULL,
  `SoLuong` int(11) DEFAULT NULL,
  `NgayDat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietsanpham`
--

CREATE TABLE `chitietsanpham` (
  `Id` varchar(50) NOT NULL,
  `ManHinh` varchar(100) DEFAULT NULL,
  `CongNgheManHinh` varchar(100) DEFAULT NULL,
  `Camera` varchar(150) DEFAULT NULL,
  `Chip` varchar(100) DEFAULT NULL,
  `BoNhoTrong` varchar(50) DEFAULT NULL,
  `Ram` varchar(50) DEFAULT NULL,
  `Pin` varchar(50) DEFAULT NULL,
  `DoPhanGiaiManHinh` varchar(100) DEFAULT NULL,
  `TinhNangManHinh` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietsanpham`
--

INSERT INTO `chitietsanpham` (`Id`, `ManHinh`, `CongNgheManHinh`, `Camera`, `Chip`, `BoNhoTrong`, `Ram`, `Pin`, `DoPhanGiaiManHinh`, `TinhNangManHinh`) VALUES
('iphone11', '6.1 inch', 'LCD', '12MP', 'A13', '64GB', '4GB', '3110mAh', '1792x828', '60Hz'),
('iphone12', '6.1 inch', 'OLED', '12MP', 'A14', '64GB', '4GB', '2815mAh', '2532x1170', 'HDR'),
('iphone13', '6.1 inch', 'OLED', '12MP', 'A15', '128GB', '4GB', '3095mAh', '2532x1170', 'HDR'),
('iphone14', '6.1 inch', 'OLED', '48MP', 'A16', '128GB', '6GB', '3200mAh', '2556x1179', 'HDR'),
('iphone15', '6.7 inch', 'OLED', '48MP', 'A17 Pro', '256GB', '8GB', '4441mAh', '2796x1290', '120Hz'),
('oppo_findx6', '6.74 inch', 'AMOLED', '50MP', 'Dimensity 9200', '256GB', '12GB', '4800mAh', '2772x1240', '120Hz'),
('oppo_findx7', '6.78 inch', 'AMOLED', '50MP', 'Dimensity 9300', '256GB', '12GB', '5000mAh', '2780x1264', '120Hz'),
('oppo_reno10', '6.7 inch', 'AMOLED', '64MP', 'Snapdragon 778G', '256GB', '8GB', '4600mAh', '2412x1080', '120Hz'),
('oppo_reno8', '6.4 inch', 'AMOLED', '50MP', 'Dimensity 1300', '256GB', '8GB', '4500mAh', '2400x1080', '90Hz'),
('oppo_reno9', '6.7 inch', 'AMOLED', '64MP', 'Snapdragon 778G', '256GB', '8GB', '4500mAh', '2412x1080', '90Hz'),
('s20', '6.2 inch', 'AMOLED', '64MP', 'Exynos 990', '128GB', '8GB', '4000mAh', '3200x1440', '120Hz'),
('s21', '6.2 inch', 'AMOLED', '64MP', 'Exynos 2100', '128GB', '8GB', '4000mAh', '2400x1080', '120Hz'),
('s22', '6.1 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 1', '128GB', '8GB', '3700mAh', '2340x1080', '120Hz'),
('s23', '6.1 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 2', '256GB', '8GB', '3900mAh', '2340x1080', '120Hz'),
('s24', '6.2 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 3', '256GB', '8GB', '4000mAh', '2340x1080', '120Hz'),
('vivo_v27', '6.78 inch', 'AMOLED', '50MP', 'Dimensity 7200', '256GB', '8GB', '4600mAh', '2400x1080', '120Hz'),
('vivo_v29', '6.78 inch', 'AMOLED', '50MP', 'Snapdragon 778G', '256GB', '8GB', '4600mAh', '2800x1260', '120Hz'),
('vivo_x100', '6.78 inch', 'AMOLED', '50MP', 'Dimensity 9300', '256GB', '12GB', '5000mAh', '2800x1260', '120Hz'),
('vivo_x80', '6.78 inch', 'AMOLED', '50MP', 'Dimensity 9000', '256GB', '12GB', '4500mAh', '2400x1080', '120Hz'),
('vivo_x90', '6.78 inch', 'AMOLED', '50MP', 'Dimensity 9200', '256GB', '12GB', '4810mAh', '2800x1260', '120Hz'),
('xiaomi10', '6.67 inch', 'AMOLED', '108MP', 'Snapdragon 865', '128GB', '8GB', '4780mAh', '2340x1080', '90Hz'),
('xiaomi11', '6.81 inch', 'AMOLED', '108MP', 'Snapdragon 888', '256GB', '8GB', '4600mAh', '3200x1440', '120Hz'),
('xiaomi12', '6.28 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 1', '256GB', '8GB', '4500mAh', '2400x1080', '120Hz'),
('xiaomi13', '6.36 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 2', '256GB', '8GB', '4500mAh', '2400x1080', '120Hz'),
('xiaomi14', '6.36 inch', 'AMOLED', '50MP', 'Snapdragon 8 Gen 3', '256GB', '12GB', '4610mAh', '2670x1200', '120Hz');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `IdHD` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `trangthai` varchar(50) DEFAULT 'ChuaXuLy',
  `diachicangiao` varchar(255) DEFAULT NULL,
  `ngaydat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichsuthaotac`
--

CREATE TABLE `lichsuthaotac` (
  `IdLS` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `ThaoTac` enum('ThemDienThoai','SuaDienThoai','XoaDienThoai') NOT NULL,
  `IdSP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `Id` varchar(50) NOT NULL,
  `TenSP` varchar(100) NOT NULL,
  `Hang` varchar(100) NOT NULL,
  `NgayRaMat` date DEFAULT NULL,
  `Gia` int(11) DEFAULT NULL,
  `SoLuong` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`Id`, `TenSP`, `Hang`, `NgayRaMat`, `Gia`, `SoLuong`) VALUES
('iphone11', 'iPhone 11', 'Apple', '2019-09-20', 12000000, 10),
('iphone12', 'iPhone 12', 'Apple', '2020-10-23', 15000000, 10),
('iphone13', 'iPhone 13', 'Apple', '2021-09-20', 20000000, 10),
('iphone14', 'iPhone 14 Pro', 'Apple', '2022-09-16', 28000000, 10),
('iphone15', 'iPhone 15 Pro Max', 'Apple', '2023-09-15', 35000000, 10),
('oppo_findx6', 'Oppo Find X6', 'Oppo', '2023-03-21', 15000000, 10),
('oppo_findx7', 'Oppo Find X7', 'Oppo', '2024-01-10', 17000000, 10),
('oppo_reno10', 'Oppo Reno10', 'Oppo', '2023-07-01', 12000000, 10),
('oppo_reno8', 'Oppo Reno8', 'Oppo', '2022-07-18', 9000000, 10),
('oppo_reno9', 'Oppo Reno9', 'Oppo', '2022-11-24', 10000000, 10),
('s20', 'Samsung Galaxy S20', 'Samsung', '2020-03-06', 12000000, 10),
('s21', 'Samsung Galaxy S21', 'Samsung', '2021-01-29', 15000000, 10),
('s22', 'Samsung Galaxy S22', 'Samsung', '2022-02-09', 18000000, 10),
('s23', 'Samsung Galaxy S23', 'Samsung', '2023-02-01', 21000000, 10),
('s24', 'Samsung Galaxy S24', 'Samsung', '2024-01-17', 26000000, 10),
('vivo_v27', 'Vivo V27', 'Vivo', '2023-03-01', 9000000, 10),
('vivo_v29', 'Vivo V29', 'Vivo', '2023-08-01', 11000000, 10),
('vivo_x100', 'Vivo X100', 'Vivo', '2024-01-15', 16500000, 10),
('vivo_x80', 'Vivo X80', 'Vivo', '2022-04-25', 12000000, 10),
('vivo_x90', 'Vivo X90', 'Vivo', '2023-01-01', 14000000, 10),
('xiaomi10', 'Xiaomi 10', 'Xiaomi', '2020-02-13', 10000000, 10),
('xiaomi11', 'Xiaomi 11', 'Xiaomi', '2020-12-28', 12000000, 10),
('xiaomi12', 'Xiaomi 12', 'Xiaomi', '2021-12-28', 14000000, 10),
('xiaomi13', 'Xiaomi 13', 'Xiaomi', '2022-12-11', 16000000, 10),
('xiaomi14', 'Xiaomi 14', 'Xiaomi', '2023-11-20', 18000000, 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gmail` varchar(100) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `sdt` varchar(15) DEFAULT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`username`, `password`, `gmail`, `diachi`, `sdt`, `role`) VALUES
('admin', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'admin@gmail.com', '123 Đường ABC, Cần Thơ', '0912345678', 'admin');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`IdCTDH`),
  ADD KEY `FK_ChiTietDonHang_DonHang` (`IdHD`),
  ADD KEY `FK_ChiTietDonHang_SanPham` (`Id`);

--
-- Chỉ mục cho bảng `chitietsanpham`
--
ALTER TABLE `chitietsanpham`
  ADD PRIMARY KEY (`Id`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`IdHD`),
  ADD KEY `FK_DonHang_TaiKhoan` (`username`);

--
-- Chỉ mục cho bảng `lichsuthaotac`
--
ALTER TABLE `lichsuthaotac`
  ADD PRIMARY KEY (`IdLS`),
  ADD KEY `FK_LichSuThaoTac_TaiKhoan` (`username`),
  ADD KEY `FK_LichSuThaoTac_SanPham` (`IdSP`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`Id`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `IdCTDH` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `IdHD` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lichsuthaotac`
--
ALTER TABLE `lichsuthaotac`
  MODIFY `IdLS` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `FK_ChiTietDonHang_DonHang` FOREIGN KEY (`IdHD`) REFERENCES `donhang` (`IdHD`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_ChiTietDonHang_SanPham` FOREIGN KEY (`Id`) REFERENCES `sanpham` (`Id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `chitietsanpham`
--
ALTER TABLE `chitietsanpham`
  ADD CONSTRAINT `FK_ChiTietSanPham_SanPham` FOREIGN KEY (`Id`) REFERENCES `sanpham` (`Id`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `FK_DonHang_TaiKhoan` FOREIGN KEY (`username`) REFERENCES `taikhoan` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `lichsuthaotac`
--
ALTER TABLE `lichsuthaotac`
  ADD CONSTRAINT `FK_LichSuThaoTac_SanPham` FOREIGN KEY (`IdSP`) REFERENCES `sanpham` (`Id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_LichSuThaoTac_TaiKhoan` FOREIGN KEY (`username`) REFERENCES `taikhoan` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
