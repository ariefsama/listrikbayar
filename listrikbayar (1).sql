-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2025 at 04:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `listrikbayar`
--

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `nama_level`) VALUES
(1, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nomor_kwh` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `id_tarif` int(11) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `username`, `password`, `nomor_kwh`, `nama_pelanggan`, `alamat`, `id_tarif`, `status`) VALUES
(1, 'arif', '$2y$10$E8zxWzhwoAh01d397/uEiutsKUpLY6baeesCLzwTFKQ2Y9WA/RW.2', '19215081', 'Arif', 'Bogor', 2, 'aktif'),
(2, 'dedi', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '19215013', 'dedi', 'kebumen', 4, 'aktif'),
(3, 'rafka', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '19215044', 'Joko', 'sragen', 3, 'aktif'),
(4, 'bagus', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '19215087', 'Bagus', 'magetan', 5, 'aktif'),
(5, 'doni', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '19215054', 'doni', 'bekasi', 6, 'nonaktif'),
(7, 'nayra', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '1234567', 'nayra', 'karang asem', 6, 'aktif'),
(8, 'samuel', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '19215099', 'samuel', 'banten', 2, 'aktif'),
(9, 'iqbal', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '11122233', 'iqbal', 'kediri', 4, 'aktif'),
(10, 'diki', '$2y$10$YDCuhUN/bimM.23zP.jLSOq1ysGOYEyz8BDspmtZBj4sRTas05QIa', '22224444', 'diki', 'tangerang', 1, 'aktif'),
(11, 'novi', '$2y$10$u2BbXSUT9cGozJjd07NwyuNgQD6wDpkBZmM/5hIdz3WDX9MwOZr4a', '17123422', 'noviana', 'klaten', 1, 'nonaktif'),
(12, 'deni', '$2y$10$dnjXGCYqJJXfg8rSizx1AOKwtIuy8kKsu918m/IbV7VxArPQTETc.', '12312312', 'deni', 'citeureup', 2, 'aktif'),
(16, 'aqilla', '$2y$10$LHHK7eJirKv28ysfyx0pHuR3H5cKy5be3Bu98xmbLI6df5Xl9bxMK', '12345669', 'aqilla', 'kp. gudang', 1, 'aktif'),
(17, 'rejeki', '$2y$10$xM18vVrx0c2xJPNCz8nB1.PElgQUQZMfou.Yz.rcsDrwBrus9iIU.', '00998877', 'rejeki', 'bogor', 2, 'aktif'),
(18, 'agung', '$2y$10$x2VMwCpFlz7HzSxpeF5sjudLb9bDTXv8p55ljVqWEshtxEpEPOK2O', '460776', 'agung bebas', 'cirebon', 2, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_tagihan` int(11) DEFAULT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `bulan_bayar` tinyint(4) NOT NULL,
  `biaya_admin` decimal(10,2) NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_tagihan`, `id_pelanggan`, `tanggal_pembayaran`, `bulan_bayar`, `biaya_admin`, `total_bayar`, `id_user`) VALUES
(1, 1, 1, '2024-01-03', 1, 2500.00, 270400.00, 1),
(2, 2, 2, '2024-01-01', 1, 2500.00, 576280.00, 1),
(3, 3, 3, '2024-01-01', 1, 2500.00, 433410.00, 1),
(4, 1, 1, '2025-01-27', 1, 2500.00, 272900.00, 1),
(5, 2, 2, '2025-01-27', 1, 2500.00, 578780.00, 1),
(6, 3, 3, '2025-01-29', 1, 2500.00, 435910.00, 1),
(7, 27, 5, '2025-01-30', 1, 2500.00, 367898.95, 1),
(8, 24, 2, '2025-07-10', 7, 2500.00, 532704.90, 1),
(9, 34, 7, '2025-07-10', 7, 2500.00, 15002500.00, 1),
(10, 29, 1, '2025-07-13', 7, 2500.00, 0.00, 1),
(11, 33, 1, '2025-07-13', 7, 2500.00, 1275000.00, 1),
(12, 25, 3, '2025-07-13', 7, 2500.00, 541762.50, 1),
(13, 37, 1, '2025-07-13', 7, 2500.00, 752500.00, 1),
(14, 32, 1, '2025-07-13', 7, 2500.00, 608400.00, 1),
(15, 35, 1, '2025-07-13', 7, 2500.00, 825000.00, 1),
(16, 46, 18, '2025-07-13', 7, 2500.00, 77500.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan`
--

CREATE TABLE `penggunaan` (
  `id_penggunaan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `bulan` tinyint(4) NOT NULL,
  `tahun` year(4) NOT NULL,
  `meter_awal` int(11) NOT NULL,
  `meter_akhir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `penggunaan`
--

INSERT INTO `penggunaan` (`id_penggunaan`, `id_pelanggan`, `bulan`, `tahun`, `meter_awal`, `meter_akhir`) VALUES
(1, 1, 12, '2024', 0, 200),
(2, 2, 12, '2024', 0, 400),
(3, 3, 12, '2024', 0, 300),
(22, 4, 12, '2024', 0, 350),
(23, 1, 1, '2025', 200, 354),
(24, 2, 1, '2025', 400, 767),
(25, 3, 1, '2025', 300, 675),
(26, 4, 1, '2025', 350, 722),
(30, 5, 12, '2024', 0, 215),
(31, 1, 3, '2025', 500, 900),
(32, 1, 5, '2025', 450, 450),
(33, 4, 4, '2024', 450, 900),
(34, 1, 2, '2025', 450, 900),
(35, 1, 4, '2025', 450, 900),
(36, 1, 7, '2025', 450, 1300),
(37, 7, 1, '2025', 3000, 6000),
(38, 1, 8, '2025', 450, 1000),
(39, 1, 9, '2025', 100, 600),
(40, 1, 11, '2024', 200, 700),
(41, 1, 6, '2025', 100, 150),
(42, 9, 1, '2024', 100, 150),
(43, 10, 1, '2022', 10, 90),
(44, 9, 1, '2024', 50, 60),
(45, 9, 3, '2024', 20, 100),
(46, 9, 3, '2024', 20, 100),
(47, 18, 7, '2025', 10, 110),
(48, 18, 5, '2025', 20, 30),
(49, 18, 1, '2025', 15, 65);

--
-- Triggers `penggunaan`
--
DELIMITER $$
CREATE TRIGGER `after_insert_penggunaan` AFTER INSERT ON `penggunaan` FOR EACH ROW BEGIN
  DECLARE tarif INT;
  DECLARE tagihan INT;

  -- Ambil tarif/kWh pelanggan dari tabel tarif
  SELECT t.tarifperkwh INTO tarif
  FROM pelanggan p
  JOIN tarif t ON p.id_tarif = t.id_tarif
  WHERE p.id_pelanggan = NEW.id_pelanggan;

  -- Hitung total tagihan sesuai rumus: pemakaian × tarif + admin
  SET tagihan = ((NEW.meter_akhir - NEW.meter_awal) * tarif) + 2500;

  -- Masukkan ke tabel tagihan
  INSERT INTO tagihan (
      id_penggunaan, id_pelanggan, bulan, tahun,
      jumlah_meter, status, total_tagihan
  ) VALUES (
      NEW.id_penggunaan,
      NEW.id_pelanggan,
      NEW.bulan,
      NEW.tahun,
      (NEW.meter_akhir - NEW.meter_awal),
      'belum bayar',
      tagihan
  );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int(11) NOT NULL,
  `id_penggunaan` int(11) DEFAULT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `bulan` tinyint(4) NOT NULL,
  `tahun` year(4) NOT NULL,
  `jumlah_meter` int(11) NOT NULL,
  `status` enum('belum bayar','lunas') NOT NULL DEFAULT 'belum bayar',
  `total_tagihan` decimal(10,2) DEFAULT 0.00,
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `id_penggunaan`, `id_pelanggan`, `bulan`, `tahun`, `jumlah_meter`, `status`, `total_tagihan`, `bukti_pembayaran`) VALUES
(1, 1, 1, 12, '2024', 200, 'lunas', 270400.00, 'default.jpg'),
(2, 2, 2, 12, '2024', 400, 'lunas', 576280.00, 'default.jpg'),
(3, 3, 3, 12, '2024', 300, 'lunas', 433410.00, 'bukti_3_1738138098.jpg'),
(22, 22, 4, 12, '2024', 350, 'belum bayar', 594835.50, 'bukti_22_1738144728.jpg'),
(23, 23, 1, 1, '2025', 154, 'belum bayar', 208208.00, 'bukti_23_1752411146.jpg'),
(24, 24, 2, 1, '2025', 367, 'lunas', 530204.90, ''),
(25, 25, 3, 1, '2025', 375, 'lunas', 541762.50, ''),
(26, 26, 4, 1, '2025', 372, 'belum bayar', 632225.16, ''),
(27, 30, 5, 12, '2024', 215, 'lunas', 365398.95, 'bukti_27_1738218245.jpg'),
(28, 31, 1, 3, '2025', 400, 'belum bayar', 540800.00, 'bukti_28_1752152468.jpg'),
(29, 32, 1, 5, '2025', 0, 'lunas', 0.00, 'bukti_29_1752373819.jpg'),
(30, 33, 4, 4, '2024', 450, 'belum bayar', 764788.50, NULL),
(31, 34, 1, 2, '2025', 450, 'belum bayar', 608400.00, NULL),
(32, 35, 1, 4, '2025', 450, 'lunas', 608400.00, 'bukti_32_1752152802.jpg'),
(33, 36, 1, 7, '2025', 850, 'lunas', 1275000.00, 'bukti_33_1752152505.jpg'),
(34, 37, 7, 1, '2025', 3000, 'lunas', 15000000.00, 'bukti_34_1752155217.jpg'),
(35, 38, 1, 8, '2025', 550, 'lunas', 825000.00, 'bukti_35_1752411179.jpg'),
(36, 39, 1, 9, '2025', 500, 'belum bayar', 752500.00, NULL),
(37, 40, 1, 11, '2024', 500, 'lunas', 752500.00, 'bukti_37_1752373860.jpg'),
(38, 41, 1, 6, '2025', 50, 'belum bayar', 77500.00, NULL),
(39, 42, 9, 1, '2024', 50, 'belum bayar', 127500.00, NULL),
(40, 43, 10, 1, '2022', 80, 'belum bayar', 82500.00, NULL),
(41, 44, 9, 1, '2024', 10, 'belum bayar', 27500.00, NULL),
(42, 45, 9, 3, '2024', 80, 'belum bayar', 202500.00, NULL),
(43, 46, 9, 3, '2024', 80, 'belum bayar', 202500.00, NULL),
(44, 47, 18, 7, '2025', 100, 'belum bayar', 152500.00, NULL),
(45, 48, 18, 5, '2025', 10, 'belum bayar', 17500.00, NULL),
(46, 49, 18, 1, '2025', 50, 'lunas', 77500.00, 'bukti_46_1752416860.jpg');

--
-- Triggers `tagihan`
--
DELIMITER $$
CREATE TRIGGER `after_update_tagihan` AFTER UPDATE ON `tagihan` FOR EACH ROW BEGIN
  IF NEW.status = 'lunas' THEN
    INSERT INTO pembayaran (
        id_tagihan, id_pelanggan,
        tanggal_pembayaran, bulan_bayar,
        biaya_admin, total_bayar, id_user
    ) VALUES (
        NEW.id_tagihan,
        NEW.id_pelanggan,
        CURDATE(),
        MONTH(CURDATE()),
        2500,
        NEW.total_tagihan,
        1
    );
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tarif`
--

CREATE TABLE `tarif` (
  `id_tarif` int(11) NOT NULL,
  `daya` int(11) NOT NULL,
  `tarifperkwh` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tarif`
--

INSERT INTO `tarif` (`id_tarif`, `daya`, `tarifperkwh`) VALUES
(1, 450, 1000.00),
(2, 900, 1500.00),
(3, 1300, 2000.00),
(4, 2300, 2500.00),
(5, 3500, 3000.00),
(6, 5500, 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `id_level` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_admin`, `id_level`) VALUES
(1, 'admin', '$2y$10$/mvUm426ROtSIHJFgxttSuX5kD0nMCRv/oY7nKzLZI3wC3zQtmfIW', 'Administrator', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_laporan_pembayaran`
-- (See below for the actual view)
--
CREATE TABLE `view_laporan_pembayaran` (
`id_pembayaran` int(11)
,`id_tagihan` int(11)
,`id_pelanggan` int(11)
,`nama_pelanggan` varchar(100)
,`nomor_kwh` varchar(20)
,`daya_listrik` int(11)
,`bulan` tinyint(4)
,`tahun` year(4)
,`jumlah_meter` int(11)
,`biaya_admin` decimal(10,2)
,`tanggal_pembayaran` date
,`total_bayar` decimal(10,2)
,`nama_admin` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_pelanggan_relevan`
-- (See below for the actual view)
--
CREATE TABLE `view_pelanggan_relevan` (
`id_pelanggan` int(11)
,`username` varchar(50)
,`nomor_kwh` varchar(20)
,`nama_pelanggan` varchar(100)
,`alamat` text
,`daya_listrik` int(11)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_penggunaan_listrik`
-- (See below for the actual view)
--
CREATE TABLE `view_penggunaan_listrik` (
`id_pelanggan` int(11)
,`nama_pelanggan` varchar(100)
,`bulan` tinyint(4)
,`tahun` year(4)
,`meter_awal` int(11)
,`meter_akhir` int(11)
,`total_penggunaan` bigint(12)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_tagihan_informatif`
-- (See below for the actual view)
--
CREATE TABLE `view_tagihan_informatif` (
`id_tagihan` int(11)
,`id_pelanggan` int(11)
,`nama_pelanggan` varchar(100)
,`nomor_kwh` varchar(20)
,`daya_listrik` int(11)
,`bulan` tinyint(4)
,`tahun` year(4)
,`jumlah_meter` int(11)
,`total_tagihan` decimal(10,2)
,`status` enum('belum bayar','lunas')
,`bukti_pembayaran` varchar(255)
);

-- --------------------------------------------------------

--
-- Structure for view `view_laporan_pembayaran`
--
DROP TABLE IF EXISTS `view_laporan_pembayaran`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_laporan_pembayaran`  AS SELECT `p`.`id_pembayaran` AS `id_pembayaran`, `t`.`id_tagihan` AS `id_tagihan`, `pel`.`id_pelanggan` AS `id_pelanggan`, `pel`.`nama_pelanggan` AS `nama_pelanggan`, `pel`.`nomor_kwh` AS `nomor_kwh`, `tarif`.`daya` AS `daya_listrik`, `t`.`bulan` AS `bulan`, `t`.`tahun` AS `tahun`, `t`.`jumlah_meter` AS `jumlah_meter`, `p`.`biaya_admin` AS `biaya_admin`, `p`.`tanggal_pembayaran` AS `tanggal_pembayaran`, `p`.`total_bayar` AS `total_bayar`, `u`.`nama_admin` AS `nama_admin` FROM ((((`pembayaran` `p` join `tagihan` `t` on(`p`.`id_tagihan` = `t`.`id_tagihan`)) join `pelanggan` `pel` on(`p`.`id_pelanggan` = `pel`.`id_pelanggan`)) join `tarif` on(`pel`.`id_tarif` = `tarif`.`id_tarif`)) join `user` `u` on(`p`.`id_user` = `u`.`id_user`)) ;

-- --------------------------------------------------------

--
-- Structure for view `view_pelanggan_relevan`
--
DROP TABLE IF EXISTS `view_pelanggan_relevan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_pelanggan_relevan`  AS SELECT `p`.`id_pelanggan` AS `id_pelanggan`, `p`.`username` AS `username`, `p`.`nomor_kwh` AS `nomor_kwh`, `p`.`nama_pelanggan` AS `nama_pelanggan`, `p`.`alamat` AS `alamat`, `t`.`daya` AS `daya_listrik` FROM (`pelanggan` `p` join `tarif` `t` on(`p`.`id_tarif` = `t`.`id_tarif`)) ;

-- --------------------------------------------------------

--
-- Structure for view `view_penggunaan_listrik`
--
DROP TABLE IF EXISTS `view_penggunaan_listrik`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_penggunaan_listrik`  AS SELECT `p`.`id_pelanggan` AS `id_pelanggan`, `p`.`nama_pelanggan` AS `nama_pelanggan`, `pg`.`bulan` AS `bulan`, `pg`.`tahun` AS `tahun`, `pg`.`meter_awal` AS `meter_awal`, `pg`.`meter_akhir` AS `meter_akhir`, `pg`.`meter_akhir`- `pg`.`meter_awal` AS `total_penggunaan` FROM (`pelanggan` `p` join `penggunaan` `pg` on(`p`.`id_pelanggan` = `pg`.`id_pelanggan`)) ;

-- --------------------------------------------------------

--
-- Structure for view `view_tagihan_informatif`
--
DROP TABLE IF EXISTS `view_tagihan_informatif`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_tagihan_informatif`  AS SELECT `t`.`id_tagihan` AS `id_tagihan`, `p`.`id_pelanggan` AS `id_pelanggan`, `p`.`nama_pelanggan` AS `nama_pelanggan`, `p`.`nomor_kwh` AS `nomor_kwh`, `tarif`.`daya` AS `daya_listrik`, `t`.`bulan` AS `bulan`, `t`.`tahun` AS `tahun`, `t`.`jumlah_meter` AS `jumlah_meter`, `t`.`total_tagihan` AS `total_tagihan`, `t`.`status` AS `status`, `t`.`bukti_pembayaran` AS `bukti_pembayaran` FROM ((`tagihan` `t` join `pelanggan` `p` on(`t`.`id_pelanggan` = `p`.`id_pelanggan`)) join `tarif` on(`p`.`id_tarif` = `tarif`.`id_tarif`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `nomor_kwh` (`nomor_kwh`),
  ADD KEY `idx_pelanggan_id_tarif` (`id_tarif`),
  ADD KEY `idx_pelanggan_username` (`username`),
  ADD KEY `idx_id_tarif` (`id_tarif`),
  ADD KEY `username_2` (`username`),
  ADD KEY `id_pelanggan` (`id_pelanggan`,`username`,`nomor_kwh`,`id_tarif`),
  ADD KEY `username_3` (`username`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `idx_id_tagihan` (`id_tagihan`),
  ADD KEY `idx_id_pelanggan_pembayaran` (`id_pelanggan`);

--
-- Indexes for table `penggunaan`
--
ALTER TABLE `penggunaan`
  ADD PRIMARY KEY (`id_penggunaan`),
  ADD KEY `idx_id_pelanggan` (`id_pelanggan`),
  ADD KEY `idx_bulan_tahun` (`bulan`,`tahun`);

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `idx_id_penggunaan` (`id_penggunaan`),
  ADD KEY `idx_id_pelanggan_tagihan` (`id_pelanggan`),
  ADD KEY `idx_bulan_tahun_tagihan` (`bulan`,`tahun`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id_tarif`),
  ADD UNIQUE KEY `daya_unique` (`daya`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_level` (`id_level`),
  ADD KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `penggunaan`
--
ALTER TABLE `penggunaan`
  MODIFY `id_penggunaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `tarif`
--
ALTER TABLE `tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_ibfk_1` FOREIGN KEY (`id_tarif`) REFERENCES `tarif` (`id_tarif`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `pembayaran_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `penggunaan`
--
ALTER TABLE `penggunaan`
  ADD CONSTRAINT `penggunaan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`id_penggunaan`) REFERENCES `penggunaan` (`id_penggunaan`),
  ADD CONSTRAINT `tagihan_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_level`) REFERENCES `level` (`id_level`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
