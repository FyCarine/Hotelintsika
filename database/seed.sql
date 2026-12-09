
PRAGMA foreign_keys = ON;

-- =========================================
-- ROLES
-- =========================================
INSERT INTO roles (name, description) VALUES
('utilisateur', 'Employé chargé de saisir les commandes'),
('gestionnaire', 'Responsable de la gestion commerciale'),
('administrateur', 'Responsable des comptes et des droits');

-- =========================================
-- USERS
-- =========================================
-- Les mots de passe sont des exemples de hash.
-- Ils seront remplacés par de vrais hash générés avec PHP.
INSERT INTO users (role_id, name, email, password) VALUES
(1, 'Employé', 'employe@hotelintsika.test', '$2y$10$XBrX/efVvnbd4V4ZefgQs.3Mu3TJdBtsOgv36x8wMtqN4aD/oTYgq'),
(2, 'Gestionnaire', 'gestionnaire@hotelintsika.test', '$2y$10$hM9usWovbICV5bAltfleyObnBrclz0hxKlMFYqiDSfzHwOrFebuqu'),
(3, 'Administrateur', 'admin@hotelintsika.test', '$2y$10$cImfG1UPxaUYtQhAetH9gO6nb5fXjXZPUCyjdQdv.BJ.bULoD2kNS');

-- =========================================
-- CUSTOMERS
-- =========================================
INSERT INTO customers (first_name, last_name, phone, email) VALUES
('Jean', 'Rakoto', '0340000001', 'jean@example.com'),
('Marie', 'Rasoa', '0340000002', 'marie@example.com'),
('Paul', 'Andry', NULL, 'paul@example.com');

-- =========================================
-- CATEGORIES
-- =========================================
INSERT INTO categories (name, description) VALUES
('Plats', 'Plats principaux'),
('Boissons', 'Boissons fraîches et chaudes'),
('Desserts', 'Desserts et douceurs');

-- =========================================
-- PRODUCTS
-- =========================================
INSERT INTO products (category_id, name, description, price) VALUES
(1, 'Riz au poulet', 'Riz accompagné de poulet', 12000),
(1, 'Riz au zébu', 'Riz accompagné de viande de zébu', 15000),
(2, 'Eau minérale', 'Bouteille de 1,5 litre', 3000),
(2, 'Jus naturel', 'Jus de fruits frais', 5000),
(3, 'Salade de fruits', 'Assortiment de fruits frais', 6000);

-- =========================================
-- ORDERS
-- =========================================
INSERT INTO orders (
    customer_id,
    user_id,
    order_type,
    status,
    total_amount,
    discount
) VALUES
(1, 1, 'sur_place', 'served', 27000, 0),
(2, 1, 'a_emporter', 'pending', 10000, 0);

-- =========================================
-- ORDER LINES
-- =========================================
INSERT INTO order_lines (
    order_id,
    product_id,
    quantity,
    unit_price
) VALUES
(1, 1, 1, 12000),
(1, 2, 1, 15000),
(2, 4, 2, 5000);
