-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2025 at 12:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uniqueabilities`
--

-- --------------------------------------------------------

--
-- Table structure for table `billing_info`
--

CREATE TABLE `billing_info` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `card_number` varchar(16) DEFAULT NULL,
  `expiry_date` varchar(7) DEFAULT NULL,
  `cvv` varchar(3) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing_info`
--

INSERT INTO `billing_info` (`id`, `name`, `email`, `address`, `city`, `state`, `zip`, `payment_method`, `card_number`, `expiry_date`, `cvv`, `upi_id`, `created_at`) VALUES
(9, 'd', 'neharpatil.25@gmail.com', 'w', 'x', 's', 'sx', 'upi', '', '', '', 's', '2025-03-16 18:24:49'),
(10, 'r', 'neharpatil.25@gmail.com', 'q', 'w', 's', 'x', 'cod', '', '', '', '', '2025-03-16 18:28:49'),
(11, 'c', 'neharpatil.25@gmail.com', 'cx', 'cx', 'xc', 'xc', 'cod', '', '', '', '', '2025-03-16 18:30:27'),
(12, 'Neha Rakesh Patil', 'neharpatil.25@gmail.com', 'Vile Parle', 'df', 's', 'xc', 'cod', '', '', '', '', '2025-03-16 18:33:17'),
(13, 'Neha Rakesh Patil', 'neharpatil.25@gmail.com', 'Vile Parle', 'df', 'ds', '32', 'cod', '', '', '', '', '2025-03-17 05:12:03'),
(14, 'Neha Rakesh Patil', 'neharpatil.25@gmail.com', 'Vile Parle', 'zs', 'zs', '12', 'cod', '', '', '', '', '2025-03-17 06:10:54');

-- --------------------------------------------------------

--
-- Table structure for table `catalog`
--

CREATE TABLE `catalog` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `img` varchar(255) NOT NULL,
  `category` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catalog`
--

INSERT INTO `catalog` (`id`, `name`, `price`, `img`, `category`) VALUES
(1, 'Handmade Vase', 1398.37, 'assets/handmadevase.jpg', 'vase'),
(2, 'Wooden Sculpture', 2214.83, 'assets/Wooden_Sculpture.png', 'Sculpture'),
(3, 'Canvas Painting', 2606.70, 'assets/canvas.jpg', 'Painting'),
(4, 'Ceramic Pot', 1607.47, 'assets/ceramic_pot.jpg', 'vase'),
(5, 'Mosaic Art', 1997.60, 'assets/mosaic_art.jpg', 'Mosaic Art'),
(6, 'Knitted Doll', 1107.85, 'assets/knitted_doll.jpg', 'Knitted'),
(7, 'Bird Sculpture', 1107.85, 'assets/bird_sculpture.jpg', 'Sculpture'),
(8, 'Canvas Painting', 1200.00, 'https://cdn1.ozone.ru/multimedia/1017974966.jpg', 'Painting'),
(9, 'Canvas Painting', 1400.00, 'https://cdn1.ozone.ru/s3/multimedia-6/6031604766.jpg', 'Painting'),
(10, 'Canvas Painting', 1600.00, 'https://avatars.mds.yandex.net/i?id=1fc4bb94a0849ceaad6703ca597e2f762d192509-5232029-images-thumbs&n=13', 'Painting'),
(11, 'Canvas Painting', 1800.00, 'https://avatars.mds.yandex.net/i?id=b7bbf3244ef3080a7f6d77aa6a70bbdcfdd68ea0-5856310-images-thumbs&n=13', 'Painting'),
(12, 'Canvas Painting', 2000.00, 'https://avatars.mds.yandex.net/i?id=a8f1c3c8c8d6cf1a9e64185afa82143432136971-9461051-images-thumbs&n=13', 'Painting'),
(13, 'Handmade Vase', 799.00, 'https://avatars.mds.yandex.net/i?id=868baa059f031fd5595ecce540fe7c9c78a2cccc-9852364-images-thumbs&n=13', 'vase'),
(14, 'Handmade Vase', 1299.00, 'https://sun9-33.userapi.com/impf/_156UMRdqlEixybRB2Hx2LoFH5v85ffWp0ZfLg/2yEOOGGQ8ww.jpg?size=480x604&quality=96&sign=bd502fe4c95c2673dd962439bd24ca2d&c_uniq_tag=QhCVt2w2m5nZGBdt_5l9a5yL88po5KHdqKg2m_nKDVo&type=album', 'vase'),
(15, 'Wooden Sculpture', 1599.00, 'https://static01.nyt.com/images/2021/05/09/style/09sp-design-books7/merlin_186408300_c2785e69-6fc1-4ada-85f8-fec3d89b7cdf-articleLarge.jpg?quality=75&auto=webp&disable=upscale', 'Sculpture'),
(16, 'Cotton Handmade Bag', 499.00, 'https://i.pinimg.com/736x/8f/8e/e0/8f8ee02ecce09dfcb07b22b881aebd5f.jpg', 'Accessories'),
(17, 'Minimalist Poster', 399.00, 'https://image.cnnturk.com/i/cnnturk/75/0x555/5273fe640506681410ce56b2.jpg', 'Posters'),
(18, 'Decorative Candle', 599.00, 'https://70.img.avito.st/image/1/1.vthJs7asgFT9kASz8Nap-0HTETP_.FhSuMaS_Bii4p1Fmz9moN65Ym9OHneUf2lq5f50BBns', 'Home Decor'),
(19, 'Clay Tea Set', 999.00, 'https://s.alicdn.com/@sc04/kf/H5b095d94b1d0403db56a1f55e334ecb1O.jpg_720x720q50.jpg', 'Kitchenware'),
(21, 'Wall Hanging Tapestry', 1799.00, 'https://avatars.mds.yandex.net/i?id=a86b369670a7c7169ba3314f2a2aa403-4569040-images-thumbs&n=13', 'Home Decor'),
(22, 'Eco-friendly Notebook', 349.00, 'https://avatars.mds.yandex.net/i?id=e6d8971a6816668dee1052c812e203ce62e0a88c-5236673-images-thumbs&n=13', 'Stationery'),
(23, 'Animal Sculpture', 1599.00, 'https://arrestedmotion.com/wp-content/uploads/2011/03/zodiachead01.jpg', 'Sculpture'),
(24, 'Animal Sculpture', 1599.00, 'https://i.pinimg.com/originals/5b/83/9e/5b839ef054560df60d2243d2e75e62f7.jpg', 'Sculpture'),
(25, 'Knitted burger', 499.00, 'https://live.staticflickr.com/172/462352609_3dd89a2c67_z.jpg', 'Knitted'),
(26, 'knitted dolls', 399.00, 'https://i.pinimg.com/originals/fc/69/1f/fc691fe3ea6ec8a84b0230bb47f0cb4f.jpg', 'Knitted'),
(27, 'Knitted faces', 599.00, 'https://sun9-60.userapi.com/impg/v3F6NNjPVCWNArtB8Piu144tlX3iD0rav5NNJQ/cWrp_e3TS8Q.jpg?size=491x604&quality=96&sign=c309d578b577e8ba1b22fb376ee2e4c4&type=album', 'Knitted'),
(28, 'poster', 999.00, 'https://dspncdn.com/a1/media/472x/3a/85/49/3a8549c90c2b7f40b14958e43da8fdfd.jpg', 'Posters'),
(29, 'Handwoven Carpet', 2499.00, 'https://i.pinimg.com/736x/98/b0/8b/98b08b74b14dec99b969ca4c54faa4ee.jpg', 'Home Decor'),
(30, 'Mosaic Art', 1799.00, 'https://live.staticflickr.com/724/32166806221_31aa81e880_b.jpg', 'Mosaic Art'),
(31, 'Mosaic Art', 1799.00, 'https://i.pinimg.com/736x/c9/5b/1b/c95b1b4b1d19272e249bc4b820c2ea1b.jpg', 'Mosaic Art'),
(32, 'Mosaic Art', 1799.00, 'https://i.pinimg.com/736x/ac/c0/46/acc0468cb1732db199b107f1aafd4d3d.jpg', 'Mosaic Art'),
(33, 'Poster', 349.00, 'https://images.squarespace-cdn.com/content/553e1e3ae4b0c7db85dc4fb3/1529503548930-38AH2Q4F34MLH6XF58ZN/Aquatic_Minimal_Wes_Anderson_Posteritty.jpg?content-type=image%2Fjpeg', 'Posters'),
(34, 'Earrings', 799.00, 'https://i0.wp.com/en.idei.club/uploads/posts/2023-06/1687329942_en-idei-club-p-seashell-handmade-dizain-pinterest-67.jpg?resize=1448%2C2048&ssl=1', 'Accessories'),
(35, 'Necklace', 799.00, 'https://i.pinimg.com/236x/6a/a2/b7/6aa2b7064c881e2674c7302227391a58.jpg?nii=t', 'Accessories'),
(36, 'Rings', 1599.00, 'http://img.ltwebstatic.com/images2_pi/2018/07/12/1531386649531227317.jpg', 'Accessories'),
(37, 'Show piece', 499.00, 'https://image.winudf.com/v2/image/Y29tLmRpeWd4c3R1ZGlvLmRpeWhvbWVkZWNvcl9zY3JlZW5fNl8xNTAyOTYyMzQzXzA4NQ/screen-6.jpg?fakeurl=1&type=.jpg', 'Home Decor'),
(38, 'Minimalist Poster', 399.00, 'https://avatars.mds.yandex.net/i?id=2b136239bec9bce1d44731e9c181d5c540523dbc-9236689-images-thumbs&n=13', 'Posters'),
(39, 'Kitchen Accessories', 599.00, 'https://i.pinimg.com/736x/1e/44/e2/1e44e23b7dcd283ca153c90877358a4b--kitchen-utensils-kitchen-tools.jpg', 'Kitchenware'),
(40, 'Kitchen Products', 999.00, 'https://avatars.mds.yandex.net/i?id=36e934a10e5920b442e83dd56532173c-5665308-images-thumbs&n=13', 'Kitchenware'),
(41, 'Kitchen Products', 2499.00, 'https://i.pinimg.com/474x/75/bc/69/75bc698bbebecc06624d9fef864e1f4d--gray-home-decor-ceramic-tableware.jpg', 'Kitchenware'),
(42, 'Canvas Stand', 349.00, 'https://www.easels.it/wp-content/uploads/ms-14-2-2.jpg', 'Stationery'),
(43, 'Wooden Accessories', 3349.00, 'https://i.pinimg.com/236x/51/61/f3/5161f3e2c8501f18dd99d102bd288b1b--stationary-set-fasteners.jpg', 'Stationery'),
(44, 'Brushes', 349.00, 'https://productimages.hepsiburada.net/s/777/424-600/110000629538580.jpg', 'Stationery'),
(45, 'Carpet', 1200.00, 'https://basket-04.wbbasket.ru/vol623/part62398/62398005/images/big/1.webp', 'Home Decor');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'neharpatil.25@gmail.com', '$2y$10$BVEA0iMHlOnZ7gqRheFjU.MNsEHNBtivyAQEj0upvbLAHLto8/YvW', '2025-03-16 14:20:11'),
(4, 'neha@gmail.com', '$2y$10$VT1SRdWe1xExMiXcJl7A9u9NGQYGmVHmfBT1E14iv/ZvW7p.XPKre', '2025-03-16 18:32:09'),
(5, 'shubhparmar806@gmail.com', '$2y$10$WNtuq8yK0Z6jKaTTa1WsouNKYMLHwTwfG1asJxhNDcBHcDT79kcSS', '2025-03-17 06:06:44'),
(8, 'neha25@gmail.com', '123', '2025-04-24 05:32:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `billing_info`
--
ALTER TABLE `billing_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `catalog`
--
ALTER TABLE `catalog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `billing_info`
--
ALTER TABLE `billing_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `catalog`
--
ALTER TABLE `catalog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
