/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.11.16-MariaDB : Database - atk_kantor
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`atk_kantor` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `atk_kantor`;

/*Table structure for table `alat_tulis` */

DROP TABLE IF EXISTS `alat_tulis`;

CREATE TABLE `alat_tulis` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(150) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `alat_tulis` */

insert  into `alat_tulis`(`id`,`nama_barang`,`kategori`,`harga`,`stok`) values 
(1,'Pulpen Gel Hitam 0.5mm','Alat Tulis',4500.00,50),
(2,'Pensil Kayu 2B','Alat Tulis',3000.00,40),
(3,'Kertas HVS A4 80gsm (1 Rim)','Kertas',52000.00,15),
(4,'Sticky Notes Kuning 76x76mm','Kertas',8500.00,30),
(5,'Stapler Ukuran Sedang','Pengarsipan',18000.00,12),
(6,'Isi Stapler No. 10','Pengarsipan',3500.00,35),
(7,'Map Kertas Snelhecter','Pengarsipan',2500.00,60),
(8,'Spidol Whiteboard Hitam','Alat Tulis',9000.00,25),
(9,'Penghapus Karet Putih','Alat Tulis',2000.00,45),
(10,'Lakban Bening 48mm','Perekat',12000.00,20),
(11,'kapur tulis hagoromo','Alat Tulis',500.00,3);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
