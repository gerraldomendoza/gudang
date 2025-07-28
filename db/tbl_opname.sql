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
/*Table structure for table `tbl_opname` */

DROP TABLE IF EXISTS `tbl_opname`;

CREATE TABLE `tbl_opname` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_opname` char(20) NOT NULL,
  `id_batch` int(11) NOT NULL,
  `id_ses_opname` int(11) NOT NULL,
  `tgl_opname` date NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_batch` smallint(6) NOT NULL,
  `selisih` smallint(6) DEFAULT NULL,
  `stok_fisik` smallint(6) DEFAULT NULL,
  `id_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_opname` (`id_opname`,`id_batch`,`id_ses_opname`,`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
