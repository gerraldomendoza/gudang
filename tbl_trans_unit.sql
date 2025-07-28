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
/*Table structure for table `tbl_trans_unit` */

DROP TABLE IF EXISTS `tbl_trans_unit`;

CREATE TABLE `tbl_trans_unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_trans` varchar(50) NOT NULL,
  `id_pl_unit` varchar(50) DEFAULT NULL,
  `id_pn_unit` varchar(50) DEFAULT NULL,
  `tgl_trans` date NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `jml_masuk` int(11) NOT NULL,
  `jml_pengeluaran` int(11) NOT NULL,
  `sisa` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_trans` (`id_trans`,`id_pl_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
