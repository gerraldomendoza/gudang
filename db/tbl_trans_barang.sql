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
/*Table structure for table `tbl_trans_barang` */

DROP TABLE IF EXISTS `tbl_trans_barang`;

CREATE TABLE `tbl_trans_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_trans` char(20) NOT NULL,
  `jenis_trans` int(11) DEFAULT NULL,
  `id_pengeluaran` varchar(20) DEFAULT NULL,
  `id_pengadaan` varchar(20) DEFAULT NULL,
  `tgl_trans` date NOT NULL,
  `no_batch` varchar(20) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_batch` int(11) NOT NULL,
  `jml_masuk` int(11) DEFAULT NULL,
  `jml_pengeluaran` int(11) DEFAULT NULL,
  `sisa` int(11) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
