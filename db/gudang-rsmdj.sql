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
/*Table structure for table `tbl_barang` */

DROP TABLE IF EXISTS `tbl_barang`;

CREATE TABLE `tbl_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `stok_global` decimal(10,2) NOT NULL DEFAULT 0.00,
  `active` enum('Y','N') DEFAULT NULL,
  `jenis_barang` varchar(50) DEFAULT NULL,
  `kategori_barang` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `indeks_kode_barang` (`kode_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=410 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_barang_unit` */

DROP TABLE IF EXISTS `tbl_barang_unit`;

CREATE TABLE `tbl_barang_unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tgl_masuk_unit` date NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_unit` smallint(6) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `opname_at` date DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_user` (`id_user`,`id_unit`),
  KEY `id_unit` (`id_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_batch` */

DROP TABLE IF EXISTS `tbl_batch`;

CREATE TABLE `tbl_batch` (
  `id_batch` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengadaan` varchar(20) DEFAULT NULL,
  `tgl_pengadaan` date DEFAULT NULL,
  `no_batch` varchar(20) DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `stok_batch` decimal(10,2) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `opname_at` date DEFAULT NULL,
  PRIMARY KEY (`id_batch`) USING BTREE,
  KEY `INDEKS` (`id_pengadaan`,`no_batch`,`kode_barang`) USING BTREE,
  KEY `data_barang` (`kode_barang`) USING BTREE,
  KEY `no_batch` (`no_batch`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_kontrak` */

DROP TABLE IF EXISTS `tbl_detail_kontrak`;

CREATE TABLE `tbl_detail_kontrak` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_kontrak` varchar(50) DEFAULT NULL,
  `no_faktur` varchar(20) DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `jml_brg_kontrak` smallint(6) DEFAULT NULL,
  `jml_brg_terima` smallint(6) DEFAULT NULL,
  `sisa_brg` smallint(6) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `no_kontrak` (`no_kontrak`),
  KEY `kode_barang` (`kode_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_penerimaan_unit` */

DROP TABLE IF EXISTS `tbl_detail_penerimaan_unit`;

CREATE TABLE `tbl_detail_penerimaan_unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pn_unit` varchar(20) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `jml_masuk` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_pengadaan` */

DROP TABLE IF EXISTS `tbl_detail_pengadaan`;

CREATE TABLE `tbl_detail_pengadaan` (
  `id_pengadaan` varchar(20) NOT NULL,
  `no_kontrak` varchar(50) DEFAULT NULL,
  `no_faktur` varchar(20) DEFAULT NULL,
  `no_batch` varchar(20) DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `jml_pengadaan` smallint(6) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  KEY `INDEKS` (`id_pengadaan`,`no_batch`,`kode_barang`) USING BTREE,
  KEY `kode_barang` (`kode_barang`) USING BTREE,
  KEY `no_batch` (`no_batch`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_pengeluaran` */

DROP TABLE IF EXISTS `tbl_detail_pengeluaran`;

CREATE TABLE `tbl_detail_pengeluaran` (
  `id_pengeluaran` varchar(20) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `jumlah_pengeluaran` smallint(6) NOT NULL,
  `no_batch` varchar(20) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  KEY `INDEKS` (`id_pengeluaran`,`kode_barang`,`no_batch`) USING BTREE,
  KEY `no_batch` (`no_batch`) USING BTREE,
  KEY `kode_barang` (`kode_barang`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_pengeluaran_unit` */

DROP TABLE IF EXISTS `tbl_detail_pengeluaran_unit`;

CREATE TABLE `tbl_detail_pengeluaran_unit` (
  `id_pl_unit` varchar(20) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `jml_pengeluaran` smallint(6) NOT NULL,
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_permintaan` */

DROP TABLE IF EXISTS `tbl_detail_permintaan`;

CREATE TABLE `tbl_detail_permintaan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_permintaan` varchar(20) NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `jumlah_permintaan` smallint(6) NOT NULL,
  `jumlah_disetujui` smallint(6) DEFAULT NULL,
  `selisih` smallint(6) DEFAULT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  `opname_at` date DEFAULT NULL,
  `stat_opname` int(11) DEFAULT NULL,
  `stat_opname_unit` int(11) DEFAULT NULL,
  `stok_unit_real` smallint(6) DEFAULT NULL,
  `stat_permintaan` int(11) DEFAULT NULL,
  `alsn_tolak` text DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_user` (`id_user`) USING BTREE,
  KEY `kode_barang` (`kode_barang`) USING BTREE,
  KEY `INDEKS` (`id_permintaan`,`kode_barang`,`id_user`,`id_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_detail_retur` */

DROP TABLE IF EXISTS `tbl_detail_retur`;

CREATE TABLE `tbl_detail_retur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `retur_id` char(12) NOT NULL,
  `no_faktur` varchar(50) DEFAULT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `no_batch` varchar(50) DEFAULT NULL,
  `jml_retur` int(11) DEFAULT NULL,
  `jml_retur_perbaikan` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `retur_id` (`retur_id`),
  KEY `kode_barang` (`kode_barang`),
  KEY `no_faktur` (`no_faktur`),
  KEY `no_batch` (`no_batch`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_detail_termin` */

DROP TABLE IF EXISTS `tbl_detail_termin`;

CREATE TABLE `tbl_detail_termin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_termin` char(20) DEFAULT NULL,
  `no_kontrak` varchar(50) DEFAULT NULL,
  `no_faktur` char(30) DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `jml_brg_kontrak` int(11) DEFAULT NULL,
  `jml_terima` int(11) DEFAULT NULL,
  `sisa` int(11) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `termin_ke` tinyint(3) DEFAULT NULL,
  `tgl_terima` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `created_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_termin` (`id_termin`),
  KEY `no_kontrak` (`no_kontrak`),
  KEY `no_faktur` (`no_faktur`),
  KEY `kode_barang` (`kode_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_jenis_barang` */

DROP TABLE IF EXISTS `tbl_jenis_barang`;

CREATE TABLE `tbl_jenis_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `status` enum('yes','no') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_kontrak` */

DROP TABLE IF EXISTS `tbl_kontrak`;

CREATE TABLE `tbl_kontrak` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_kontrak` varchar(50) DEFAULT NULL,
  `no_faktur` varchar(20) DEFAULT NULL,
  `kode_anggaran` varchar(10) DEFAULT NULL,
  `tgl_kontrak_awal` date DEFAULT NULL,
  `tgl_kontrak_akhir` date DEFAULT NULL,
  `tgl_faktur` datetime DEFAULT current_timestamp(),
  `tgl_terima` date DEFAULT NULL,
  `tgl_terima_kontrak` date DEFAULT NULL,
  `id_supplier` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `st_kontrak` int(11) DEFAULT NULL,
  `id_user` varchar(50) DEFAULT NULL,
  `retur_id` char(12) DEFAULT NULL,
  `id_termin` char(20) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `no_kontrak` (`no_kontrak`),
  KEY `id_supplier` (`id_supplier`),
  KEY `retur_id` (`retur_id`),
  KEY `id_termin` (`id_termin`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_opname` */

DROP TABLE IF EXISTS `tbl_opname`;

CREATE TABLE `tbl_opname` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_opname` char(20) NOT NULL,
  `id_batch` int(11) NOT NULL,
  `id_ses_opname` int(11) NOT NULL,
  `tgl_opname` datetime NOT NULL,
  `no_batch` char(20) DEFAULT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_batch` smallint(6) NOT NULL,
  `selisih` smallint(6) DEFAULT NULL,
  `stok_fisik` smallint(6) DEFAULT NULL,
  `id_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_opname` (`id_opname`,`id_batch`,`id_ses_opname`,`id_user`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_opname_pending` */

DROP TABLE IF EXISTS `tbl_opname_pending`;

CREATE TABLE `tbl_opname_pending` (
  `id` char(20) NOT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `id_batch` int(11) DEFAULT NULL,
  `no_batch` varchar(20) DEFAULT NULL,
  `stok_sistem` int(11) DEFAULT NULL,
  `stok_fisik` int(11) DEFAULT NULL,
  `selisih` int(11) DEFAULT NULL,
  `tgl_opname` datetime DEFAULT NULL,
  `id_session` int(11) DEFAULT NULL,
  `id_user` varchar(50) DEFAULT NULL,
  `jenis_so` int(2) DEFAULT NULL,
  `status` int(2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kode_barang` (`kode_barang`,`id_batch`,`id_session`,`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_opname_unit` */

DROP TABLE IF EXISTS `tbl_opname_unit`;

CREATE TABLE `tbl_opname_unit` (
  `id_opname` char(20) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `id_ses_opname` int(11) DEFAULT NULL,
  `tgl_opname` datetime DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `stok_sistem` int(11) DEFAULT NULL,
  `stok_fisik` int(11) DEFAULT NULL,
  `selisih` int(11) DEFAULT NULL,
  `id_user` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_opname`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_opname_unit_pending` */

DROP TABLE IF EXISTS `tbl_opname_unit_pending`;

CREATE TABLE `tbl_opname_unit_pending` (
  `id` char(20) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `stok_sistem` int(11) DEFAULT NULL,
  `stok_fisik` int(11) DEFAULT NULL,
  `selisih` int(11) DEFAULT NULL,
  `tgl_opname` datetime DEFAULT NULL,
  `id_session` int(11) DEFAULT NULL,
  `id_user` varchar(50) DEFAULT NULL,
  `jenis_so` int(2) DEFAULT NULL,
  `status` int(2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kode_barang` (`kode_barang`,`id_session`,`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_penerimaan_unit` */

DROP TABLE IF EXISTS `tbl_penerimaan_unit`;

CREATE TABLE `tbl_penerimaan_unit` (
  `id_pn_unit` varchar(20) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `id_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pn_unit`) USING BTREE,
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_pengadaan` */

DROP TABLE IF EXISTS `tbl_pengadaan`;

CREATE TABLE `tbl_pengadaan` (
  `id_pengadaan` varchar(20) NOT NULL,
  `tgl_pengadaan` date DEFAULT NULL,
  `id_supplier` varchar(15) DEFAULT NULL,
  `id_user` varchar(50) DEFAULT NULL,
  `no_batch` varchar(20) DEFAULT NULL,
  `id_termin` char(20) DEFAULT NULL,
  PRIMARY KEY (`id_pengadaan`) USING BTREE,
  KEY `id_user` (`id_user`) USING BTREE,
  KEY `INDEKS` (`id_supplier`,`id_user`,`no_batch`,`id_termin`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_pengeluaran` */

DROP TABLE IF EXISTS `tbl_pengeluaran`;

CREATE TABLE `tbl_pengeluaran` (
  `id_pengeluaran` varchar(20) NOT NULL,
  `tgl_pengeluaran` date NOT NULL,
  `id_permintaan` varchar(20) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pengeluaran`) USING BTREE,
  KEY `INDEKS` (`id_permintaan`) USING BTREE,
  KEY `id_user` (`id_user`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_pengeluaran_unit` */

DROP TABLE IF EXISTS `tbl_pengeluaran_unit`;

CREATE TABLE `tbl_pengeluaran_unit` (
  `id_pl_unit` varchar(20) NOT NULL,
  `tgl_pengeluaran` date NOT NULL,
  `id_user` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pl_unit`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_retur` */

DROP TABLE IF EXISTS `tbl_retur`;

CREATE TABLE `tbl_retur` (
  `retur_id` char(12) NOT NULL,
  `jenis_retur` int(11) DEFAULT NULL,
  `no_kontrak` varchar(100) DEFAULT NULL,
  `tgl_retur` date DEFAULT NULL,
  `tgl_perbaikan_retur` date DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `is_active` enum('yes','no') DEFAULT NULL,
  `status_retur` int(11) DEFAULT NULL,
  PRIMARY KEY (`retur_id`),
  KEY `no_kontrak` (`no_kontrak`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_ses_opname` */

DROP TABLE IF EXISTS `tbl_ses_opname`;

CREATE TABLE `tbl_ses_opname` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` varchar(50) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `tgl_aktif` datetime NOT NULL,
  `tgl_selesai` datetime NOT NULL,
  `mode` int(2) DEFAULT NULL,
  `status` enum('yes','no') NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_supplier` */

DROP TABLE IF EXISTS `tbl_supplier`;

CREATE TABLE `tbl_supplier` (
  `id_supplier` varchar(20) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `telp` varchar(20) NOT NULL,
  PRIMARY KEY (`id_supplier`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_termin` */

DROP TABLE IF EXISTS `tbl_termin`;

CREATE TABLE `tbl_termin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_termin` char(20) DEFAULT NULL,
  `no_kontrak` varchar(50) NOT NULL,
  `id_kontrak` int(11) DEFAULT NULL,
  `jml_termin` tinyint(3) DEFAULT NULL,
  `termin_ke` tinyint(3) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` int(2) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `no_kontrak` (`no_kontrak`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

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
  KEY `kode_barang` (`kode_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_trans_unit` */

DROP TABLE IF EXISTS `tbl_trans_unit`;

CREATE TABLE `tbl_trans_unit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jenis_trans` int(11) DEFAULT NULL,
  `id_trans` varchar(50) NOT NULL,
  `id_pl_unit` varchar(50) DEFAULT NULL,
  `id_pn_unit` varchar(50) DEFAULT NULL,
  `id_opname` varchar(50) DEFAULT NULL,
  `tgl_trans` date NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `jml_masuk` int(11) NOT NULL,
  `jml_pengeluaran` int(11) NOT NULL,
  `sisa` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_trans` (`id_trans`,`id_pl_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*Table structure for table `tbl_unit_name` */

DROP TABLE IF EXISTS `tbl_unit_name`;

CREATE TABLE `tbl_unit_name` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_unit` varchar(100) DEFAULT NULL,
  `instalasi` varchar(100) DEFAULT NULL,
  `status` enum('yes','no') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Table structure for table `tbl_user` */

DROP TABLE IF EXISTS `tbl_user`;

CREATE TABLE `tbl_user` (
  `id_user` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(50) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama_pegawai` varchar(255) NOT NULL,
  `id_unit` int(11) DEFAULT NULL,
  `unit_asal` varchar(255) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  PRIMARY KEY (`id_user`) USING BTREE,
  KEY `id_unit` (`id_unit`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
