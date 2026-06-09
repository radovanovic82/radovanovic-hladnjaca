-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2026 at 10:34 PM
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
-- Database: `hladnjaca`
--

-- --------------------------------------------------------

--
-- Table structure for table `unosi`
--

CREATE TABLE `unosi` (
  `id` int(11) NOT NULL,
  `korisnik_id` int(11) NOT NULL,
  `vrsta_voca` varchar(50) DEFAULT NULL,
  `kolicina` decimal(10,2) NOT NULL,
  `cena_kg` decimal(10,2) NOT NULL,
  `ukupna_cena` decimal(10,2) NOT NULL,
  `datum` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unosi`
--

INSERT INTO `unosi` (`id`, `korisnik_id`, `vrsta_voca`, `kolicina`, `cena_kg`, `ukupna_cena`, `datum`) VALUES
(1, 2, '300', 500.00, 300.00, 150000.00, '2026-06-07 21:57:28'),
(2, 2, '500', 200.00, 500.00, 100000.00, '2026-06-07 21:57:45'),
(3, 2, '500', 500.00, 500.00, 250000.00, '2026-06-07 22:07:33'),
(4, 2, '500', 500.00, 500.00, 250000.00, '2026-06-09 15:38:03'),
(5, 2, 'malina', 300.00, 500.00, 150000.00, '2026-06-09 15:38:17'),
(6, 2, '500', 400.00, 500.00, 200000.00, '2026-06-09 15:39:05'),
(7, 2, '700', 600.00, 700.00, 420000.00, '2026-06-09 15:40:06'),
(8, 2, '500', 3.00, 500.00, 1500.00, '2026-06-09 15:57:36'),
(9, 2, '500', 300.00, 500.00, 150000.00, '2026-06-09 16:09:06'),
(10, 2, '70', 12.00, 70.00, 840.00, '2026-06-09 16:30:21'),
(11, 2, '70', 12.00, 70.00, 840.00, '2026-06-09 16:31:11'),
(12, 2, '500', 12.00, 500.00, 6000.00, '2026-06-09 16:31:29'),
(13, 2, '500', 12.00, 500.00, 6000.00, '2026-06-09 16:31:33'),
(14, 2, '500', 1212.00, 500.00, 606000.00, '2026-06-09 16:32:12'),
(15, 2, '500', 112.00, 500.00, 56000.00, '2026-06-09 16:32:39'),
(16, 2, '500', 12.00, 500.00, 6000.00, '2026-06-09 16:33:22'),
(17, 2, '400', 12.00, 400.00, 4800.00, '2026-06-09 16:33:56'),
(18, 2, '700', 12.00, 700.00, 8400.00, '2026-06-09 16:34:16'),
(19, 2, '300', 12.00, 300.00, 3600.00, '2026-06-09 16:36:09'),
(20, 2, '500', 2.00, 500.00, 1000.00, '2026-06-09 16:37:45'),
(21, 2, '500', 1.00, 500.00, 500.00, '2026-06-09 16:38:11'),
(22, 2, '700', 2.00, 700.00, 1400.00, '2026-06-09 16:38:33'),
(23, 2, 'Borovnica', 12.00, 0.00, 0.00, '2026-06-09 16:48:23'),
(24, 2, 'Šljiva', 23.00, 70.00, 1610.00, '2026-06-09 16:51:39'),
(25, 2, 'Malina', 1.00, 500.00, 500.00, '2026-06-09 16:51:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `ime` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ime`, `email`, `password`, `created_at`) VALUES
(1, 'Kristijan Radovanovic', 'radovanovickristijan428@gmail.com', '$2y$10$1DJ93oSMPHCyyafUiybmDO/q4XbSeGs0/E/r/kryqpP6rjLNyHgDm', '2026-06-07 21:54:19'),
(2, 'kiki', 'radovanovic@gmail.com', '$2y$10$jr.zcIDQv.V3p/tdcnCIz.x09K0n3pGXHLIhIzN6FqrEkbYIF7Xou', '2026-06-07 21:56:04'),
(3, 'kikiiii', 'radovanoviccc@gmail.com', '$2y$10$4cWhfZ4i5J5XUfcGV2Sx3OaEzNMnFnEi0tbOlBjvaymMWkw/si1fm', '2026-06-09 15:41:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `unosi`
--
ALTER TABLE `unosi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `korisnik_id` (`korisnik_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `unosi`
--
ALTER TABLE `unosi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `unosi`
--
ALTER TABLE `unosi`
  ADD CONSTRAINT `unosi_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
