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
/*Data for the table `tbl_user` */

insert  into `tbl_user`(`id_user`,`username`,`password`,`level`,`nip`,`nama_pegawai`,`id_unit`,`unit_asal`,`jabatan`) values 
('202500000001','yusnimar','$2y$10$tJVQrXspMIp5UKleSes7kOfhzOF4OxQVI.TPrZyawYw6YzXFMsnB.','Unit','','YUSNIMAR',27,'','Staff'),
('65dd53f255aac','admin','$2y$10$0gcBGguDItH7hj0haPdBwOMLwG8yqjYDuUmF/sC5JXO.g.2m319ha','Super Admin','','Admin SIMRS',51,'SIMRS','Staff'),
('65deb087be3e6','rosiyanti','$2y$10$dX9puS03ugAWkXHdGMQoIurab7XXqUmHU7J3hJTnm13T5QuCTElcG','Unit','','ROSIYANTI',5,'IGD','Staff'),
('65e6a005c9512','jumarni','$2y$10$Jebtuhs6AXnkv4P.fH6nYuyhb9DQqOfJ/TP1pUkvz5O54yQbIizL2','Unit','','JUMARNI',8,'AMBUN PAGI','Staff'),
('660cc1a4e3812','admingudang','$2y$10$3lAdrX4rI729OrJ0qKy5G.LCqSiZ4n4iTamAb6ZIcZDmCjeGlGAXm','Admin','','Admin Gudang',17,'Gudang Rumah Tangga','Staff'),
('662874f5e0f26','andiwahyudi','$2y$10$fVWnsFnyHvelQrYwzemUDeBf6XTlOLqKiV7aprGTPKv7FFIQzSInu','Unit','','ANDI WAHYUDI',4,'FARMASI','Staff'),
('6639973972fda','irmayenti','$2y$10$Op5rgBgZZAM17onXb.UE.uRMzzY2GlL2L2GF/Ixnl0s5dJOlzeIVO','Unit','','IRMAYENTI',1,'MATA/THT/HCU2 BEDAH','Staff'),
('6639974a61c02','digesti','$2y$10$gUohaB9D2hXag39phnwVW.vaIffVEHPcXkisWfq4HtCRsMPAyT2se','Unit','','DIGESTI',2,'IRNA NON BEDAH 2','Staff'),
('6639975e07a2b','yusrizal','$2y$10$kQQSd1OGnyV.m8lhujxf2ureh9Hcs0RV8641kU4jznqPpJz7E4Y0W','Unit','','YUSRIZAL',7,'BEDAH','Staff'),
('665e7dfc1d997','lindawati','$2y$10$e/N0OXBXMA3f/W41Y7uQZOkmohjmrDCN7v2k1UjgLNqbwNGoCJJ22','Unit','','LINDAWATI',10,'IPJT/JANTUNG','Staff'),
('6684b4fda5343','andigudang','$2y$10$zCyCs38vDu/YXWwYt.ARgegf3bUuWCCRi2P00hBgjlK7ZZiAMeRSW','Admin','','Andi',17,'Gudang Rumah Tangga','Staff'),
('6684b5266939b','hanif','$2y$10$9xJs9UWUYZiWPY6HZbOk2OLQgoyvqARRcvjVYOTxr5M6wuRyr3JkK','Unit','','Maulana Hanif Alfaro',51,'SIMRS','Staff'),
('6684b54abd2f1','yonaazuya','$2y$10$t7JQCfJsnVgaFyH..g8JyuwGFe31W7EdwYnk2r3ZhLMZDosNm6OPq','Super Admin','','Yona Azuya',51,'SIMRS','Staff'),
('6690da29a6c52','logistikgizi','$2y$10$dDwKhx6xRbsPIrlH2CCxI.tyyA8ibDej4Ro2IT3RPnyLL0BmwCqWa','Unit','','Desriharni',53,'Gizi','Staff'),
('66a868df0fba4','muhammadandre','$2y$10$t9hQQ4dEMuaO9trHmHbKy.9D1SJDQ1RHKSPzse.u3jN2SsZPJbF8q','Admin','','Muhammad Andre, ST',17,'Gudang Rumah Tangga','Asisten Manajer'),
('66ac601c03b84','deby','$2y$10$QQj/Z6BQ5ehH0h9D9/GJN.aX2/OOpYTM.872uiKXI1JyEkP3Z2CDK','TPHP','','deby',34,'TPHP','Staff'),
('66b188711cdec','wiwing','$2y$10$/0Si.KagYr3nEsacpzCCQe.eQZsBDlgBNMzfZF/IoPUpcwSQnd1QS','TPHP','','Wiwing',34,'TPHP','Asisten Manajer'),
('66c3e862478fd','jon','$2y$10$JS07hdaub/fPl4M0T3OGSOvQyHu1Ko1AQDZu7GKAzuGiW6XoaAwFG','TPHP','','Jon',30,'PPK','Staff'),
('67e0c221007b0','indra','$2y$10$wHb5LRmBNfrYmryK.0.6LemzgQFyFc6U.JiXd8LCpmf9olsrD./n6','PPK','199412272023211012','Indra',30,'PPK','Staff'),
('6854c0b0bd761','syahriyatri','$2y$10$Ncntz2hCnvjScwiBaqhncupHuFjiR8.1uqFR2kx7PNVSmKRRGcVbu','Unit','','SYAHRIYATRI',14,'14','Staff');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
