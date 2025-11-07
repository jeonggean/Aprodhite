-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2024 at 04:30 AM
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
-- Database: `klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL,
  `namadok` varchar(50) NOT NULL,
  `salary` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `namadok`, `salary`, `id_user`) VALUES
(1, 'dr. Ade Firman Saroso, Sp.DVE, FINSDV', 150000, 14),
(2, 'dr. Adjeng Mentari Setya Sarasati', 150000, 15),
(3, 'dr. Agarina Her Vishnu Pitrasanti', 150000, 16),
(4, 'dr. Khail Putra Adnan Firdaus ', 150000, 17);

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `namacust` varchar(30) NOT NULL,
  `notelp` varchar(20) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_service` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `id_dokter` int(11) DEFAULT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `namacust`, `notelp`, `id_user`, `id_service`, `tanggal`, `waktu`, `id_dokter`, `status`) VALUES
(1, 'raisa', '08888888', 1, 1, '2024-05-24', '09:00:00', 2, 'Selesai'),
(2, 'Khail', '089898989', 4, 3, '2024-05-25', '16:00:00', 1, 'Selesai'),
(4, 'Anggita', '08888888', 5, 2, '2024-05-26', '09:00:00', 3, 'Selesai'),
(9, 'Princessa', '08880888', 7, 7, '2024-05-23', '16:00:00', 3, 'Selesai'),
(11, 'Asa', '08888881', 6, 4, '2024-05-24', '09:00:00', 2, 'Selesai'),
(12, 'Jeongwoo', '08888888', 10, 9, '2024-05-16', '11:00:00', 2, 'Selesai'),
(13, 'Haruto', '08880881', 11, 7, '2024-05-25', '11:00:00', NULL, 'Selesai'),
(14, 'Princessa', '08880888', 7, 9, '2024-05-26', '09:00:00', 1, 'Selesai'),
(15, 'Kanemoto', '08880882', 9, 10, '2024-05-23', '16:00:00', 1, 'Selesai'),
(17, 'Raisa', '000000000', 1, 1, '2024-05-26', '09:00:00', 1, 'Selesai'),
(18, 'Raisa', '000090000', 1, 1, '2024-05-22', '09:00:00', 3, 'Selesai'),
(19, 'Na Jaemin', '01009867', 1, 7, '2024-05-28', '09:00:00', 3, 'Selesai'),
(20, 'Dilla Adnan', '000000000', 4, 5, '2024-05-28', '09:00:00', 3, 'Selesai'),
(21, 'Kawai Ruka', '000000000', 12, 9, '2024-05-23', '09:00:00', 1, 'Selesai'),
(22, 'Enami Asa', '000000000', 12, 9, '2024-05-23', '09:00:00', 3, 'Selesai'),
(24, 'Jung Ahyeon', '000008000', 12, 1, '2024-05-23', '09:00:00', 1, 'Selesai'),
(25, 'Jung Ahyeon', '000008000', 12, 1, '2024-05-23', '09:00:00', 1, 'Selesai'),
(26, 'Watanabe', '000000009', 11, 2, '2024-05-26', '09:00:00', 1, 'Selesai'),
(27, 'Airi', '000000000', 11, 6, '2024-05-22', '09:00:00', 2, 'Selesai'),
(28, 'Justin', '000000000', 10, 6, '2024-05-25', '09:00:00', 1, 'Selesai'),
(29, 'Diandra', '000000000', 10, 3, '2024-05-21', '09:00:00', 1, 'Selesai'),
(30, 'Wisnu', '099000000', 3, 6, '2024-05-24', '09:00:00', 3, 'Selesai'),
(31, 'Mala', '098980000', 8, 1, '2024-05-24', '09:00:00', 1, 'Selesai'),
(34, 'Jisung Park', '999900000', 3, 1, '2024-05-28', '09:00:00', 1, 'Selesai'),
(36, 'Elle', '000000000', 1, 7, '2024-06-05', '09:00:00', 1, 'Selesai'),
(37, 'Gita', '000000000', 5, 5, '2024-06-28', '09:00:00', 1, 'Selesai'),
(38, 'Jumala', '08880888', 8, 10, '2024-06-12', '09:00:00', 3, 'Selesai'),
(39, 'Nana', '00000000000', 3, 5, '2024-06-22', '09:00:00', 2, 'Selesai'),
(40, 'Im sol', '00000000000', 3, 10, '2024-06-07', '09:00:00', 2, 'Selesai'),
(41, 'Rose', '00000000000', 3, 3, '2024-06-07', '09:00:00', 1, 'Selesai'),
(42, 'Diandra', '000000000', 4, 4, '2024-06-08', '09:00:00', 1, 'Dalam antrean'),
(43, 'Iyan', '000000000', 11, 5, '2024-06-08', '11:00:00', 1, 'Dalam antrean'),
(44, 'Elle', '000000000', 1, 3, '2024-06-10', '14:00:00', 2, 'Dalam antrean'),
(45, 'Haru', '000000009', 11, 7, '2024-06-10', '16:00:00', 3, 'Dalam antrean'),
(46, 'Justin', '000000098', 10, 1, '2024-06-11', '09:00:00', 2, 'Dalam antrean'),
(47, 'Jumala', '000000099', 8, 9, '2024-06-12', '11:00:00', 2, 'Dalam antrean'),
(48, 'Jang Wonyoung', '009900000', 19, 10, '2024-06-11', '16:00:00', 2, 'Dalam antrean'),
(49, 'Jang Daah', '000000000', 19, 10, '2024-06-12', '16:00:00', 3, 'Dalam antrean'),
(50, 'Rami', '000000000', 23, 1, '2024-06-11', '16:00:00', 2, 'Dalam Antrean');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id_service` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id_service`, `nama`, `harga`) VALUES
(1, 'Instan Acne Treatment', 320000),
(2, 'Acne Peeling', 525000),
(3, 'Panda Eyes Treatment', 330000),
(4, 'Lip Peeling', 270000),
(5, 'CO2 Laser Treatment', 500000),
(6, 'Ekstraksi Milia', 500000),
(7, 'Blue Light Therapy', 230000),
(8, 'Underarm Peeling', 450000),
(9, 'C-Bright Therapy', 405000),
(10, 'Hydra Glow Facial', 650000),
(13, 'Underarm waxing', 150000),
(14, 'Botox Therapy', 500000),
(17, 'Sulam Alis', 200000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`) VALUES
(1, 'raisa', '$2y$10$M7XDZectTo81wZB5zM.K0uM7RET//C2mIdecfk9lIOEFEKTux4V0C'),
(2, 'admin', '$2y$10$6qdQO9o7dnWCXM4CzMdXyO9EzHwWWSLDNxAh3d5wpc4/SmWNEhwIy'),
(3, 'nana', '$2y$10$nCBuBuLJGMRfhr.QjMpeKexLDP/vvJJ.mfyermA83tp666izmNeJ.'),
(4, 'khail', '$2y$10$tZ2gm/xKd98lfoJK3Z/V5Oel8CI4SWrFyvYLtq/KXeuqIr0XBz7HG'),
(5, 'gita', '$2y$10$0Y9gF53V88oFeVgZlt17WOe3AbCaLHYCYKWbWFZ.TQ4mubj0vvepq'),
(6, 'asa', '$2y$10$LPWigCOp/HEwV8xQlOdaH.8aaf6HChzrtjbTQq5p4PXLYBGCnEN5C'),
(7, 'princessa', '$2y$10$LvtEpBGJE/C7wdwMmZeHQeNovucehdXY/xDLfl3fxeJw/LJIjMmIy'),
(8, 'mala10', '$2y$10$PeCusXt/n7YnEc3nHx.z/eK4RgGRoGDYHaVzcnE88W2WV0eJmXy1u'),
(9, 'yoshi', '$2y$10$.ZXMfooSmkomEyr02P.U2.xTINPSKYpcYYiK/nXzIRg7qh9Jfwmfm'),
(10, '14just1n', '$2y$10$6EZu251Cz0QjUMynJL3.L..GplDqa0EUZsvsRzkE7rZMoSCvKgs5e'),
(11, 'rut0k', '$2y$10$EdGruW0Ba10mXnegs9Zz4uxFrDgXruUe5gQ5Sj.lGh0ZpP0ysHI16'),
(12, 'ruka', '$2y$10$6sCbc0fzYfq/apSfLilFMeFrhpDmPV/tJYkQorjp3gSmCc0vgzHCq'),
(14, 'drade', '$2y$10$JjbICwRRk931//sAzEvOqeEzClEE.Oa3AnDwFsaR1W00p2ti1doNi'),
(15, 'dradjeng', '$2y$10$DHZDttUi1Wh8CcKjJx/Cd.ymR.NsLRw4mQsNIaGiPLHawhjwtHWxi'),
(16, 'dragarina', '$2y$10$aAs1.GtTAa7y3LpXbq.phehUm0.XGEW62nstPB7/BvHd8.UEWvbhK'),
(17, 'drkhail', '$2y$10$co2ff8odn4CqPDPhnzPmmO134EEzcyJXW/SRmrw920DfNcUOhBB7m'),
(19, 'wonyoung', '$2y$10$8vPKFOlEW4qA356U2yb8uu3AL25yvejc49n1nIkSgu0n6n6ubFwNG'),
(20, 'rei', '$2y$10$YApfLgmCfEKp8cPBOYsCguSFqx1YAdYbtbFprwauvPrUfkXlDPQ9m'),
(22, 'diandra', '$2y$10$RxXPS8bE.iwPJU9J.XcZbOovFbgEsiaI3Whp0HHa64nOisnbUsTWW'),
(23, 'ahyeon', '$2y$10$zN9ILG.Y5sJemvEzyI8dZeH7oID7kYNevI2WrwXidCps3XO6gA6Mq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`),
  ADD KEY `fk_id_user` (`id_user`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_service` (`id_service`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `fk_id_dokter` (`id_dokter`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id_service`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id_service` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokter`
--
ALTER TABLE `dokter`
  ADD CONSTRAINT `fk_id_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_id_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE SET NULL,
  ADD CONSTRAINT `id_service` FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`) ON DELETE SET NULL,
  ADD CONSTRAINT `id_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
