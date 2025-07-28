/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 10.5.23-MariaDB-log : Database - gudang-rsmdj
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `tbl_trans_kontrak` */

DROP TABLE IF EXISTS `tbl_trans_kontrak`;

CREATE TABLE `tbl_trans_kontrak` (
  `id_trans_k` char(20) NOT NULL,
  `id_kontrak` int(11) DEFAULT NULL,
  `tgl_trans` date DEFAULT NULL,
  `jenis_trans` int(2) DEFAULT NULL,
  `kode_barang` varchar(20) DEFAULT NULL,
  `jml_brg_kontrak` smallint(6) DEFAULT NULL,
  `jml_brg_terima` smallint(6) DEFAULT NULL,
  PRIMARY KEY (`id_trans_k`),
  KEY `id_kontrak` (`id_kontrak`),
  KEY `kode_barang` (`kode_barang`),
  CONSTRAINT `tbl_trans_kontrak_ibfk_1` FOREIGN KEY (`id_kontrak`) REFERENCES `tbl_kontrak` (`id`),
  CONSTRAINT `tbl_trans_kontrak_ibfk_2` FOREIGN KEY (`kode_barang`) REFERENCES `tbl_barang` (`kode_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
