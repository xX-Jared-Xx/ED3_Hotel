-- ============================================================
-- Nuevas tablas para hotel_db: service (Servicios) y employee (Empleados)
-- Ejecutar en DBeaver con "Ejecutar script" (Alt + X)
-- ============================================================
USE hotel_db;

-- ------------------------------------------------------------
-- Tabla service
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `service`;
CREATE TABLE `service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(30) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` varchar(255) NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `service` (`name`, `category`, `price`, `description`, `available`) VALUES
('Masaje relajante', 'Spa', 850.00, 'Masaje de cuerpo completo de 60 minutos con aceites aromáticos', 1),
('Circuito de hidroterapia', 'Spa', 600.00, 'Acceso a jacuzzi, sauna y vapor durante 90 minutos', 1),
('Desayuno buffet', 'Restaurante', 220.00, 'Buffet de desayuno mexicano e internacional de 7:00 a 11:00 h', 1),
('Cena en el jardín', 'Restaurante', 480.00, 'Cena de tres tiempos al aire libre con menú de temporada', 1),
('Traslado al aeropuerto', 'Transporte', 950.00, 'Servicio redondo hacia el aeropuerto de la Ciudad de México', 1),
('Tour por Cuernavaca', 'Transporte', 700.00, 'Recorrido guiado de 4 horas por el centro histórico y Palacio de Cortés', 0),
('Noche de karaoke', 'Entretenimiento', 0.00, 'Karaoke en el salón principal todos los viernes, cortesía para huéspedes', 1),
('Alberca climatizada', 'Entretenimiento', 0.00, 'Acceso libre a la alberca de 8:00 a 20:00 h', 1),
('Lavado y planchado', 'Lavandería', 180.00, 'Servicio de lavandería con entrega en 24 horas', 1),
('Lavado en seco', 'Lavandería', 260.00, 'Limpieza en seco de trajes y prendas delicadas', 1);

-- ------------------------------------------------------------
-- Tabla employee
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `employee`;
CREATE TABLE `employee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `position` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `shift` varchar(20) NOT NULL,
  `hire_date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `employee` (`name`, `position`, `email`, `phone`, `shift`, `hire_date`) VALUES
('Laura Ramírez Soto', 'Gerente', 'laura.ramirez@hotel.com', '7771002001', 'Matutino', '2019-03-11'),
('Carlos Mendoza Ruiz', 'Recepcionista', 'carlos.mendoza@hotel.com', '7771002002', 'Matutino', '2021-06-01'),
('Sofía Herrera Luna', 'Recepcionista', 'sofia.herrera@hotel.com', '7771002003', 'Nocturno', '2022-01-17'),
('María Fernanda Torres', 'Camarista', 'maria.torres@hotel.com', '7771002004', 'Matutino', '2020-09-14'),
('José Luis Vargas', 'Mantenimiento', 'jose.vargas@hotel.com', '7771002005', 'Vespertino', '2018-11-05'),
('Ana Paula Domínguez', 'Chef', 'ana.dominguez@hotel.com', '7771002006', 'Matutino', '2020-02-24'),
('Ricardo Salgado Peña', 'Botones', 'ricardo.salgado@hotel.com', '7771002007', 'Vespertino', '2023-04-03'),
('Daniela Ortega Cruz', 'Camarista', 'daniela.ortega@hotel.com', '7771002008', 'Vespertino', '2024-08-19');
