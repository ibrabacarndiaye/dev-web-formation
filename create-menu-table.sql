-- =============================================
-- TABLE MENU - EasyFood
-- =============================================
CREATE TABLE IF NOT EXISTS `menu` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_active` (`active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- IMPORT DES DONNÉES MENU
-- =============================================
INSERT INTO `menu` (`name`, `category`, `price`, `description`, `image`, `active`) VALUES
('Pizza', 'Pizzas', 12.90, 'Brève description', 'assets/img/pizza.jpg', 1),
('Burger Classique Gourmet', 'Burgers', 14.90, 'Steak de bœuf frais 150g, cheddar affiné, laitue croquante, tomates, sauce maison.', 'assets/img/burger2.jpg', 1),
('Burger BBQ Crispy', 'Burgers', 16.50, 'Steak grillé, oignons caramélisés, cheddar fumé, bacon croustillant, sauce BBQ maison.', 'assets/img/BurgerBBQCrispy.jpg', 1),
('Bacon Double Smash', 'Burgers', 15.50, 'Deux steaks smash, double cheddar, cornichons, oignons, sauce secrète.', 'assets/img/BaconDoubleSmash.jpg', 1),
('Burger Bleu d Auvergne', 'Burgers', 17.90, 'Steak bœuf 150g, fromage bleu d Auvergne, roquette, noix, miel.', 'assets/img/BurgerBleuAuvergne.jpg', 1),
('Pizza 4 Fromages Fondante', 'Pizzas', 15.50, 'Mozzarella, gorgonzola, parmesan, emmental, base crème légère.', 'assets/img/Pizza4FromagesFondante.jpg', 1),
('Pizza Peperroni Royale', 'Pizzas', 14.90, 'Sauce tomate maison, mozzarella, généreux pepperoni croustillant.', 'assets/img/menu/1773767119_PizzaPepperoniRoyale.jpg', 1),
('Pizza Végétarienne Colorée', 'Pizzas', 13.90, 'Poivrons, olives noires, champignons, tomates, mozzarella, origan.', 'assets/img/menu/1773767196_PizzaVégétarienneColorée.jpg', 1),
('Salade Méditerranéenne', 'Salades', 10.50, 'Tomates, concombre, olives noires, feta, oignons rouges, huile d olive.', 'assets/img/menu/1773847797_SaladeMediterraneenne.jpg', 1),
('Salade Quinoa & Avocat', 'Salades', 12.90, 'Quinoa bio, avocat frais, pois chiches, tomates cerises, citron.', 'assets/img/menu/1773847848_SaladeQuinoaAvocat.jpg', 1),
('Salade Saumon Fumé', 'Salades', 13.90, 'Saumon fumé, roquette, câpres, crème citronnée, concombre.', 'assets/img/menu/1773847947_SaladeSaumonFumé.jpg', 1),
('Salade César', 'Salades', 10.90, 'Laitue croquante, poulet grillé, parmesan, croûtons, sauce César maison.', 'assets/img/menu/1773848068_salade.jpg', 1),
('Tiramussi classique', 'Desserts', 6.90, 'Mascarpone crémeux, biscuit imbibé au café, cacao pur.', 'assets/img/menu/1773848288_TiramisuClassique.jpg', 1),
('Fondant au Chocolat Cœur Coulant', 'Desserts', 6.50, 'Chocolat noir 70%, cœur coulant irrésistible.', 'assets/img/menu/1773848327_dessert.jpg', 1),
('Crème Brûlée Vanille Bourbon', 'Desserts', 7.50, 'Parfumée aux gousses de vanille, caramel croquant maison.', 'assets/img/menu/1773848356_CremeBrulee.jpg', 1),
('TEST', 'Entrées', 12.90, 'NONE', 'assets/img/menu/1773848356_CremeBrulee.jpg', 1),
('TEST', 'Entrées', 12.90, 'NONE', NULL, 1);

-- =============================================
-- RÉIMPORTER LES DONNÉES RESERVATIONS (si vide)
-- =============================================
INSERT INTO `reservations` (`name`, `contact`, `date`, `time`, `guests`, `notes`, `status`, `created_at`) VALUES
('Test', 'test123@gmail.com', '2026-03-25', '12:30:00', 1, '', 'confirmed', '2026-03-10 15:28:03'),
('Amy Cisse', 'amy@gmail.com', '2026-04-01', '08:48:00', 2, 'none', 'cancelled', '2026-03-24 13:47:35'),
('TEST FINAL', 'TEST@gmail.com', '2026-03-26', '14:12:00', 25, '', 'confirmed', '2026-03-24 19:12:50'),
('Ibra Bacar Ndiaye', 'ibrandiaye369@gmail.com', '2026-03-28', '19:00:00', 2, 'Vegan', 'confirmed', '2026-03-25 03:02:25'),
('Arona Barry', 'barry@gmail.com', '2026-03-25', '14:30:00', 1, 'none', 'confirmed', '2026-03-26 02:34:12'),
('Amy Cisse', '3679774009', '2026-04-25', '20:30:00', 2, 'Date day', 'cancelled', '2026-04-20 20:28:31'),
('User2', 'user2@gmail.com', '2026-05-01', '19:30:00', 1, 'TEST NOTES', 'confirmed', '2026-04-28 15:24:28'),
('Jean Dupon', 'jean@test.com', '2026-05-05', '19:30:00', 4, 'Anniversaire', 'pending', '2026-05-04 19:45:22'),
('Test user2', 'user2@gmail.com', '2026-05-06', '15:30:00', 2, 'test', 'confirmed', '2026-05-04 20:20:49'),
('User2', 'user2@gmail.com', '2026-05-16', '15:30:00', 1, 'Test infos', 'confirmed', '2026-05-04 20:27:44'),
('User2', 'user2@gmail.com', '2026-05-15', '12:54:00', 1, 'test', 'confirmed', '2026-05-11 18:54:22');
