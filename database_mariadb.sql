-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: cinemax_plus
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `cinemax_plus`
--

/*!40000 DROP DATABASE IF EXISTS `cinemax_plus`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `cinemax_plus` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `cinemax_plus`;

--
-- Table structure for table `cliente`
--

DROP TABLE IF EXISTS `cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cliente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  `verificado` tinyint(1) NOT NULL DEFAULT 1,
  `token_verificacion` varchar(255) DEFAULT NULL,
  `password_salt` varchar(64) DEFAULT NULL,
  `rol` enum('cliente','administrador') NOT NULL DEFAULT 'cliente',
  PRIMARY KEY (`id`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente`
--

/*!40000 ALTER TABLE `cliente` DISABLE KEYS */;
INSERT INTO `cliente` (`id`, `correo`, `contrasena`, `nombre`, `fecha_registro`, `verificado`, `token_verificacion`, `password_salt`, `rol`) VALUES (1,'carlos@gmail.com','3f22c4c50e36fb7a5798a4addffd863e0dbab82c15147c90bdd41ab4a356d00c','Carlos Contreras','2025-12-15 04:04:59',1,NULL,'75229a5b7e587a54a35839d98f9dbc7f','cliente'),(2,'diego@cinemax.test','7c8bf2db5ff46555b9c39f23d7f3531d31a002346c181619b9c6cb33ebf847f3','Diego','2025-12-15 19:00:17',1,NULL,'d91e814ce932554f3da1c9a0aeca41a7','cliente'),(3,'admin@test.com','5b175e03412ba4ab3029fc80b5d4c1c18042233b58e616d921a26e4566b12522','Administrador','2025-12-15 19:29:23',1,NULL,'d5063b3718143535fbc9c8e68a1512fd','administrador'),(4,'juan@cinemax.test','fbd8f482feaeadab11ca333d5dda15854cb07a0f0c3d694ec6c0b62f8cd04a6e','Juan Pitti','2026-06-22 15:16:32',1,NULL,'be9087f8061d69b3485ead1098d92891','cliente');
/*!40000 ALTER TABLE `cliente` ENABLE KEYS */;

--
-- Table structure for table `contenido`
--

DROP TABLE IF EXISTS `contenido`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contenido` (
  `id_contenido` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `duracion_min` int(11) NOT NULL DEFAULT 120,
  `anio` smallint(5) unsigned NOT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `version` int(10) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_contenido`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contenido`
--

/*!40000 ALTER TABLE `contenido` DISABLE KEYS */;
INSERT INTO `contenido` (`id_contenido`, `titulo`, `genero`, `imagen_url`, `video_url`, `duracion_min`, `anio`, `estado`, `version`) VALUES (1,'Mad Max: Fury Road','Acción','https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2015,'activo',1),(2,'John Wick 4','Acción','https://img.youtube.com/vi/qEVUtrk8_B4/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,2023,'activo',1),(3,'The Dark Knight','Acción','https://img.youtube.com/vi/EXeTwQWrcwY/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2008,'activo',1),(4,'Top Gun: Maverick','Acción','https://img.youtube.com/vi/qSqVVswa420/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,2022,'activo',1),(5,'Avengers: Endgame','Acción','https://img.youtube.com/vi/TcMBFSGVi1c/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2019,'activo',1),(7,'Barbie','Comedia','https://img.youtube.com/vi/zh4KhVSMwtQ/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,2023,'activo',1),(8,'The Hangover','Comedia','https://img.youtube.com/vi/tlize92ffnY/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2009,'activo',1),(9,'Superbad','Comedia','https://img.youtube.com/vi/4eaZ_48ZYog/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2007,'activo',1),(10,'The Office','Comedia','https://img.youtube.com/vi/-ZSV0jcYJw8/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,2005,'activo',1),(11,'Mean Girls','Comedia','https://img.youtube.com/vi/oDU84nmSDZY/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2004,'activo',1),(13,'It (Eso)','Terror','https://img.youtube.com/vi/fP4BBZ76DGg/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2017,'activo',1),(14,'The Exorcist','Terror','https://img.youtube.com/vi/BU2eYAO31Cc/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,1973,'activo',1),(15,'Hereditary','Terror','https://img.youtube.com/vi/V6wWKNij_1M/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2018,'activo',1),(16,'A Quiet Place','Terror','https://img.youtube.com/vi/WR7cc5t7tv8/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,2018,'activo',1),(17,'Halloween','Terror','https://img.youtube.com/vi/ek1ePFp-nBI/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,2018,'activo',1),(19,'Oppenheimer','Drama','https://img.youtube.com/vi/uYPbbksJxIg/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2023,'activo',1),(20,'The Godfather','Drama','https://img.youtube.com/vi/UaVTIH8mujA/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,1972,'activo',1),(21,'Breaking Bad','Drama','https://img.youtube.com/vi/mXd1zTwcQ18/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2008,'activo',1),(22,'Forrest Gump','Drama','https://img.youtube.com/vi/bLvqoHBptjg/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,1994,'activo',1),(23,'Titanic','Drama','https://img.youtube.com/vi/kVrqfYjkTdQ/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,1997,'activo',1),(25,'Inception','Ciencia Ficción','https://img.youtube.com/vi/YoHD9XEInc0/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2010,'activo',1),(26,'Interstellar','Ciencia Ficción','https://img.youtube.com/vi/LYS2O1nl9iM/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,2014,'activo',1),(27,'The Matrix','Ciencia Ficción','https://img.youtube.com/vi/vKQi3bBA1y8/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,1999,'activo',1),(28,'Blade Runner 2049','Ciencia Ficción','https://img.youtube.com/vi/gCcx85zbxz4/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2017,'activo',1),(29,'Dune','Ciencia Ficción','https://img.youtube.com/vi/n9xhJrPXop4/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2021,'activo',1),(51,'Toy Story','Animación','https://img.youtube.com/vi/c51ND9Hdbw0/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,1995,'activo',1),(52,'Spirited Away','Animación','https://img.youtube.com/vi/ByXuk9QqQkk/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,2001,'activo',1),(53,'Coco','Animación','https://img.youtube.com/vi/R7wo-0Q0u4g/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2017,'activo',1),(54,'Inside Out','Animación','https://img.youtube.com/vi/yRUAzGQ3nSY/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,2015,'activo',1),(55,'Spider-Verse','Animación','https://img.youtube.com/vi/g4Hbz2jLxvQ/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2018,'activo',1),(56,'Indiana Jones','Aventura','https://img.youtube.com/vi/0xQSIdSRlAk/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,1981,'activo',1),(57,'Jurassic Park','Aventura','https://img.youtube.com/vi/QWBKEmWWL38/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,1993,'activo',1),(58,'The Lord of the Rings','Aventura','https://img.youtube.com/vi/V75dMMIW2B4/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2001,'activo',1),(59,'Pirates of the Caribbean','Aventura','https://img.youtube.com/vi/naQr0uTrH_s/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2003,'activo',1),(60,'Back to the Future','Aventura','https://img.youtube.com/vi/qvsgGtivCgs/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,1985,'activo',1);
/*!40000 ALTER TABLE `contenido` ENABLE KEYS */;

--
-- Table structure for table `favs`
--

DROP TABLE IF EXISTS `favs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favs` (
  `id_fav` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(150) NOT NULL,
  `id_contenido` int(11) NOT NULL,
  `fecha_agregado` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_fav`),
  UNIQUE KEY `uq_usuario_contenido` (`usuario`,`id_contenido`),
  KEY `usuario` (`usuario`),
  KEY `id_contenido` (`id_contenido`),
  CONSTRAINT `fk_favs_contenido` FOREIGN KEY (`id_contenido`) REFERENCES `contenido` (`id_contenido`) ON DELETE CASCADE,
  CONSTRAINT `fk_favs_usuario` FOREIGN KEY (`usuario`) REFERENCES `usuarios` (`perfil_key`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favs`
--

/*!40000 ALTER TABLE `favs` DISABLE KEYS */;
INSERT INTO `favs` (`id_fav`, `usuario`, `id_contenido`, `fecha_agregado`) VALUES (4,'1_carlos',3,'2026-12-05 23:00:00'),(5,'1_carlos',1,'2026-12-05 23:00:00'),(7,'1_carlos',22,'2026-12-05 23:00:00'),(8,'1_carlos',4,'2026-12-05 23:00:00'),(9,'1_carlos',16,'2026-12-05 23:00:00'),(10,'4_juan',57,'2026-12-05 23:00:00'),(12,'4_juan',22,'2026-12-05 23:00:00'),(14,'4_juan',2,'2026-12-05 23:00:00'),(15,'4_juan',3,'2026-12-05 23:00:00');
/*!40000 ALTER TABLE `favs` ENABLE KEYS */;

--
-- Table structure for table `membresias`
--

DROP TABLE IF EXISTS `membresias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `membresias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `tipo` enum('regular','premium') NOT NULL,
  `fecha_inicio` datetime DEFAULT current_timestamp(),
  `fecha_vencimiento` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `fk_membresias_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membresias`
--

/*!40000 ALTER TABLE `membresias` DISABLE KEYS */;
INSERT INTO `membresias` (`id`, `cliente_id`, `tipo`, `fecha_inicio`, `fecha_vencimiento`) VALUES (1,1,'regular','2026-12-01 00:00:00',NULL),(2,2,'premium','2026-12-01 00:00:00','2027-12-01 00:00:00'),(3,3,'regular','2026-12-01 00:00:00',NULL),(4,4,'premium','2026-12-01 00:00:00','2027-12-01 00:00:00');
/*!40000 ALTER TABLE `membresias` ENABLE KEYS */;

--
-- Table structure for table `progreso`
--

DROP TABLE IF EXISTS `progreso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `progreso` (
  `id_progreso` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(150) NOT NULL,
  `id_contenido` int(11) NOT NULL,
  `minuto_actual` int(11) NOT NULL DEFAULT 0,
  `duracion_total` int(11) NOT NULL DEFAULT 0,
  `fecha_visto` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_progreso`),
  UNIQUE KEY `uq_usuario_contenido` (`usuario`,`id_contenido`),
  KEY `usuario` (`usuario`),
  KEY `id_contenido` (`id_contenido`),
  CONSTRAINT `fk_progreso_contenido` FOREIGN KEY (`id_contenido`) REFERENCES `contenido` (`id_contenido`) ON DELETE CASCADE,
  CONSTRAINT `fk_progreso_usuario` FOREIGN KEY (`usuario`) REFERENCES `usuarios` (`perfil_key`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progreso`
--

/*!40000 ALTER TABLE `progreso` DISABLE KEYS */;
INSERT INTO `progreso` (`id_progreso`, `usuario`, `id_contenido`, `minuto_actual`, `duracion_total`, `fecha_visto`) VALUES (1,'1_carlos',1,90,120,'2026-12-05 23:00:00'),(2,'1_carlos',3,152,152,'2026-12-05 23:00:00'),(3,'1_carlos',22,40,142,'2026-12-05 23:00:00'),(4,'1_carlos',4,0,131,'2026-12-05 23:00:00'),(5,'1_jamir',13,60,135,'2026-12-05 23:00:00'),(6,'1_jamir',16,45,90,'2026-12-05 23:00:00'),(7,'4_juan',57,104,127,'2026-12-05 23:00:00'),(8,'4_juan',7,62,114,'2026-12-05 23:00:00'),(9,'3_admin',19,100,180,'2026-12-05 23:00:00'),(11,'4_juan',56,51,120,'2026-12-05 23:00:00'),(12,'4_juan',2,36,120,'2026-12-05 23:00:00'),(13,'4_juan',55,120,120,'2026-12-05 23:00:00'),(14,'4_juan',52,63,120,'2026-12-05 23:00:00'),(15,'4_juan',29,57,120,'2026-12-05 23:00:00'),(16,'4_juan',54,57,120,'2026-12-05 23:00:00'),(17,'4_juan',4,9,120,'2026-12-05 23:00:00'),(18,'4_juan',53,83,120,'2026-12-05 23:00:00'),(19,'4_juan',8,48,120,'2026-12-05 23:00:00');
/*!40000 ALTER TABLE `progreso` ENABLE KEYS */;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `perfil_key` varchar(150) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `cat_fav` varchar(50) DEFAULT 'Acción',
  `avatar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`perfil_key`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `fk_usuarios_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` (`perfil_key`, `cliente_id`, `nombre`, `cat_fav`, `avatar`) VALUES ('1_carlos',1,'Carlos','Drama',NULL),('1_jamir',1,'jamir','Terror',NULL),('3_admin',3,'admin','Drama',NULL),('4_juan',4,'Juan','Comedia',NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;

--
-- Table structure for table `ver_despues`
--

DROP TABLE IF EXISTS `ver_despues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ver_despues` (
  `id_ver_despues` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(150) NOT NULL,
  `id_contenido` int(11) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ver_despues`),
  UNIQUE KEY `uq_usuario_contenido` (`usuario`,`id_contenido`),
  KEY `fk_verdespues_contenido` (`id_contenido`),
  CONSTRAINT `fk_verdespues_contenido` FOREIGN KEY (`id_contenido`) REFERENCES `contenido` (`id_contenido`) ON DELETE CASCADE,
  CONSTRAINT `fk_verdespues_usuario` FOREIGN KEY (`usuario`) REFERENCES `usuarios` (`perfil_key`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ver_despues`
--

/*!40000 ALTER TABLE `ver_despues` DISABLE KEYS */;
INSERT INTO `ver_despues` (`id_ver_despues`, `usuario`, `id_contenido`, `fecha_agregado`) VALUES (6,'4_juan',1,'2026-12-05 23:00:00'),(8,'4_juan',3,'2026-12-05 23:00:00');
/*!40000 ALTER TABLE `ver_despues` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 11:43:08
