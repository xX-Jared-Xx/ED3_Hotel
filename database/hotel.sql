-- ============================================================
-- Base de datos del Hotel Villa Primavera (MariaDB)
-- Importar con:  mysql -u root < database/hotel.sql
-- ============================================================
CREATE DATABASE IF NOT EXISTS hotel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_db;

DROP TABLE IF EXISTS reservation;
DROP TABLE IF EXISTS room;
DROP TABLE IF EXISTS `user`;

-- Usuarios del sistema (login)
CREATE TABLE `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL  -- hash generado con password_hash()
) ENGINE=InnoDB;

-- Entidad 1: habitaciones
CREATE TABLE room (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL,
    capacity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Entidad 2: reservaciones
CREATE TABLE reservation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    guest_email VARCHAR(150) NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
    CONSTRAINT fk_reservation_room FOREIGN KEY (room_id) REFERENCES room(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Usuario inicial:  admin@hotel.com  /  contraseña: 123456   (cámbiala después de entrar)
INSERT INTO `user` (name, phone, email, password) VALUES
('Administrador', '7771234567', 'admin@hotel.com', '$2b$12$5vuMJBH8Ut1SrHL/x2SIWutFKrYGBM1w8nvpd6Mn0SPymJwILbdIe');

INSERT INTO room (name, type, capacity, price, description) VALUES
('Habitación Jardín', 'Sencilla', 1, 950.00, 'Cama individual, vista al jardín, Wi-Fi y aire acondicionado.'),
('Habitación Primavera', 'Doble', 2, 1450.00, 'Cama matrimonial, balcón privado, minibar y TV de 43 pulgadas.'),
('Habitación Familiar Sol', 'Familiar', 4, 2100.00, 'Dos camas matrimoniales, sala de estar y acceso directo a la alberca.'),
('Suite Presidencial', 'Suite', 3, 3800.00, 'Recámara king size, sala, jacuzzi y terraza con vista a la ciudad.');

INSERT INTO reservation (guest_name, guest_email, room_id, check_in, check_out, guests, status) VALUES
('María López', 'maria.lopez@example.com', 2, '2026-12-20', '2026-12-23', 2, 'Confirmada'),
('Carlos Ramírez', 'carlos.ramirez@example.com', 4, '2026-12-28', '2027-01-02', 3, 'Pendiente');
