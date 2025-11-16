-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 08, 2024 at 10:47 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Pharmacie`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrateurs`
--

CREATE TABLE administrateurs (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY key,
  nom varchar(255) NOT NULL,
  prenom varchar(255) NOT NULL,
  telephone varchar(20) NOT NULL,
  adresse varchar(255) NOT NULL,
  email varchar(255) UNIQUE NOT NULL,
  mot_de_passe varchar(255) NOT NULL
) ENGINE=InnoDB ;

-- --------------------------------------------------------

--
-- Table structure for table `fournisseurs`
--

CREATE TABLE fournisseurs (
  code varchar(255) NOT NULL,
  nom varchar(255) NOT NULL,
  adresse varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  telephone varchar(20) NOT NULL,
  duree_contrat int(11) NOT NULL,
  PRIMARY key(code)
) ENGINE=InnoDB ;

-- --------------------------------------------------------

--
-- Table structure for table `medicaments`
--

CREATE TABLE medicaments (
  code_produit varchar(100) NOT NULL PRIMARY key,
  nom varchar(255) NOT NULL,
  dosage varchar(50) NOT NULL,
  forme_pharmaceutique varchar(50) NOT NULL,
  unite_stockage varchar(50) NOT NULL,
  type_m varchar(50) NOT NULL,
  date_peremption varchar(30) NOT NULL,
  quantite_en_stock int(11) NOT NULL,
  prix decimal(10,2) NOT NULL,
  code varchar(255) NOT NULL, 
  typ varchar(255) NULL,
  FOREIGN key (code) REFERENCES fournisseurs(code)
) ENGINE=InnoDB ;

-- --------------------------------------------------------

--
-- Table structure for table `mouvements`
--

CREATE TABLE mouvements (
  code varchar(255) not null,
  code_f varchar(255) NOT NULL,
  code_m varchar(255) NOT NULL,
  quantite int(11) NOT NULL,
  date_commande varchar(40) NOT NULL,
  type varchar(25) NOT NULL, Constraint
  PRIMARY key(code),
  FOREIGN key (code_f) REFERENCES fournisseurs(code),
  FOREIGN key (code_m) REFERENCES medicaments(code)
) ENGINE=InnoDB ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrateurs`
--


--
-- Indexes for table `fournisseurs`
--

--
-- Indexes for table `medicaments`


--
-- Indexes for table `mouvements`
--

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrateurs`
--


--
-- AUTO_INCREMENT for table `fournisseurs`
--


insert into fournisseurs values('1', 'Maurice', 'Douala', 'maurice123@gmail.com', '688888888', 10);
--
-- Constraints for dumped tables
--

--
-- Constraints for table `mouvements`
--


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
