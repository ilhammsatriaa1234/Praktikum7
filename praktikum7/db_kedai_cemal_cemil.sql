CREATE DATABASE kedai_cemal_cemil
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kedai_cemal_cemil;

CREATE TABLE menu (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT UNSIGNED NOT NULL DEFAULT 0,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO menu (nama, kategori, harga, stok)
VALUES
('Americano', 'Minuman', 18000, 35),
('Cafe Latte', 'Minuman', 19000, 32),
('Cappuccino', 'Minuman', 21000, 28),
('Matcha Latte', 'Minuman', 24000, 35),
('Croissant', 'Makanan', 15000, 53),
('Cheesecake', 'Makanan', 22500, 20),
('French Fries', 'Makanan', 18000, 123),
('Es Kopi Gula Aren', 'Minuman', 16000, 5);

SELECT * FROM menu;