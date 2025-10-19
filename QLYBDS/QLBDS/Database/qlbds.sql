-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3307
-- Thời gian đã tạo: Th10 19, 2025 lúc 04:40 PM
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
-- Cơ sở dữ liệu: `qlbds`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `batdongsan`
--

CREATE TABLE `batdongsan` (
  `id` int(11) NOT NULL,
  `diaChi` varchar(255) NOT NULL,
  `quanHuyen_id` int(11) NOT NULL,
  `tenChuNha` varchar(100) DEFAULT NULL,
  `soDienThoai` varchar(15) DEFAULT NULL,
  `dienTich` decimal(10,2) NOT NULL,
  `soTang` int(11) NOT NULL,
  `matTien` decimal(10,2) NOT NULL,
  `giaThue` decimal(15,2) NOT NULL,
  `hoaHong` decimal(5,2) NOT NULL,
  `thongTin` text DEFAULT NULL,
  `trangThai_id` int(11) NOT NULL,
  `cheDoHienThi` enum('public','private') NOT NULL DEFAULT 'public',
  `nguonHang` varchar(100) DEFAULT 'Admin',
  `ngayTao` timestamp NOT NULL DEFAULT current_timestamp(),
  `capNhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `batdongsan`
--

INSERT INTO `batdongsan` (`id`, `diaChi`, `quanHuyen_id`, `tenChuNha`, `soDienThoai`, `dienTich`, `soTang`, `matTien`, `giaThue`, `hoaHong`, `thongTin`, `trangThai_id`, `cheDoHienThi`, `nguonHang`, `ngayTao`, `capNhat`) VALUES
(4, 'Nhà 4 Triều Khúc', 9, 'Chủ nhà 4', '0123456789', 50.00, 5, 20.00, 50.00, 30.00, NULL, 1, 'public', 'Admin', '2025-09-02 16:58:12', '2025-09-02 16:58:12'),
(5, 'Nhà 4 Triều Khúc', 9, 'Chủ nhà 4', '0123456789', 50.00, 5, 20.00, 50.00, 30.00, NULL, 1, 'public', 'Admin', '2025-09-02 16:59:26', '2025-09-02 16:59:26'),
(6, 'Nhà 5 Triều Khúc', 18, 'Chủ nhà 5', '0123456789', 50.00, 10, 50.00, 20.00, 50.00, 'fgdfggfgfg', 1, 'public', 'Admin', '2025-09-03 16:40:08', '2025-09-03 16:40:08'),
(7, 'fdfdf', 11, 'dfdfdfdfdf', '0382752110', 100.00, 10, 30.00, 100.00, 20.00, NULL, 1, 'public', 'Admin', '2025-09-03 17:05:58', '2025-09-03 17:05:58'),
(8, 'Nhà 11 Triều Khúc', 1, 'Chủ nhà 4', '0382752110', 20.00, 100, 30.00, 167.00, 20.00, NULL, 1, 'public', 'Admin', '2025-09-03 17:09:26', '2025-09-03 17:09:26'),
(9, 'Nhà 11 Triều Khúc', 1, 'Chủ nhà 4', '0382752110', 20.00, 100, 30.00, 167.00, 20.00, NULL, 1, 'public', 'Admin', '2025-09-03 17:09:52', '2025-09-03 17:09:52'),
(10, 'Nhà 12 Triều Khúc', 11, 'rsdfsf', '0123456789', 12.00, 12, 21.00, 12.00, 12.00, NULL, 1, 'public', 'Admin', '2025-09-03 17:10:22', '2025-09-03 17:10:22'),
(11, '100 Nguyễn Trãi', 9, 'Chủ nhà ngày 8/9/25', NULL, 50.00, 5, 20.00, 100.00, 20.00, 'Test thông tin ngày 8/9/25', 1, 'public', 'Đào Anh Tú', '2025-09-08 06:32:59', '2025-09-09 20:03:26'),
(12, '28 Tây Sơn, Đống Đa, Hà Nội Cập nhật ngày 10/9/2025', 6, 'Test chủ nhà', '0924998811', 50.00, 2, 10.00, 35.00, 20.00, 'Test thông tin ngày 10/9/2025', 1, 'public', 'Đào Anh Tú', '2025-09-08 06:40:09', '2025-09-09 19:47:44'),
(13, '30 Tây Sơn, Đống Đa, Hà Nội Cập nhật 10/9/25', 11, 'Test chủ nhà', '0924888888', 100.00, 3, 32.00, 75.00, 20.00, 'Test thông tin fhjdklfjsdflf', 1, 'public', 'Đào Anh Tú', '2025-09-08 06:44:10', '2025-09-09 23:32:53'),
(14, '245 HỒ TÙNG MẬU - CẦU GIẤY', 5, 'Chị Vân', NULL, 110.00, 1, 8.00, 28.00, 50.00, 'Tòa nhà 9 tầng cho thuê tầng 1 thông sàn, riêng biệt, các tầng trên đi từ hầm. Cho thuê KD sạch sẽ.', 1, 'public', 'Đào Anh Tú', '2025-09-10 01:09:44', '2025-09-09 20:10:07'),
(15, '107 XUÂN DIỆU - TÂY HỒ', 3, 'Anh Lâm', '', 140.00, 7, 7.00, 145.00, 50.00, 'Cho thuê cả nhà riêng biệt, có hầm có thang máy, cho thuê KD mọi mô hình, nhà hàng chủ đã đồng ý. Thanh toán 6 cọc 1. Giá nếu thiện chí chủ giảm tiếp.\r\nTầng 1,2 đã cho thuê, hiện còn tầng 3,4,5,6 giá 13 triệu/sàn. HH 1 tháng.', 1, 'public', 'Đào Anh Tú', '2025-09-10 01:11:31', '2025-09-10 01:11:31'),
(16, '139 HỒNG TIẾN - LONG BIÊN', 4, '', '', 500.00, 7, 13.00, 300.00, 50.00, 'Cho thuê cả tòa có thang máy vị trí đẹp ngay gần BV Tâm Anh. Cho thuê KD mọi mô hình, thanh toán 6 cọc 1.', 1, 'public', 'Đào Anh Tú', '2025-09-10 01:13:22', '2025-09-10 01:13:22'),
(17, 'SN 16A NGÕ 46 VĂN HỘI - BẮC TỪ LIÊM', 11, 'Anh Đức', '', 220.00, 1, 4.00, 10.50, 10.00, 'nhượng quán Café sân vườn + working space rất Chill gồm 130m2 trong nhà + 90m2 sân vườn. Cổng vào bé nhưng bên trong rất rộng, bề ngang bên trong 10m. Giá nhượng 190 triệu, quán đảm bảo luôn có lãi. Có chỗ để xe riêng cho khách. Dẫn khách tế nhị, không làm ảnh hưởng nhân viên.', 1, 'public', 'Đào Anh Tú', '2025-09-10 01:16:32', '2025-09-10 01:16:32'),
(18, 'SN 2 NGÕ 1 NGUYỄN THỊ ĐỊNH - CẦU GIẤY', 5, NULL, NULL, 60.00, 4, 5.00, 37.00, 10.00, 'Sang nhượng quán ăn full đồ giá 300 triệu. HĐ ký mới, thanh toán 4 cọc 1.', 1, 'public', 'Đào Anh Tú', '2025-09-10 01:19:45', '2025-09-11 03:10:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hinhanhbatdongsan`
--

CREATE TABLE `hinhanhbatdongsan` (
  `id` int(11) NOT NULL,
  `batDongSan_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `upload_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hinhanhbatdongsan`
--

INSERT INTO `hinhanhbatdongsan` (`id`, `batDongSan_id`, `image_path`, `upload_at`) VALUES
(1, 5, '/QLBDS/public/uploads/rd/imgs/20250902/68b7226e1c6f7.png', '2025-09-02 16:59:26'),
(2, 5, '/QLBDS/public/uploads/rd/imgs/20250902/68b7226e1cf5c.png', '2025-09-02 16:59:26'),
(3, 5, '/QLBDS/public/uploads/rd/imgs/20250902/68b7226e1d6fa.png', '2025-09-02 16:59:26'),
(4, 6, '/QLBDS/public/uploads/rd/imgs/20250903/68b86f68a6f96.png', '2025-09-03 16:40:08'),
(5, 6, '/QLBDS/public/uploads/rd/imgs/20250903/68b86f68a7814.png', '2025-09-03 16:40:08'),
(6, 6, '/QLBDS/public/uploads/rd/imgs/20250903/68b86f68a80cb.png', '2025-09-03 16:40:08'),
(7, 9, '/QLBDS/public/uploads/rd/imgs/20250903/68b876603e3a9.jfif', '2025-09-03 17:09:52'),
(8, 9, '/QLBDS/public/uploads/rd/imgs/20250903/68b876603ef3a.jpg', '2025-09-03 17:09:52'),
(9, 9, '/QLBDS/public/uploads/rd/imgs/20250903/68b876603fc59.png', '2025-09-03 17:09:52'),
(10, 10, '/QLBDS/public/uploads/rd/imgs/20250903/68b8767e47dd6.jfif', '2025-09-03 17:10:22'),
(11, 10, '/QLBDS/public/uploads/rd/imgs/20250903/68b8767e48ac4.jpg', '2025-09-03 17:10:22'),
(12, 10, '/QLBDS/public/uploads/rd/imgs/20250903/68b8767e496b1.png', '2025-09-03 17:10:22'),
(13, 11, '/QLBDS/public/uploads/rd/imgs/20250908/68be789ba6217.jpg', '2025-09-08 06:32:59'),
(14, 11, '/QLBDS/public/uploads/rd/imgs/20250908/68be789ba691d.jpg', '2025-09-08 06:32:59'),
(15, 11, '/QLBDS/public/uploads/rd/imgs/20250908/68be789ba6d3e.jpg', '2025-09-08 06:32:59'),
(16, 12, '/QLBDS/public/uploads/rd/imgs/20250908/68be7a493f226.jpg', '2025-09-08 06:40:09'),
(17, 12, '/QLBDS/public/uploads/rd/imgs/20250908/68be7a493fa49.jpg', '2025-09-08 06:40:09'),
(18, 12, '/QLBDS/public/uploads/rd/imgs/20250908/68be7a49401b5.jpg', '2025-09-08 06:40:09'),
(19, 13, '/QLBDS/public/uploads/rd/imgs/20250908/68be7b3a42740.jpg', '2025-09-08 06:44:10'),
(20, 13, '/QLBDS/public/uploads/rd/imgs/20250908/68be7b3a42dab.jpg', '2025-09-08 06:44:10'),
(21, 13, '/QLBDS/public/uploads/rd/imgs/20250908/68be7b3a433a1.jpg', '2025-09-08 06:44:10'),
(23, 11, '/QLBDS/public/uploads/rd/imgs/20250910/68c0ce5e87d83.png', '2025-09-10 01:03:26'),
(24, 16, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d0b2d54f4.jpg', '2025-09-10 01:13:22'),
(25, 17, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d1706cbf4.jpeg', '2025-09-10 01:16:32'),
(26, 17, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d1706d651.jpeg', '2025-09-10 01:16:32'),
(27, 17, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d1706e11a.jpeg', '2025-09-10 01:16:32'),
(28, 17, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d1706eb52.jpeg', '2025-09-10 01:16:32'),
(29, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d23197c25.jpeg', '2025-09-10 01:19:45'),
(30, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d231985ec.jpeg', '2025-09-10 01:19:45'),
(31, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d231990cb.jpeg', '2025-09-10 01:19:45'),
(32, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d231999e2.jpeg', '2025-09-10 01:19:45'),
(34, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d2319af88.jpeg', '2025-09-10 01:19:45'),
(35, 18, '/QLBDS/public/uploads/rd/imgs/20250910/68c0d2319b8e0.jpeg', '2025-09-10 01:19:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quanhuyen`
--

CREATE TABLE `quanhuyen` (
  `id` int(11) NOT NULL,
  `tenQuan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `quanhuyen`
--

INSERT INTO `quanhuyen` (`id`, `tenQuan`) VALUES
(1, 'Ba Đình'),
(18, 'Ba Vì'),
(11, 'Bắc Từ Liêm'),
(5, 'Cầu Giấy'),
(24, 'Chương Mỹ'),
(20, 'Đan Phượng'),
(14, 'Đông Anh'),
(6, 'Đống Đa'),
(15, 'Gia Lâm'),
(10, 'Hà Đông'),
(7, 'Hai Bà Trưng'),
(21, 'Hoài Đức'),
(2, 'Hoàn Kiếm'),
(8, 'Hoàng Mai'),
(4, 'Long Biên'),
(17, 'Mê Linh'),
(29, 'Mỹ Đức'),
(12, 'Nam Từ Liêm'),
(27, 'Phú Xuyên'),
(19, 'Phúc Thọ'),
(22, 'Quốc Oai'),
(13, 'Sóc Sơn'),
(30, 'Sơn Tây'),
(3, 'Tây Hồ'),
(23, 'Thạch Thất'),
(25, 'Thanh Oai'),
(16, 'Thanh Trì'),
(9, 'Thanh Xuân'),
(26, 'Thường Tín'),
(28, 'Ứng Hòa');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trangthai`
--

CREATE TABLE `trangthai` (
  `id` int(11) NOT NULL,
  `tenTrangThai` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `trangthai`
--

INSERT INTO `trangthai` (`id`, `tenTrangThai`) VALUES
(1, 'Còn hàng'),
(2, 'Hết hàng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','user') NOT NULL DEFAULT 'user',
  `login_attempts` int(11) DEFAULT 0,
  `lockout_time` datetime DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `fullname`, `password`, `role`, `login_attempts`, `lockout_time`, `remember_token`, `reset_token`, `reset_expiry`, `created_at`) VALUES
(1, 'admindaoanhtu', 'daotu2110@gmail.com', 'Đào Anh Tú', '$2y$10$uvza8tP0c7pbxV3afH/g1utsTd59i9UKcNwpHBOw0Cqt4cIVNMiw6', 'admin', 0, NULL, '$2y$10$iq10QoqROM2IfuXPZi3YqOHxgnFd0LeopzJ.jSdUIJ.ibWsfqn1uG', NULL, NULL, '2025-09-06 17:55:53'),
(2, 'userdaoanhtu', 'sendmail2110@gmail.com', 'Đào Anh Tú', '$2y$10$uvza8tP0c7pbxV3afH/g1utsTd59i9UKcNwpHBOw0Cqt4cIVNMiw6', 'user', 0, NULL, NULL, NULL, NULL, '2025-09-10 00:37:56'),
(3, 'nguyenmanhtuanadmin', 'nguyenmanhtuan@gmail.com', 'Nguyễn Mạnh Tuân', '$2y$10$wPcThaeiiITKp.249dHlde9Gv3sGizLwYC.XYUWkXTPbAAP7B/rrO', 'admin', 0, NULL, NULL, NULL, NULL, '2025-09-11 07:20:33'),
(4, 'nguyenmanhtuanmanager', 'nguyenmanhtuanquanly@gmail.com', 'Quản lý Nguyễn Mạnh Tuân', '$2y$10$8RrE7quyfwLkwJnPyN1A9.WbdOUwcKLiEdJ5Tg8k2mwD9oWCASPgu', 'manager', 0, NULL, NULL, NULL, NULL, '2025-09-11 07:33:37');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `batdongsan`
--
ALTER TABLE `batdongsan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quanHuyen_id` (`quanHuyen_id`),
  ADD KEY `trangThai_id` (`trangThai_id`);

--
-- Chỉ mục cho bảng `hinhanhbatdongsan`
--
ALTER TABLE `hinhanhbatdongsan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batDongSan_id` (`batDongSan_id`);

--
-- Chỉ mục cho bảng `quanhuyen`
--
ALTER TABLE `quanhuyen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenQuan` (`tenQuan`);

--
-- Chỉ mục cho bảng `trangthai`
--
ALTER TABLE `trangthai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenTrangThai` (`tenTrangThai`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `batdongsan`
--
ALTER TABLE `batdongsan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `hinhanhbatdongsan`
--
ALTER TABLE `hinhanhbatdongsan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `quanhuyen`
--
ALTER TABLE `quanhuyen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `trangthai`
--
ALTER TABLE `trangthai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `batdongsan`
--
ALTER TABLE `batdongsan`
  ADD CONSTRAINT `batdongsan_ibfk_1` FOREIGN KEY (`quanHuyen_id`) REFERENCES `quanhuyen` (`id`),
  ADD CONSTRAINT `batdongsan_ibfk_2` FOREIGN KEY (`trangThai_id`) REFERENCES `trangthai` (`id`);

--
-- Các ràng buộc cho bảng `hinhanhbatdongsan`
--
ALTER TABLE `hinhanhbatdongsan`
  ADD CONSTRAINT `hinhanhbatdongsan_ibfk_1` FOREIGN KEY (`batDongSan_id`) REFERENCES `batdongsan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
