/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 10.1.48-MariaDB : Database - gudang-rsmdj_dev
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Data for the table `tbl_detail_permintaan` */

insert  into `tbl_detail_permintaan`(`id`,`id_permintaan`,`tgl_permintaan`,`kode_barang`,`jumlah_permintaan`,`jumlah_disetujui`,`selisih`,`id_user`,`status`,`opname_at`,`stat_opname`,`stat_opname_unit`,`stok_unit_real`,`stat_permintaan`,`alsn_tolak`) values 
(1,'IPR1749000001','2025-06-04','1010301999000032',20,NULL,NULL,'6684b5266939b','belum',NULL,0,NULL,NULL,0,NULL),
(2,'IPR1749000001','2025-06-04','1010304004000099',10,NULL,NULL,'6684b5266939b','belum',NULL,0,NULL,NULL,0,NULL),
(3,'IPR1749000001','2025-06-04','1020103999000042',10,NULL,NULL,'6684b5266939b','belum',NULL,0,NULL,NULL,0,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
