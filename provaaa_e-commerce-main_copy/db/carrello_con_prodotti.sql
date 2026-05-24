-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 24, 2026 at 05:47 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carrello`
--

-- --------------------------------------------------------

--
-- Table structure for table `carrello`
--

CREATE TABLE `carrello` (
  `id` int(10) UNSIGNED NOT NULL,
  `email_utente` varchar(255) NOT NULL,
  `id_prod` int(10) UNSIGNED NOT NULL,
  `quantita` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrello`
--

INSERT INTO `carrello` (`id`, `email_utente`, `id_prod`, `quantita`) VALUES
(37, 'enricove@gmail.com', 12, 2);

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `id` int(10) UNSIGNED NOT NULL,
  `tipo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`id`, `tipo`) VALUES
(1, 'Elettronica'),
(2, 'abbigliamento'),
(3, 'Elettrodomestici'),
(4, 'Strumenti Musicali');

-- --------------------------------------------------------

--
-- Table structure for table `preferito`
--

CREATE TABLE `preferito` (
  `email_utente` varchar(255) NOT NULL,
  `id_prod` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preferito`
--

INSERT INTO `preferito` (`email_utente`, `id_prod`) VALUES
('enricove@gmail.com', 12);

-- --------------------------------------------------------

--
-- Table structure for table `prodotto`
--

CREATE TABLE `prodotto` (
  `id` int(11) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `prezzo` decimal(10,2) NOT NULL,
  `categoria` int(10) UNSIGNED NOT NULL,
  `brand` varchar(255) NOT NULL,
  `quantita` int(10) UNSIGNED NOT NULL,
  `sconto` int(10) UNSIGNED NOT NULL,
  `descrizione` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodotto`
--

INSERT INTO `prodotto` (`id`, `nome`, `prezzo`, `categoria`, `brand`, `quantita`, `sconto`) VALUES
(12, 'cuffie', 20.00, 1, 'Logitech', 4, 50),
(14, 'GeForce RTX 5090', 2000.00, 1, 'Nvidia', 7, 0),
(15, 'GeForce RTX 5080', 1400.00, 1, 'Nvidia', 6, 5),
(16, 'AirPods Pro 3', 249.00, 1, 'Apple', 20, 5),
(17, 'Aspirapolvere senza filo Dyson', 849.00, 3, 'Dyson', 4, 10),
(18, 'Robot aspirapolvere Dyson Spot', 1199.00, 3, 'Dyson', 5, 0),
(19, 'Piastra asciugacapelli Dyson A', 499.00, 3, 'Dyson', 67, 5),
(20, 'iPad Pro (2025)', 1199.00, 1, 'Apple', 15, 0),
(21, 'Vintera II ‘60s Stratocaster', 1109.00, 4, 'Fender', 10, 0),
(22, 'Piano CLP-865GP', 5099.00, 4, 'Yamaha', 4, 5),
(24, 'Giacca in piumino Hydrenalite', 240.00, 2, 'The North Face', 100, 2),
(25, 'AirPods Max 2', 579.00, 1, 'Apple', 20, 0),
(26, 'Cole Cargo Pant', 139.00, 2, 'Carhartt WIP', 35, 5),
(27, 'TV S95F OLED 83\' (raro)', 3800.00, 1, 'Samsung', 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `utente`
--

CREATE TABLE `utente` (
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nome` varchar(10) NOT NULL,
  `cognome` varchar(10) NOT NULL,
  `admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utente`
--

INSERT INTO `utente` (`email`, `password`, `nome`, `cognome`, `admin`) VALUES
('enricove@gmail.com', '$2y$10$l3y1jfnnJldFXrkXnjf4jOOo/x1amvOTpBGU2r5hnVR5ZJoWzOery', 'Enrico', 'Vitale', 1),
('j@g.com', '$2y$10$UrZ.FM8dxg2lO/RtgO1zbu216WY5km6r/xLOrRRx.A.lLZd04Cr7i', 'jai', 'singh', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carrello`
--
ALTER TABLE `carrello`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_utente` (`email_utente`),
  ADD KEY `id_prod` (`id_prod`);

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `preferito`
--
ALTER TABLE `preferito`
  ADD PRIMARY KEY (`email_utente`,`id_prod`),
  ADD KEY `id_prod` (`id_prod`);

--
-- Indexes for table `prodotto`
--
ALTER TABLE `prodotto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cat` (`categoria`);

--
-- Indexes for table `utente`
--
ALTER TABLE `utente`
  ADD PRIMARY KEY (`email`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carrello`
--
ALTER TABLE `carrello`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prodotto`
--
ALTER TABLE `prodotto`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carrello`
--
ALTER TABLE `carrello`
  ADD CONSTRAINT `carrello_ibfk_1` FOREIGN KEY (`email_utente`) REFERENCES `utente` (`email`) ON DELETE CASCADE,
  ADD CONSTRAINT `carrello_ibfk_2` FOREIGN KEY (`id_prod`) REFERENCES `prodotto` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `preferito`
--
ALTER TABLE `preferito`
  ADD CONSTRAINT `preferito_ibfk_2` FOREIGN KEY (`id_prod`) REFERENCES `prodotto` (`id`),
  ADD CONSTRAINT `preferito_ibfk_3` FOREIGN KEY (`email_utente`) REFERENCES `utente` (`email`);

--
-- Constraints for table `prodotto`
--
ALTER TABLE `prodotto`
  ADD CONSTRAINT `cat` FOREIGN KEY (`categoria`) REFERENCES `categoria` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
