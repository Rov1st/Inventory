-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: invasabri
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(100) NOT NULL,
  `stok` int(5) NOT NULL,
  `min_stok` int(5) NOT NULL DEFAULT 0,
  `status` enum('Tersedia','Habis','Hampir Habis') NOT NULL DEFAULT 'Tersedia',
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` enum('Pinjam','Minta') NOT NULL DEFAULT 'Pinjam',
  `jns_barang` varchar(75) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES (1,'KERTAS A4',120,0,'Tersedia','Rak: 1.0 Satuan: RIM Harga Pokok: 39000.0','barang/3g8dd6l5SObKgyNKekJyOAYASfnqs9EW0bPmv3pj.jpg','Minta','ATK','2025-12-29 04:12:54','2025-12-29 19:30:25'),(2,'LEM STICK',30,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 5000.0','barang/HUzL3COqtE8tHt2lYGv2N9957hdztbFmuu6a17Rv.jpg','Minta','ATK',NULL,'2025-12-29 19:49:20'),(3,'HEKTER BESAR',10,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/rd0wMzka53QJdpK6qjWBoIHBZ7Dygrn7AfgVDTmo.jpg','Minta','ATK',NULL,'2025-12-29 19:50:16'),(4,'HEKTER KECIL',17,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 15500.0','barang/N5wkMnSACRN0VcxwRJgetXyXIwlOR1bBZdQrzoxq.jpg','Minta','ATK',NULL,'2025-12-29 19:51:10'),(5,'GUNTING BESAR',7,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 19800.0','barang/P5Vb1ofK45fZ1DxLsqIcKwO4TXzR0yn9FEzzQ1I5.jpg','Minta','ATK',NULL,'2025-12-29 19:52:11'),(6,'GUNTING KECIL',3,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/d6qYoRUOsApH7qdEkgOtN47axlRLGPCO7dezXr14.jpg','Minta','ATK',NULL,'2025-12-29 19:53:41'),(7,'PENGGARIS',4,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 21200.0','barang/bnoZj0ixHLNzjq3D0KMR90Inz6sBHJGvflXO20rX.jpg','Minta','ATK',NULL,'2025-12-29 19:54:51'),(8,'STAPLE REMOVE',4,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/fVFcdBvm4l2DF3mOdt1BabHAbvisNbtIVlb3XtVE.jpg','Minta','ATK',NULL,'2025-12-29 19:55:45'),(9,'ISI HEKTER BESAR',5,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/PDFuK2aj1Sm0iWjy4aTQpbbR0onKfGNr0jxme1uV.jpg','Minta','ATK',NULL,'2025-12-29 19:56:36'),(10,'ISI HEKTER KECIL',30,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/NVRUHrq1T62noIfO5s2wsOrDwHodABA2nzoPkVqd.jpg','Minta','ATK',NULL,'2025-12-29 19:57:23'),(11,'CUTTER BESAR',2,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/uczmKhQDhfUBVqTNQrlBu8BsQ4gj4pFeOHptJHU6.jpg','Minta','ATK',NULL,'2025-12-29 19:58:02'),(12,'KERTAS F4',11,0,'Tersedia','Rak: 1.0 Satuan: RIM Harga Pokok: 10000.0','barang/LDFwSciRhL79ay1XtJWS0prRkYGIC2ZV9zHvhRZd.jpg','Minta','ATK',NULL,'2025-12-29 19:31:55'),(13,'CUTTER KECIL',5,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 6200.0','barang/g8YmM2EZLdvsnwXANds1NZCzJmUsbnllDCtZgSsV.jpg','Minta','ATK',NULL,'2025-12-29 19:58:43'),(14,'RAUTAN',4,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/LJdNhMIneNh3ev2siQpl4q6JdC1YdYlqV04tNyjl.jpg','Minta','ATK',NULL,'2025-12-29 20:00:08'),(15,'STICKY NOTE',9,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/aYH1HNUbH6oEwPL9xmUF4hnzN8evJHBiRrGiEcEn.jpg','Minta','ATK',NULL,'2025-12-29 20:01:05'),(16,'STICKY SIGN HERE',3,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/Gygd0kAvP570I6mp6IDdahkNG9L4B4AexpR3mqbK.jpg','Minta','ATK',NULL,'2025-12-29 20:02:27'),(17,'TRIGONAL CLIP',19,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/XLEQM4dwFzw53RLEVVbIbuzKAPuKoDwGVViTioE4.jpg','Minta','ATK',NULL,'2025-12-29 20:05:13'),(18,'BINDER CLIP BESAR (260)',1,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/8GrxPITQcsCRjKCMY4ocXhlpVloJi8Q3DZT80ZYK.jpg','Minta','ATK',NULL,'2025-12-29 20:06:04'),(19,'BINDER CLIP SEDANG (200)',6,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/DcCV9ii0hVkLv88f8DfpCwLIcpcwdJft4WM9BhZc.jpg','Minta','ATK',NULL,'2025-12-29 20:06:59'),(20,'BINDER CLIP KECIL (107/111)',20,0,'Tersedia','Rak: 1.0 Satuan: BOX Harga Pokok: 10000.0','barang/QWSrl1wXEmlFSWFio2L6NvmTLRzXKwB55WLEMb26.jpg','Minta','ATK',NULL,'2025-12-29 20:08:27'),(21,'BATERAI AAA',18,5,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/htjMKWYasqXcabLcyJgSX1y0TTdpFj5rdL3GQGCR.jpg','Minta','ATK',NULL,'2025-12-29 20:26:34'),(22,'BATERAI AA',26,5,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 2200.0','barang/EVcewbEe8ARnDO4IdBvl4Vj2WLbU7esFRXNVzDpR.jpg','Minta','ATK',NULL,'2025-12-29 20:27:18'),(23,'KERTAS BURAM',1,0,'Tersedia','Rak: 1.0 Satuan: RIM Harga Pokok: 28000.0','barang/V342Px0fObR8XCswhSIRBlCvnnz1SrHgXXbEMNSs.jpg','Minta','ATK',NULL,'2025-12-29 19:33:05'),(24,'TINTA EPSON C',0,5,'Habis','Rak: 1.0 Satuan: BOTOL Harga Pokok: 10000.0','barang/YRzL68TsIBeevz61R6Hj6Zwj0tc1dgnLPh6IyQiw.jpg','Minta','ATK',NULL,'2025-12-29 20:28:42'),(25,'TINTA EPSON M',0,5,'Habis','Rak: 1.0 Satuan: BOTOL Harga Pokok: 10000.0','barang/NlojLcUvdjUAKlJUEygD6MOGp4uSVEYzgX9pxgMG.jpg','Minta','ATK',NULL,'2025-12-29 20:29:34'),(26,'TINTA EPSON Y',0,5,'Habis','Rak: 1.0 Satuan: BOTOL Harga Pokok: 10000.0','barang/pCgE3k4xlCEVqurldJ8GRwpthn2kc61ki5gzLp1i.jpg','Minta','ATK',NULL,'2025-12-29 20:29:48'),(27,'TINTA EPSON K',0,5,'Habis','Rak: 1.0 Satuan: BOTOL Harga Pokok: 10000.0','barang/HyHURybOdsQrvDKYLGkVyY9QbYiCsYam5CcqN2R4.jpg','Minta','ATK',NULL,'2025-12-29 20:30:04'),(28,'LAKBAN COKLAT',5,5,'Hampir Habis','Rak: 1.0 Satuan: ROLL Harga Pokok: 8000.0','barang/um5e8sP6KSYbbgL6VWNNGjw1inHGHjfLmAZR43Vk.jpg','Minta','ATK',NULL,'2025-12-29 19:35:57'),(29,'LAKBAN BENING',10,5,'Tersedia','Rak: 1.0 Satuan: ROLL Harga Pokok: 8000.0','barang/4fJCV9phQ482gPPUe2YyRJC6jJSFyKkYslft8ftd.jpg','Minta','ATK',NULL,'2025-12-29 19:35:44'),(30,'LAKBAN HITAM',7,5,'Tersedia','Rak: 1.0 Satuan: ROLL Harga Pokok: 10000.0','barang/UtLaoHmR0jNR9RB1eLRUMh4wO2tkoUG7HUZyLLmA.jpg','Minta','ATK',NULL,'2025-12-29 19:37:00'),(31,'KERTAS ANTRIAN',14,5,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 15000.0','barang/ybKTHDKTc8Y6X4H0CX48Ri16t572sT9NEFZJY2Xx.jpg','Minta','ATK',NULL,'2025-12-29 19:40:05'),(32,'PITA PRINTER',3,5,'Hampir Habis','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/8Ncjbef9MPbDmt5WdUwtY2bCjbG40uXlJRDbeArc.jpg','Minta','ATK',NULL,'2025-12-29 19:41:27'),(33,'KERTAS CONTINOUS',5,5,'Hampir Habis','Rak: 1.0 Satuan: RIM Harga Pokok: 310000.0','barang/ZEhJbGfNaINE5GOcRPW9SZqdP8kmncprJHz4juM9.jpg','Minta','ATK',NULL,'2025-12-29 19:42:31'),(34,'BALLPOIN (Hitam/Biru)',86,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 3000.0','barang/RqF6NsUggb4CJWtKeDeFcPDgP94UzxTw9G787Osp.jpg','Minta','ATK',NULL,'2025-12-29 19:34:42'),(35,'PUCH HOLE',1,3,'Hampir Habis','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/RbTsiVVtEcJWgr9eTr8T9me8YEFCzjaR5xLr5Rac.jpg','Minta','ATK',NULL,'2025-12-29 19:45:20'),(36,'STABILO',11,5,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/PPIjXBSHNZRVkeDQZ9lxsULw0HDVBh1TRtvq9wFC.jpg','Minta','ATK',NULL,'2025-12-29 19:46:25'),(37,'BALLPOINT MEJA',4,5,'Hampir Habis','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/7AxKejSk3OB4gxTwCPqyRsrUzxNKgxzNnixLZONb.jpg','Minta','ATK',NULL,'2025-12-29 19:47:57'),(38,'LAKBAN KERTAS (Besar/Kecil)',5,5,'Hampir Habis','Rak: 1.0 Satuan: ROLL Harga Pokok: 300.0','barang/6xEHcn2ebA2eIganQqtRv9UVdBTIJzNQRo7eWCi6.jpg','Minta','ATK',NULL,'2025-12-29 19:48:54'),(39,'DOUBLE TAPE TEBAL (Besar/Kecil)',3,5,'Hampir Habis','Rak: 1.0 Satuan: ROLL Harga Pokok: 10000.0','barang/B0NX3BEeL85QFY5vUkc3cbtnSTDqhLnESadP2Ccb.jpg','Minta','ATK',NULL,'2025-12-29 19:56:04'),(40,'DOUBLE TAPE TIPIS (Besar/Kecil)',4,5,'Hampir Habis','Rak: 1.0 Satuan: ROLL Harga Pokok: 10000.0','barang/kYPpbwVK9blEyWdaPDCmXMh3afepo1LWsCGPmLqa.jpg','Minta','ATK',NULL,'2025-12-29 20:04:52'),(41,'KARET',2,0,'Tersedia','Rak: 1.0\nSatuan: PAK\nHarga Pokok: 30000.0','','Minta','ATK',NULL,NULL),(42,'PLASTIK FOTO',5,5,'Hampir Habis','Rak: 1.0 Satuan: PAK Harga Pokok: 4000.0','barang/rRDb7S5kZmBVCYlfZUrZlEofoaKuRTonYqCtAiVE.jpg','Minta','ATK',NULL,'2025-12-29 20:10:38'),(43,'SELOTIP KECIL',8,5,'Tersedia','Rak: 1.0 Satuan: ROLL Harga Pokok: 400.0','barang/dAXaA4PSiuZF65cL5s4mf1tIzXwPWg12CtRkLUK1.jpg','Minta','ATK',NULL,'2025-12-29 20:11:27'),(44,'PEWANGI GANTUNG',15,5,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 12000.0','barang/YlRFIceNc7kH2oJn99aadXc75VThUvyfXkhAho9t.jpg','Minta','PWR',NULL,'2025-12-29 20:13:18'),(45,'BALLINER (Hitam/Biru)',17,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/x5RSTbz5adbFxuk1cmbWjAuQsAIfZj1kJ0D1hyPT.jpg','Minta','ATK',NULL,'2025-12-29 19:35:26'),(46,'PEWANGI SEMPROT',1,5,'Hampir Habis','Rak: 2.0 Satuan: BOTOL Harga Pokok: 32000.0','barang/XjeXBI3i77LKqC0NmHogjXFWJQtTqI89aMMXUWfF.jpg','Minta','PWR',NULL,'2025-12-29 20:21:22'),(47,'PEWANGI MEJA',4,5,'Hampir Habis','Rak: 2.0 Satuan: BOTOL Harga Pokok: 32000.0','barang/yOaPuLCblXZ8mxhnSMsd4u2a1ZtXFZ1fA98arsPv.jpg','Minta','PWR',NULL,'2025-12-29 20:22:24'),(48,'CAIRAN PEMBERSIH LANTAI',12,5,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 11000.0','barang/8Lc3p5uVI3t778Izn7RgtJNFFnniBDQNnRCRlnfe.jpg','Minta','SRK',NULL,'2025-12-29 20:23:16'),(49,'CAIRAN KARBOL',5,5,'Hampir Habis','Rak: 2.0 Satuan: PCS Harga Pokok: 15000.0','barang/Xa4B5KTlOBX6yjgooWjy21GgpqQZ33VXlRuqabqj.jpg','Minta','SRK',NULL,'2025-12-29 20:24:50'),(50,'CAIRAN PORSELEN',6,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 23000.0','barang/8cahPvDKYfGhlQrLhNtjaenuG8zqGfo1Ob9FiQNE.png','Minta','SRK',NULL,'2025-12-29 20:02:24'),(51,'TISSUE',29,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 5500.0','barang/xn6JCAVXN3zhPyKYblT8nFaaRgs174O7ghNVl0aF.png','Minta','SRK',NULL,'2025-12-29 19:29:17'),(52,'CAIRAN KACA',12,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 4000.0','barang/E8cgd98NRFgPip97YrG5mbA9JwgMnQAnTUk8norz.png','Minta','SRK',NULL,'2025-12-29 19:30:25'),(53,'SABUN CUCI PIRING',5,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 10000.0','barang/v3bvDyuBCwXZraLa1kdGOIL8HndwkL5hlX4NBrFc.png','Minta','SRK',NULL,'2025-12-29 19:31:44'),(54,'SEMPROTAN SERANGGA',2,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 30000.0','barang/CYW2CW1ReJjD5KWUMEqRB5uwqn5h1p00SN5jnDjf.png','Minta','DSR',NULL,'2025-12-29 19:32:53'),(55,'KAMPER',5,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 22000.0','barang/Jj10QJHdJWFALbYoG1FIvDjalPPRostp1Jes2uyQ.png','Minta','DSR',NULL,'2025-12-29 19:33:54'),(56,'PENSIL',39,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/RXYyywNqzI2jhSyL51eIyYd3urvTH4hv0rB2vbsk.jpg','Minta','ATK',NULL,'2025-12-29 19:36:14'),(57,'SABUN COLEK/DETERGEN',7,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 2000.0','barang/DjI39gTUo0TSvatydWodA0vxukfRFieeNefC7lVI.png','Minta','SRK',NULL,'2025-12-29 19:35:33'),(58,'RACUN TIKUS',1,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 10000.0','barang/p1E2lIuj3APb6pAKTSLIwKRSvZEWkgpFmaoIhIbE.png','Minta','DSR',NULL,'2025-12-29 19:34:29'),(59,'BUKU',10,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 30800.0','barang/nS2Jg6g5ohJIkiJ3V1BElnLafzCixFrsqzUyZ6DI.png','Minta','ATK',NULL,'2025-12-29 19:36:20'),(60,'LAMPU',19,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 18000.0','barang/U3TEzG6Vj1MdWuHoobD1Z53FcrtkQfJh4a2BgwWF.png','Minta','PG',NULL,'2025-12-29 19:36:58'),(61,'MATERAI',15,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/18mvNuvbb37LuZkZyAnFrNRzh5kMEXtV8d95Y5dg.png','Minta','ATK',NULL,'2025-12-29 19:37:48'),(62,'PAPER CUP',15,0,'Tersedia','Rak: 2.0 Satuan: PAK Harga Pokok: 10000.0','barang/JuTCKEoh1yFueJLhJFKs8BbkDZIC1oZlDsZqPwX4.png','Minta','MKN',NULL,'2025-12-29 19:38:43'),(63,'TEH CELUP',17,0,'Tersedia','Rak: 2.0 Satuan: BOX Harga Pokok: 10000.0','barang/mBUj69lFEyANehklIHd45DtAr42VNidBUfHnTqOz.png','Minta','MKN',NULL,'2025-12-29 19:39:08'),(64,'PERMEN',11,0,'Tersedia','Rak: 2.0 Satuan: PAK Harga Pokok: 10000.0','barang/0omullIWBJpr1FIuFrMTX2esvEwfNxotpQ193YNM.png','Minta','MKN',NULL,'2025-12-29 19:39:56'),(65,'GULA',11,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 10000.0','barang/qO7VatoHYMsSjm8shTD9OILB4dKjF7nU2QQAEAEg.png','Minta','MKN',NULL,'2025-12-29 19:40:21'),(66,'KOPI HITAM',5,0,'Tersedia','Rak: 2.0 Satuan: PAK Harga Pokok: 10000.0','barang/ulB30kb0Dx1VW90j84Mwg4KmosnaOia4bUBYuHB7.png','Minta','MKN',NULL,'2025-12-29 19:41:10'),(67,'SPIDOL BESAR',6,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/QPAJ8VIYpFOPLAi9lHvfefeYRnOOAB3oCtDXeGOU.jpg','Minta','ATK',NULL,'2025-12-29 19:37:02'),(68,'KOPI MIX',4,0,'Tersedia','Rak: 2.0 Satuan: PAK Harga Pokok: 10000.0','barang/3RYCAfY8FRjVGtjqUSAMdHvLVlhB7UseogZ6Urpj.png','Minta','MKN',NULL,'2025-12-29 19:41:49'),(69,'SNACK CAMPUR',0,0,'Habis','Rak: 2.0 Satuan: PCS Harga Pokok: 10000.0','barang/CzaW3gHL17v6UEl2X22i1Vr4mJSefGXNrvst5ave.png','Minta','MKN',NULL,'2025-12-29 19:42:45'),(70,'SABUN MANDI / CUCI TANGAN',6,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 16000.0','barang/lF2c6LUdtm3y1e5XmFWr1qiOf1RW9Cp3ibNTCpdz.png','Minta','SRK',NULL,'2025-12-29 19:44:47'),(71,'KERTAS FOTO',26,0,'Tersedia','Rak: 1.0 Satuan: LEMBAR Harga Pokok: 750.0','barang/XWS8Ptd7UjPPZu4MbEilj4tAy3YCRjmLLj7DeLVM.png','Minta','ATK',NULL,'2025-12-29 19:46:00'),(72,'PLASTIK SAMPAH',15,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 16000.0','barang/co4I7QD8t10YCVEQSd75ey1hQn4sHYwN0drgNE0q.png','Minta','SRK',NULL,'2025-12-29 19:46:43'),(73,'PEWANGI MOBIL',5,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 18000.0','barang/j8tD32YNdVXvJiXa8FPVmmhwsluhH7Letx1GIk72.png','Minta','PWR',NULL,'2025-12-29 19:48:50'),(74,'KERTAS STIKER',12,0,'Tersedia','Rak: 1.0 Satuan: LEMBAR Harga Pokok: 620.0','barang/zBRXV37yS7GGKuMy84sNBcKL5B9pzaW4fzvxmQ4p.png','Minta','ATK',NULL,'2025-12-29 19:49:32'),(75,'KERTAS KADO',10,0,'Tersedia','Rak: 1.0 Satuan: LEMBAR Harga Pokok: 3500.0','barang/kqfGU9B0jiVIKOiSlsQ0sIl9lbLKjSNjEmJwF8TM.png','Minta','ATK',NULL,'2025-12-29 19:50:09'),(76,'TEMPAT BALLPOINT/PENSIL',0,0,'Habis','Rak: 1.0 Satuan: PCS Harga Pokok: 32000.0','barang/54HDqnaUkny7KpCtJzZLzU2iXJanzsvpATLc3rTY.png','Minta','ATK',NULL,'2025-12-29 19:51:47'),(77,'TISSUE BASAH',1,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 15000.0','barang/pneumleRotWxQxLQtsq20CQeQMHQhOjkyOMV521M.png','Minta','SRK',NULL,'2025-12-29 19:56:15'),(78,'SPIDOL KECIL',24,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 10000.0','barang/FE5StSlMQk10Kw29tISGBSdqULOpjMJWclsthzaH.jpg','Minta','ATK',NULL,'2025-12-29 19:37:46'),(79,'KANEBO',2,0,'Tersedia','Rak: 2.0 Satuan: PCS Harga Pokok: 30000.0','barang/FDui69UlJoy3zP36xEYz5Klw1Vb5OU5Ezr5OYD86.png','Minta','SRK',NULL,'2025-12-29 19:56:47'),(80,'PENGHAPUS',24,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 1000.0','barang/CdZKhumEalTOqI7tmhpZFlfHRjxz0jjFwBe9dWiG.png','Minta','ATK',NULL,'2025-12-29 19:57:26'),(81,'TIPEX (Cair/Roll)',21,0,'Tersedia','Rak: 1.0 Satuan: PCS Harga Pokok: 5000.0','barang/9KALowQRKihepgc2b8PfnUc2MCQaGwvAEGyYUzov.jpg','Minta','ATK',NULL,'2025-12-29 19:48:27');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barang_hilang`
--

DROP TABLE IF EXISTS `barang_hilang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang_hilang` (
  `id_pinjam` int(11) NOT NULL,
  `id_barang` int(4) NOT NULL,
  `id_peminjam` int(11) NOT NULL,
  `jumlah` int(5) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('Belum','Selesai') NOT NULL DEFAULT 'Belum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `id_barang` (`id_barang`),
  KEY `id_peminjjam` (`id_peminjam`),
  KEY `id_pinjam` (`id_pinjam`),
  CONSTRAINT `barang_hilang_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`),
  CONSTRAINT `barang_hilang_ibfk_2` FOREIGN KEY (`id_peminjam`) REFERENCES `karyawan` (`id_krywn`),
  CONSTRAINT `barang_hilang_ibfk_3` FOREIGN KEY (`id_pinjam`) REFERENCES `pinjam` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_hilang`
--

LOCK TABLES `barang_hilang` WRITE;
/*!40000 ALTER TABLE `barang_hilang` DISABLE KEYS */;
/*!40000 ALTER TABLE `barang_hilang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barang_hilangs`
--

DROP TABLE IF EXISTS `barang_hilangs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang_hilangs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_hilangs`
--

LOCK TABLES `barang_hilangs` WRITE;
/*!40000 ALTER TABLE `barang_hilangs` DISABLE KEYS */;
/*!40000 ALTER TABLE `barang_hilangs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_pinjam`
--

DROP TABLE IF EXISTS `detail_pinjam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pinjam` (
  `id_pinjam` int(11) NOT NULL,
  `id_barang` int(4) NOT NULL,
  `qty` int(6) NOT NULL,
  `kategori` enum('Pinjam','Minta','Hilang','Konfirmasi Minta') NOT NULL DEFAULT 'Pinjam',
  KEY `id_pinjam` (`id_pinjam`),
  KEY `id_barang` (`id_barang`),
  CONSTRAINT `detail_pinjam_ibfk_1` FOREIGN KEY (`id_pinjam`) REFERENCES `pinjam` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_pinjam_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pinjam`
--

LOCK TABLES `detail_pinjam` WRITE;
/*!40000 ALTER TABLE `detail_pinjam` DISABLE KEYS */;
/*!40000 ALTER TABLE `detail_pinjam` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_barang`
--

DROP TABLE IF EXISTS `jenis_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(75) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_barang`
--

LOCK TABLES `jenis_barang` WRITE;
/*!40000 ALTER TABLE `jenis_barang` DISABLE KEYS */;
INSERT INTO `jenis_barang` VALUES (1,'ATK','2025-12-29 18:32:08','2025-12-29 18:32:08'),(2,'PWR','2025-12-29 18:32:21','2025-12-29 18:32:21'),(3,'SRK','2025-12-29 18:32:39','2025-12-29 18:32:39'),(4,'MKN','2025-12-29 18:32:46','2025-12-29 18:32:46'),(5,'DSR','2025-12-29 18:32:54','2025-12-29 18:32:54'),(6,'PG','2025-12-29 18:33:01','2025-12-29 18:33:01');
/*!40000 ALTER TABLE `jenis_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `karyawan`
--

DROP TABLE IF EXISTS `karyawan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `karyawan` (
  `id_krywn` int(11) NOT NULL AUTO_INCREMENT,
  `id_karyawan` varchar(25) NOT NULL,
  `nama_karyawan` varchar(50) NOT NULL,
  `kode_kancab` varchar(5) NOT NULL,
  `jabatan` varchar(25) NOT NULL,
  `status_karyawan` int(1) NOT NULL,
  `posisi` varchar(20) NOT NULL,
  `foto_karyawan` varchar(255) DEFAULT NULL,
  `password` varchar(150) NOT NULL,
  `tgl_entry` date NOT NULL,
  `role` enum('Admin','User') DEFAULT 'User',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_krywn`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `karyawan`
--

LOCK TABLES `karyawan` WRITE;
/*!40000 ALTER TABLE `karyawan` DISABLE KEYS */;
INSERT INTO `karyawan` VALUES (1,'admin','Administrator','KC02','Administrator',1,'gudangadmin','admin.jpg','$2y$12$b/jOKbEEi5ZCgpnkviZS2eGOF4FtE7.tVGd4dPDPHlYBuaUvxl8qa','2024-09-07','Admin',NULL,'2025-12-02 00:46:24'),(2,'siti.afifah','Siti Afifah','KC02','KABID YANGGAN',1,'arsipsurat','admin.jpg','Tasbih515!!','2024-09-07','User',NULL,NULL),(3,'yohanes','Yohanes D Setyawan','KC02','STAF BID YANGGAN',1,'arsipsurat','admin.jpg','1234','2024-09-07','User',NULL,NULL),(4,'nina','Nina Nurhayati, A.Md','KC02','STAF BID YANGGAN',1,'arsipsurat','nina.jpg','1234','2024-09-07','User',NULL,NULL),(5,'sri','Sri Astuti Widyawati','KC02','STAF BID YANGGAN',1,'arsipsurat','sri.jpg','1234','2024-09-07','User',NULL,NULL),(6,'anggun','Anggun Patriana, S.Kom','KC02','STAF BID YANGGAN',1,'arsipsurat','AnggunPatriana.jpeg','1234','2024-09-07','User',NULL,NULL),(7,'reni','Reni Subagja','KC02','STAF BID ADUM',1,'arsipadum','admin.png','1234','2024-09-07','User',NULL,NULL),(8,'puspita','Puspita','KC02','STAF BID YANGGAN',1,'arsipsurat','Puspita.jpg','1234','2024-09-07','User',NULL,NULL),(9,'yoga','Yoga Purwana, A.Md','KC02','STAF BID ADUM',1,'arsipadum','Yoga.jpg','1234','2024-09-07','User',NULL,NULL),(10,'wahid','Wahid Ardiansyah','KC02','STAF BID YANGGAN',0,'arsipsurat','Wahid.jpeg','260995','2024-09-07','User',NULL,NULL),(11,'ruli','Ruli','KC02','STAF BID YANGGAN',1,'arsipsurat','Ruli.jpg','1234','2024-09-07','User',NULL,NULL),(12,'melia','Melia','KC02','STAF BID ADUM',0,'arsipadum','Melia.jpg','1234','2024-09-07','User',NULL,NULL),(13,'yagi','Yagi Novando','KC02','STAF BID ADUM',1,'arsipsurat','admin.jpg','1234','2024-09-07','User',NULL,NULL),(14,'ghanis','Ghanis CHaerunnisa','KC02','STAF BID YANGGAN',0,'arsipsurat','admin.jpg','1234','2024-09-07','User',NULL,NULL),(19,'dina','Dina Fitri Yulianti','KC02','STAF BID YANGGAN',1,'arsipsurat','dina.jpeg','1234','2024-09-07','User',NULL,NULL),(20,'anggi','Anggi Nuzul Bahry Hasibuan','KC02','KABID ADUM',1,'arsipadum','admin.jpg','1234','2024-09-07','User',NULL,NULL),(21,'wicak','Adhi Wicaksono','KC02','STAF BID ADUM',1,'arsipadum','Wicak.jpeg','1234','2024-09-07','User',NULL,NULL),(22,'riska','Riska','KC02','STAF BID YANGGAN',1,'arsipsurat','Riska.jpeg','1234','2024-09-07','User',NULL,NULL),(23,'annugrah','ANNUGRAH MUJITO PRATAMA','KC33','KAKANCAB',1,'arsipadum',NULL,'default','2024-10-18','User',NULL,NULL),(24,'irwan','IRWAN','KC33','STAF BID YANGGAN',1,'arsipsurat',NULL,'default','2024-10-18','User',NULL,NULL),(25,'gres','GRES OKTAVINA DIMARA','KC33','STAF BID ADUM',1,'arsipadum',NULL,'default','2024-10-18','User',NULL,NULL),(26,'dodi','DODI RAHALIAN','KC18','KAKANCAB',1,'arsipadum',NULL,'default','2024-10-23','User',NULL,NULL),(27,'suhandoko','SUHANDOKO','KC18','STAF BID YANGGAN',1,'arsipsurat',NULL,'default','2024-10-23','User',NULL,NULL),(28,'jimmy','JIMMY RAMADHAN','KC18','STAF BID YANGGAN',1,'arsipsurat',NULL,'default','2024-10-23','User',NULL,'2025-12-07 18:48:14'),(29,'junaidy','JUNAIDY','KC18','STAF BID ADUM',1,'arsipadum',NULL,'default','2024-10-23','User',NULL,'2025-11-30 19:41:10'),(30,'danendra','Danendra','KC02','IT Developer',1,'IT Developer',NULL,'$2y$12$5hAI622rd1r42QsOV2wvlOJAaAWONpZUlptj6rSxhFHi/5EKlXula','2025-12-01','User','2025-11-30 20:01:48','2025-11-30 20:01:48'),(31,'greg','GREGGA','KC30','IT',1,'arsipadmin','karyawan/1765157935_image_2025-12-08_083855918.png','$2y$12$3vo3bsXsQ36BpYnXnxmMd.ZVqhXb940EDQbBrv0G09IlzsWDQrPY.','2025-12-08','User','2025-12-07 18:38:56','2025-12-15 19:38:44'),(32,'sal','SAL','KC30','IT',1,'arsipadmin','karyawan/1765161480_Screenshot 2025-10-07 152248.png','$2y$12$GZKhgr9ilstzLZM7TpQM6.eygQehapucY4tyic7SR8Sy6fkKZ6bjK','2025-12-08','User','2025-12-07 18:39:23','2025-12-07 19:38:00'),(35,'user','user','KC10','IT',1,'userarsip','karyawan/1765852158_maxwell the car.jpg','$2y$12$2.Ghl.ermGJcZ6j4Cs1fkOhOw5jHD/QJ0YPzLDVf38nbrk0kJpjT2','2025-12-16','User','2025-12-15 19:29:19','2025-12-15 19:29:19');
/*!40000 ALTER TABLE `karyawan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_11_21_025049_create_push_subscriptions_table',2),(5,'2025_11_24_025028_create_barang_hilangs_table',3),(6,'2025_12_10_025901_create_jenis_barang_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id_pinjam` int(11) NOT NULL,
  `id_peminjam` int(11) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `kategori` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `id_pinjam` (`id_pinjam`),
  KEY `id_peminjam` (`id_peminjam`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_pinjam`) REFERENCES `pinjam` (`id`),
  CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`id_peminjam`) REFERENCES `karyawan` (`id_krywn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (119,30,1,'Peminjaman Dikonfirmasi','2025-12-09 21:11:13','2025-12-09 21:26:14'),(91,30,1,'Permintaan Dikonfirmasi','2025-12-09 21:12:36','2025-12-09 21:26:17'),(122,30,1,'Peminjaman Dikonfirmasi','2025-12-10 00:47:30','2025-12-14 19:20:11'),(121,30,0,'Permintaan Dikonfirmasi','2025-12-10 00:47:54','2025-12-10 00:47:54'),(125,30,0,'Peminjaman Dikonfirmasi','2025-12-10 00:56:52','2025-12-10 00:56:52'),(124,30,0,'Peminjaman Dikonfirmasi','2025-12-10 00:57:09','2025-12-10 00:57:09'),(127,30,1,'Peminjaman Dikonfirmasi','2025-12-10 00:57:52','2025-12-10 19:57:07'),(126,30,1,'Peminjaman Dikonfirmasi','2025-12-10 00:58:08','2025-12-10 19:40:24'),(133,30,0,'Peminjaman Dikonfirmasi','2025-12-10 19:57:12','2025-12-10 19:57:12'),(97,30,1,'Permintaan Dikonfirmasi','2025-12-14 19:00:30','2025-12-14 20:33:42'),(115,31,1,'Peminjaman Dikonfirmasi','2025-12-14 20:07:04','2025-12-14 20:33:01'),(134,30,0,'Peminjaman Dikonfirmasi','2025-12-15 19:33:44','2025-12-15 19:33:44'),(132,30,0,'Peminjaman Dikonfirmasi','2025-12-15 19:33:46','2025-12-15 19:33:46'),(131,30,0,'Peminjaman Dikonfirmasi','2025-12-15 19:33:48','2025-12-15 19:33:48'),(141,35,0,'Peminjaman Dikonfirmasi','2025-12-17 01:23:46','2025-12-17 01:23:46'),(130,30,0,'Peminjaman Dikonfirmasi','2025-12-17 01:37:43','2025-12-17 01:37:43'),(129,30,0,'Peminjaman Dikonfirmasi','2025-12-17 01:37:45','2025-12-17 01:37:45'),(128,30,0,'Peminjaman Dikonfirmasi','2025-12-17 01:37:47','2025-12-17 01:37:47'),(146,30,0,'Permintaan Dikonfirmasi','2025-12-17 01:54:36','2025-12-17 01:54:36'),(144,35,0,'Permintaan Dikonfirmasi','2025-12-17 01:54:38','2025-12-17 01:54:38'),(145,35,0,'Permintaan Dikonfirmasi','2025-12-17 01:54:43','2025-12-17 01:54:43'),(147,35,0,'Permintaan Dikonfirmasi','2025-12-17 02:03:43','2025-12-17 02:03:43'),(148,35,0,'Peminjaman Dikonfirmasi','2025-12-17 19:20:02','2025-12-17 19:20:02'),(149,35,0,'Permintaan Dikonfirmasi','2025-12-17 19:30:29','2025-12-17 19:30:29'),(150,35,0,'Permintaan Dikonfirmasi','2025-12-17 19:31:42','2025-12-17 19:31:42'),(151,35,0,'Permintaan Dikonfirmasi','2025-12-17 19:37:43','2025-12-17 19:37:43'),(152,35,0,'Peminjaman Dikonfirmasi','2025-12-17 19:54:21','2025-12-17 19:54:21');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjam`
--

DROP TABLE IF EXISTS `peminjam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjam` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `nama_pegawai` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjam`
--

LOCK TABLES `peminjam` WRITE;
/*!40000 ALTER TABLE `peminjam` DISABLE KEYS */;
/*!40000 ALTER TABLE `peminjam` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pinjam`
--

DROP TABLE IF EXISTS `pinjam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pinjam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_peminjam` int(11) DEFAULT NULL COMMENT 'Tinggal minta data peminjam',
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan','Menunggu Konfirmasi') NOT NULL DEFAULT 'Dipinjam',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pinjam_ibfk_1` (`id_peminjam`),
  CONSTRAINT `pinjam_ibfk_1` FOREIGN KEY (`id_peminjam`) REFERENCES `karyawan` (`id_krywn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pinjam`
--

LOCK TABLES `pinjam` WRITE;
/*!40000 ALTER TABLE `pinjam` DISABLE KEYS */;
/*!40000 ALTER TABLE `pinjam` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `push_subscriptions`
--

DROP TABLE IF EXISTS `push_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `push_subscriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `subscribable_type` varchar(255) NOT NULL,
  `subscribable_id` bigint(20) unsigned NOT NULL,
  `endpoint` varchar(500) NOT NULL,
  `public_key` varchar(255) DEFAULT NULL,
  `auth_token` varchar(255) DEFAULT NULL,
  `content_encoding` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `push_subscriptions_endpoint_unique` (`endpoint`),
  KEY `push_subscriptions_subscribable_morph_idx` (`subscribable_type`,`subscribable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `push_subscriptions`
--

LOCK TABLES `push_subscriptions` WRITE;
/*!40000 ALTER TABLE `push_subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `push_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('boQtN3xgm0B4YAp1DfzP5TepWmDC4UxIJEMFufJz',NULL,'10.5.4.162','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 OPR/125.0.0.0','YTo4OntzOjY6Il90b2tlbiI7czo0MDoiRVNnc21JVDZDVGNrQm5YNTZIa1lMOFVWWkwwdTZLelVQd0czUjFEdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMC41LjQuMTYxOjgwMDAvYmFyYW5nL25vdGlmaWNhdGlvbnMvY2hlY2siO3M6NToicm91dGUiO3M6MjY6ImJhcmFuZy5ub3RpZmljYXRpb25zLmNoZWNrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJsb2dnZWRfaW4iO2I6MTtzOjQ6InJvbGUiO3M6NToiYWRtaW4iO3M6MTE6ImlkX2thcnlhd2FuIjtzOjU6ImFkbWluIjtzOjg6ImlkX2tyeXduIjtpOjE7czoxMzoibmFtYV9rYXJ5YXdhbiI7czoxMzoiQWRtaW5pc3RyYXRvciI7fQ==',1767084620),('K4Lyd3YIT0EWh74RZqvVNm1ucXoekyl3IGclGPHY',NULL,'10.5.4.111','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','YTo4OntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjY6Il90b2tlbiI7czo0MDoiY1ZaQ2d5cU55c2tQRlpvbmthVUUyMlZ2T1NPWTFodVFtQUg1RkJpeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMC41LjQuMTYxOjgwMDAvYmFyYW5nL25vdGlmaWNhdGlvbnMvY2hlY2siO3M6NToicm91dGUiO3M6MjY6ImJhcmFuZy5ub3RpZmljYXRpb25zLmNoZWNrIjt9czo5OiJsb2dnZWRfaW4iO2I6MTtzOjQ6InJvbGUiO3M6NToiYWRtaW4iO3M6MTE6ImlkX2thcnlhd2FuIjtzOjU6ImFkbWluIjtzOjg6ImlkX2tyeXduIjtpOjE7czoxMzoibmFtYV9rYXJ5YXdhbiI7czoxMzoiQWRtaW5pc3RyYXRvciI7fQ==',1767075057),('nt8e864vXEBXxI0LdhUwkL9vD4rjoPplpCVzx2V3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0','YTo4OntzOjY6Il90b2tlbiI7czo0MDoiTWsyZkpjWUR5TmxFb2NTZ1hNVTZhR1ZqcjR5S0RZeWMwaHUzcXNRMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9iYXJhbmcvbm90aWZpY2F0aW9ucy9jaGVjayI7czo1OiJyb3V0ZSI7czoyNjoiYmFyYW5nLm5vdGlmaWNhdGlvbnMuY2hlY2siO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6ImxvZ2dlZF9pbiI7YjoxO3M6NDoicm9sZSI7czo1OiJhZG1pbiI7czoxMToiaWRfa2FyeWF3YW4iO3M6NToiYWRtaW4iO3M6ODoiaWRfa3J5d24iO2k6MTtzOjEzOiJuYW1hX2thcnlhd2FuIjtzOjEzOiJBZG1pbmlzdHJhdG9yIjt9',1767076005),('z3Oddc4cTF4cp1xfw5jc6mXw4sUBNbKeZAVb8Js3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0','YTo4OntzOjY6Il90b2tlbiI7czo0MDoiREVFVlRTM3VxZ2NWWTlMb2t1UzNXVmdiN0JPUWE0RDdEblhwNmh2WiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9iYXJhbmcvbm90aWZpY2F0aW9ucy9jaGVjayI7czo1OiJyb3V0ZSI7czoyNjoiYmFyYW5nLm5vdGlmaWNhdGlvbnMuY2hlY2siO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6ImxvZ2dlZF9pbiI7YjoxO3M6NDoicm9sZSI7czo1OiJhZG1pbiI7czoxMToiaWRfa2FyeWF3YW4iO3M6NToiYWRtaW4iO3M6ODoiaWRfa3J5d24iO2k6MTtzOjEzOiJuYW1hX2thcnlhd2FuIjtzOjEzOiJBZG1pbmlzdHJhdG9yIjt9',1767153093);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'invasabri'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-30 18:54:26
