-- EasyFood - Base de donnees complete (structure + donnees de demonstration)
-- Tables incluses : users, reservations, menu (les 3 tables utilisees par l'application)
-- Installation :
--   CREATE DATABASE easyfood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   puis importer ce fichier dans la base `easyfood` (phpMyAdmin ou mysql).
-- Comptes de demonstration : voir README.md (section "Comptes de demonstration").
-- Genere depuis MariaDB 10.4 (XAMPP, port 3307) le 2026-12-13.
--
-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: easyfood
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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES (3,'Ibra Bacar Ndiaye','admin@easyfood.com','$2y$10$RDmYL80aOCtXZ30EyaZEh.udeZZKFyb1Vwxn1RXQJridVY2lLpNhK','admin','2026-04-14 10:12:14'),(4,'User1','user1@gmail.com','$2y$10$voclIbB87ZUGfeXKn9VyluFCmZE8SlPpo49gp22Amvb2p1Yc2uyYa','user','2026-04-14 10:17:11'),(5,'TEST FINAL','test@gmail.com','$2y$10$sKM8E.lShhl2WzFEtAELdu0SBEUbEy/eaJ.z3plM5fp/7X.cv9uxu','user','2026-04-20 14:27:17'),(6,'User2','user2@gmail.com','$2y$10$5GICdrfg3CeAxPWwLCbfi.vd.IsTfFUlsDL3cJi.6J.BqIIm8B7WO','user','2026-04-24 17:04:56'),(8,'Jean Dupon','jean@test.com','$2y$10$/z4iefp1NQeUn.ave3a8wOmBuGYBEqtfklPyfL7WjPKK7ujEtague','user','2026-05-04 13:43:17');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `contact` varchar(150) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `guests` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` (`id`, `user_id`, `name`, `contact`, `date`, `time`, `guests`, `notes`, `status`, `created_at`) VALUES (1,1,'Test','test123@gmail.com','2026-03-25','12:30:00',1,'','confirmed','2026-03-10 15:28:03'),(2,1,'Amy Cisse','amy@gmail.com','2026-04-01','08:48:00',2,'none','cancelled','2026-03-24 13:47:35'),(3,5,'TEST FINAL','TEST@gmail.com','2026-03-26','14:12:00',25,'','confirmed','2026-03-24 19:12:50'),(4,1,'Ibra Bacar Ndiaye','ibrandiaye369@gmail.com','2026-03-28','19:00:00',2,'Vegan','confirmed','2026-03-25 03:02:25'),(5,1,'Arona Barry','barry@gmail.com','2026-03-25','14:30:00',1,'none','confirmed','2026-03-26 02:34:12'),(6,1,'Amy Cisse','3679774009','2026-04-25','20:30:00',2,'Date day','cancelled','2026-04-20 20:28:31'),(7,6,'User2','user2@gmail.com','2026-05-01','19:30:00',1,'TEST NOTES','confirmed','2026-04-28 15:24:28'),(8,8,'Jean Dupon','jean@test.com','2026-05-05','19:30:00',4,'Anniversaire','pending','2026-05-04 19:45:22'),(9,6,'Test user2','user2@gmail.com','2026-05-06','15:30:00',2,'test','confirmed','2026-05-04 20:20:49'),(10,6,'User2','user2@gmail.com','2026-05-12','15:30:00',1,'Test infos','confirmed','2026-05-04 20:27:44'),(11,6,'User2','user2@gmail.com','2026-05-15','12:54:00',1,'test','confirmed','2026-05-11 18:54:22'),(12,6,'User2','user2@gmail.com','2026-05-25','15:55:00',1,'test bd','pending','2026-05-11 13:32:28'),(13,4,'User1','user1@gmail.com','2026-05-20','19:00:00',2,'Test de réservation','pending','2026-05-11 13:45:52'),(14,6,'User2','user2@gmail.com','2026-05-20','16:45:00',2,'Anniversaire','pending','2026-05-11 13:57:47');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` (`id`, `name`, `category`, `price`, `description`, `image`, `active`, `created_at`, `updated_at`) VALUES (1,'Pizza','Pizzas',12.90,'Brève description','assets/img/pizza.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(2,'Burger Classique Gourmet','Burgers',14.90,'Steak de bœuf frais 150g, cheddar affiné.','assets/img/burger2.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(3,'Burger BBQ Crispy','Burgers',16.50,'Steak grillé, oignons caramélisés, bacon croustillant.','assets/img/BurgerBBQCrispy.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(4,'Bacon Double Smash','Burgers',15.50,'Deux steaks smash, double cheddar.','assets/img/BaconDoubleSmash.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(5,'Burger Bleu d Auvergne','Burgers',17.90,'Steak bœuf 150g, fromage bleu d Auvergne.','assets/img/BurgerBleuAuvergne.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(6,'Pizza 4 Fromages Fondante','Pizzas',15.50,'Mozzarella, gorgonzola, parmesan, emmental.','assets/img/Pizza4FromagesFondante.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(7,'Pizza Peperroni Royale','Pizzas',14.90,'Sauce tomate maison, mozzarella, pepperoni.','assets/img/menu/1778521240_PizzaPepperoniRoyale.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:40:40'),(8,'Pizza Végétarienne Colorée','Pizzas',13.90,'Poivrons, olives noires, champignons, tomates.','assets/img/menu/1778520944_PizzaVégétarienneColorée.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:35:44'),(9,'Salade Méditerranéenne','Salades',10.50,'Tomates, concombre, olives noires, feta.','assets/img/SaladeMediterraneenne.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(10,'Salade Quinoa & Avocat','Salades',12.90,'Quinoa bio, avocat frais, pois chiches.','assets/img/SaladeQuinoaAvocat.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(11,'Salade Saumon Fumé','Salades',13.90,'Saumon fumé, roquette, crème citronnée.','assets/img/menu/1778520917_SaladeSaumonFumé.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:35:17'),(12,'Salade César','Salades',10.90,'Laitue croquante, poulet grillé, parmesan.','assets/img/salade.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(13,'Tiramisu Classique','Desserts',6.90,'Mascarpone crémeux, biscuit imbibé au café.','assets/img/TiramisuClassique.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(14,'Fondant au Chocolat','Desserts',6.50,'Chocolat noir 70%, cœur coulant.','assets/img/dessert.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(15,'Crème Brûlée Vanille','Desserts',7.50,'Parfumée aux gousses de vanille.','assets/img/CremeBrulee.jpg',1,'2026-05-11 13:24:16','2026-05-11 13:24:16'),(16,'Test BD','Entrées',15.50,'test bd','assets/img/menu/1778520864_TiramisuClassique.jpg',1,'2026-05-11 13:34:24','2026-05-11 13:34:24'),(17,'Retest bd','Entrées',12.90,'retest','assets/img/menu/1778523529_FondantAuChocolat.jpg',1,'2026-05-11 14:18:49','2026-05-11 14:18:49');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 19:57:33
