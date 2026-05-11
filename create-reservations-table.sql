-- Créer la table reservations dans la base easyfood
-- Exécutez ce SQL dans phpMyAdmin (onglet SQL)

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    contact VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    guests INT NOT NULL DEFAULT 1,
    notes TEXT DEFAULT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_date (date),
    INDEX idx_status (status),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Importer les données JSON existantes
INSERT INTO reservations (name, contact, date, time, guests, notes, status, created_at) VALUES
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
