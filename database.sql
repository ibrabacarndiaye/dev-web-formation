-- Export base EasyFood
-- Date: 2026-05-05 03:24:22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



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

INSERT INTO users VALUES ('3', 'Ibra Bacar Ndiaye', 'admin@easyfood.com', '$2y$10$RDmYL80aOCtXZ30EyaZEh.udeZZKFyb1Vwxn1RXQJridVY2lLpNhK', 'admin', '2026-04-14 10:12:14');
INSERT INTO users VALUES ('4', 'User1', 'user1@gmail.com', '$2y$10$voclIbB87ZUGfeXKn9VyluFCmZE8SlPpo49gp22Amvb2p1Yc2uyYa', 'user', '2026-04-14 10:17:11');
INSERT INTO users VALUES ('5', 'TEST FINAL', 'test@gmail.com', '$2y$10$sKM8E.lShhl2WzFEtAELdu0SBEUbEy/eaJ.z3plM5fp/7X.cv9uxu', 'user', '2026-04-20 14:27:17');
INSERT INTO users VALUES ('6', 'User2', 'user2@gmail.com', '$2y$10$5GICdrfg3CeAxPWwLCbfi.vd.IsTfFUlsDL3cJi.6J.BqIIm8B7WO', 'user', '2026-04-24 17:04:56');
INSERT INTO users VALUES ('8', 'Jean Dupon', 'jean@test.com', '$2y$10$/z4iefp1NQeUn.ave3a8wOmBuGYBEqtfklPyfL7WjPKK7ujEtague', 'user', '2026-05-04 13:43:17');

COMMIT;