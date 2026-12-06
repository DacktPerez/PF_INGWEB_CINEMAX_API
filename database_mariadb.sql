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


CREATE DATABASE /*!32312 IF NOT EXISTS*/ `cinemax_plus` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `cinemax_plus`;

--
-- Table structure for table `cliente`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cliente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  rol ENUM('cliente','administrador') NOT NULL DEFAULT 'cliente',
  `verificado` tinyint(1) NOT NULL DEFAULT 1,
  `token_verificacion` varchar(255) DEFAULT NULL,
  `password_salt` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente`
--

LOCK TABLES `cliente` WRITE;
/*!40000 ALTER TABLE `cliente` DISABLE KEYS */;
/*!40000 ALTER TABLE `cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contenido`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contenido` (
  `id_contenido` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `duracion_min` int(11) NOT NULL DEFAULT 120,
  anio SMALLINT UNSIGNED NOT NULL,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  version INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_contenido`)
) ENGINE=MyISAM AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contenido`
--

LOCK TABLES `contenido` WRITE;
/*!40000 ALTER TABLE `contenido` DISABLE KEYS */;
INSERT INTO contenido (id_contenido,titulo,genero,imagen_url,video_url,duracion_min,anio) VALUES (1,'Mad Max: Fury Road','Acción','https://img.youtube.com/vi/hEJnMQG9ev8/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2015),(2,'John Wick 4','Acción','https://img.youtube.com/vi/qEVUtrk8_B4/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,2023),(3,'The Dark Knight','Acción','https://img.youtube.com/vi/EXeTwQWrcwY/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2008),(4,'Top Gun: Maverick','Acción','https://img.youtube.com/vi/qSqVVswa420/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,2022),(5,'Avengers: Endgame','Acción','https://img.youtube.com/vi/TcMBFSGVi1c/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2019),(7,'Barbie','Comedia','https://img.youtube.com/vi/zh4KhVSMwtQ/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,2023),(8,'The Hangover','Comedia','https://img.youtube.com/vi/tlize92ffnY/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2009),(9,'Superbad','Comedia','https://img.youtube.com/vi/4eaZ_48ZYog/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2007),(10,'The Office','Comedia','https://img.youtube.com/vi/-ZSV0jcYJw8/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,2005),(11,'Mean Girls','Comedia','https://img.youtube.com/vi/oDU84nmSDZY/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2004),(13,'It (Eso)','Terror','https://img.youtube.com/vi/fP4BBZ76DGg/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2017),(14,'The Exorcist','Terror','https://img.youtube.com/vi/BU2eYAO31Cc/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,1973),(15,'Hereditary','Terror','https://img.youtube.com/vi/V6wWKNij_1M/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2018),(16,'A Quiet Place','Terror','https://img.youtube.com/vi/WR7cc5t7tv8/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,2018),(17,'Halloween','Terror','https://img.youtube.com/vi/ek1ePFp-nBI/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,2018),(19,'Oppenheimer','Drama','https://img.youtube.com/vi/uYPbbksJxIg/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2023),(20,'The Godfather','Drama','https://img.youtube.com/vi/UaVTIH8mujA/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,1972),(21,'Breaking Bad','Drama','https://img.youtube.com/vi/mXd1zTwcQ18/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,2008),(22,'Forrest Gump','Drama','https://img.youtube.com/vi/bLvqoHBptjg/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,1994),(23,'Titanic','Drama','https://img.youtube.com/vi/kVrqfYjkTdQ/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,1997),(25,'Inception','Ciencia Ficción','https://img.youtube.com/vi/YoHD9XEInc0/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2010),(26,'Interstellar','Ciencia Ficción','https://img.youtube.com/vi/LYS2O1nl9iM/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,2014),(27,'The Matrix','Ciencia Ficción','https://img.youtube.com/vi/vKQi3bBA1y8/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,1999),(28,'Blade Runner 2049','Ciencia Ficción','https://img.youtube.com/vi/gCcx85zbxz4/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2017),(29,'Dune','Ciencia Ficción','https://img.youtube.com/vi/n9xhJrPXop4/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2021),(51,'Toy Story','Animación','https://img.youtube.com/vi/c51ND9Hdbw0/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/friday.mp4',120,1995),(52,'Spirited Away','Animación','https://img.youtube.com/vi/ByXuk9QqQkk/hqdefault.jpg','https://www.w3schools.com/html/mov_bbb.mp4',120,2001),(53,'Coco','Animación','https://img.youtube.com/vi/R7wo-0Q0u4g/hqdefault.jpg','https://vjs.zencdn.net/v/oceans.mp4',120,2017),(54,'Inside Out','Animación','https://img.youtube.com/vi/yRUAzGQ3nSY/hqdefault.jpg','https://media.w3.org/2010/05/sintel/trailer.mp4',120,2015),(55,'Spider-Verse','Animación','https://img.youtube.com/vi/g4Hbz2jLxvQ/hqdefault.jpg','https://download.samplelib.com/mp4/sample-5s.mp4',120,2018),(56,'Indiana Jones','Aventura','https://img.youtube.com/vi/0xQSIdSRlAk/hqdefault.jpg','https://download.samplelib.com/mp4/sample-10s.mp4',120,1981),(57,'Jurassic Park','Aventura','https://img.youtube.com/vi/QWBKEmWWL38/hqdefault.jpg','https://download.samplelib.com/mp4/sample-15s.mp4',120,1993),(58,'The Lord of the Rings','Aventura','https://img.youtube.com/vi/V75dMMIW2B4/hqdefault.jpg','https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',120,2001),(59,'Pirates of the Caribbean','Aventura','https://img.youtube.com/vi/naQr0uTrH_s/hqdefault.jpg','https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',120,2003),(60,'Back to the Future','Aventura','https://img.youtube.com/vi/qvsgGtivCgs/hqdefault.jpg','https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',120,1985);
/*!40000 ALTER TABLE `contenido` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favs`
--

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
  KEY `id_contenido` (`id_contenido`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favs`
--

LOCK TABLES `favs` WRITE;
/*!40000 ALTER TABLE `favs` DISABLE KEYS */;
/*!40000 ALTER TABLE `favs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `membresias`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `membresias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `tipo` enum('regular','premium') NOT NULL,
  `fecha_inicio` datetime DEFAULT current_timestamp(),
  `fecha_vencimiento` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membresias`
--

LOCK TABLES `membresias` WRITE;
/*!40000 ALTER TABLE `membresias` DISABLE KEYS */;
/*!40000 ALTER TABLE `membresias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progreso`
--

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
  KEY `id_contenido` (`id_contenido`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progreso`
--

LOCK TABLES `progreso` WRITE;
/*!40000 ALTER TABLE `progreso` DISABLE KEYS */;
/*!40000 ALTER TABLE `progreso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `perfil_key` varchar(150) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `cat_fav` varchar(50) DEFAULT 'Acción',
  `avatar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`perfil_key`),
  KEY `cliente_id` (`cliente_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ver_despues`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ver_despues` (
  `id_ver_despues` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(150) NOT NULL,
  `id_contenido` int(11) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ver_despues`),
  UNIQUE KEY `uq_usuario_contenido` (`usuario`,`id_contenido`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ver_despues`
--

LOCK TABLES `ver_despues` WRITE;
/*!40000 ALTER TABLE `ver_despues` DISABLE KEYS */;
/*!40000 ALTER TABLE `ver_despues` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-07  1:58:06
