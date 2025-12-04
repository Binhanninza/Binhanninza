-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th12 03, 2025 lúc 06:45 PM
-- Phiên bản máy phục vụ: 10.6.23-MariaDB-cll-lve
-- Phiên bản PHP: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vietrust_Hosting`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `status`, `created_at`) VALUES
(2, 1, 2, 'Hi mng', 1, '2025-12-02 11:11:05'),
(3, 1, 3, 'Đùa à =)))', 1, '2025-12-02 12:56:16'),
(4, 1, 2, 'Alo', 1, '2025-12-02 14:20:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mission_id` int(11) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(50) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `short_link` text DEFAULT NULL,
  `is_revoked` int(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `history`
--

INSERT INTO `history` (`id`, `user_id`, `mission_id`, `amount`, `created_at`, `ip_address`, `code`, `short_link`, `is_revoked`) VALUES
(1, 2, 2, 400, '2025-12-01 21:32:51', NULL, NULL, NULL, 0),
(2, 2, 2, 400, '2025-12-01 21:50:32', NULL, NULL, NULL, 0),
(3, 2, 2, 400, '2025-12-02 17:19:47', NULL, NULL, NULL, 0),
(4, 2, 4, 400, '2025-12-02 17:35:03', NULL, NULL, NULL, 0),
(5, 3, 4, 400, '2025-12-02 19:59:26', NULL, NULL, NULL, 0),
(6, 3, 2, 400, '2025-12-02 20:03:35', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `missions`
--

CREATE TABLE `missions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `link_original` text NOT NULL,
  `link_short` text NOT NULL,
  `code` varchar(50) NOT NULL,
  `reward` decimal(10,0) DEFAULT 500,
  `status` tinyint(1) DEFAULT 1,
  `daily_limit` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `missions`
--

INSERT INTO `missions` (`id`, `name`, `link_original`, `link_short`, `code`, `reward`, `status`, `daily_limit`) VALUES
(2, 'Máy chủ 1', 'https://link4m.co/api-shorten/v2?api={token}&url={link}', '65756e9ca8526e213469c9af', '519027', 400, 1, 2),
(4, 'Máy chủ 2', 'https://site2s.com/api?api={token}&url={link}', 'd59654f925eb8830f1eb7b1aba6753f5d3459ed6', '498169', 400, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mission_keys`
--

CREATE TABLE `mission_keys` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mission_id` int(11) NOT NULL,
  `key_code` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `short_link` varchar(255) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `likes` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `posts`
--

INSERT INTO `posts` (`id`, `content`, `image`, `likes`, `created_at`) VALUES
(1, 'Đường tình anh thua\r\nĐường tàu anh phá\r\nAnh ăn rau má\r\nVới cả nem chua... ', 'assets/uploads/1764673170_1764404006251.jpg', 188, '2025-12-02 10:59:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mission_id` int(11) NOT NULL,
  `reason` varchar(50) NOT NULL,
  `note` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `mission_id`, `reason`, `note`, `created_at`) VALUES
(6, 2, 4, 'Link lỗi', '', '2025-12-03 05:18:33');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) NOT NULL DEFAULT 'VIETRUST MMO',
  `site_title` varchar(255) NOT NULL DEFAULT 'Hệ thống kiếm tiền Online uy tín số 1',
  `site_description` text DEFAULT NULL,
  `site_keywords` text DEFAULT NULL,
  `min_withdraw` int(11) NOT NULL DEFAULT 10000,
  `tele_support` varchar(100) DEFAULT 'https://t.me/admin',
  `maintenance_mode` int(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_title`, `site_description`, `site_keywords`, `min_withdraw`, `tele_support`, `maintenance_mode`, `updated_at`) VALUES
(1, 'VIETRUST', 'Hệ thống kiếm tiền Online uy tín số 1', 'Website kiếm tiền online, vượt link rút gọn uy tín.', 'mmo, kiem tien, rut gon link', 10000, 'https://t.me/admin', 0, '2025-12-02 14:43:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `money` decimal(15,0) DEFAULT 0,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `lv` int(11) NOT NULL DEFAULT 1,
  `reputation` int(11) NOT NULL DEFAULT 100,
  `exp` int(11) NOT NULL DEFAULT 0,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `referred_by` int(11) DEFAULT 0,
  `avatar` varchar(255) NOT NULL DEFAULT '/assets/img/avatars/1.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `money`, `ip_address`, `created_at`, `lv`, `reputation`, `exp`, `email`, `phone`, `referred_by`, `avatar`) VALUES
(2, 'Binhandayma', '5c6e962d5a914eb7f2f077d265d3d9fe', 13425, '125.212.159.233', '2025-11-30 11:54:39', 9, 97, 70, NULL, NULL, 0, 'https://i.ibb.co/CK5K0dpM/1764404006251.jpg'),
(3, 'Daoloan', '25f9e794323b453885f5181f1b624d0b', 800, '125.212.159.159', '2025-11-30 20:50:57', 1, 100, 10, NULL, NULL, 0, '/assets/img/avatars/1.png'),
(4, 'Nvadzuts1', 'c701ff1a22adca83504fdeffca08c98b', 0, '113.185.45.57', '2025-12-01 19:46:03', 1, 100, 0, NULL, NULL, 0, '/assets/img/avatars/1.png');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `withdraws`
--

CREATE TABLE `withdraws` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `method` varchar(50) NOT NULL,
  `account_number` varchar(100) NOT NULL,
  `account_name` varchar(100) NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `withdraws`
--

INSERT INTO `withdraws` (`id`, `user_id`, `amount`, `method`, `account_number`, `account_name`, `status`, `created_at`) VALUES
(1, 2, 10000, 'MOMO', '0123456789', 'LON', 0, '2025-12-03 05:30:09');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `mission_keys`
--
ALTER TABLE `mission_keys`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `withdraws`
--
ALTER TABLE `withdraws`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `missions`
--
ALTER TABLE `missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `mission_keys`
--
ALTER TABLE `mission_keys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `withdraws`
--
ALTER TABLE `withdraws`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
