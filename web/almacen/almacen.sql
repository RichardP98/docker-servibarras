-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-09-2025 a las 19:47:39
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `servibarras`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen`
--

CREATE TABLE `almacen` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Proceso` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Cod` varchar(50) DEFAULT NULL,
  `Rotacion` varchar(50) DEFAULT NULL,
  `Stock_Antiguo` int(11) DEFAULT NULL,
  `Codigo_SIESA` varchar(50) DEFAULT NULL,
  `Stock_Semana` int(11) DEFAULT NULL,
  `Faltante` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `almacen`
--

INSERT INTO `almacen` 
(`Proceso`, `Descripcion`, `Cod`, `Rotacion`, `Stock_Antiguo`, `Codigo_SIESA`, `Stock_Semana`, `Faltante`) 
VALUES
('Montacargas', 'CBL:RF,RPTNC-N MALE STR,LMR-240,68\"', 'CBLRD', 'Alta', 8, 'SB-A-CBLRD', 1, 7),
('Montacargas', 'Convertidor DC-DC Buck 48V a 24V 120W', 'E20', 'Alta', 5, 'SB-A-E20', 1, 4),
('Montacargas', 'ANTENNA-SLIM RFID,10.8\"x 8.4\"US', 'AN610', 'Alta', 2, 'SB-A-AN610', 1, 1),
('Montacargas', 'Cargador USB doble', 'NC1', 'Alta', 1, 'NO SE TIENE CODIGO', 1, 0),
('Montacargas', 'DC-DC CONVERTER 12V-24V 120-240W', 'E21', 'Alta', 2, 'SB-A-E21', 1, 1),
('Montacargas', 'IREADER RFID ZEBRA FX9600', 'RRFID', 'Muy Baja', 2, 'SB-MB-RRFID', 1, 1),
('Montacargas', 'Conversor DC Buck LM2596 doble', 'E19', 'Media', 2, 'SB-A-E19', 1, 1),
('Enfardado/Ensacado - P&A', 'Válvula 3/2 DE 1/4', 'N13', 'Media', 2, 'SB-M-N13', 1, 1),
('Enfardado/Ensacado - P&A', 'Plc unitronics jazz', 'E2', 'Baja', 1, 'SB-A-E2', 5, -4),
('Enfardado/Ensacado - P&A', 'Sensor Final De Carrera 1 Cable', 'N17', 'Alta', 3, 'SB-A-N17', 6, -3),
('Enfardado/Ensacado - P&A', 'Kit Printhead 203 dpi ZE511-4 RH & LH', 'KPH511', 'Alta', 4, 'SB-A-KPH', 7, -3),
('Enfardado/Ensacado - P&A', 'Kit Printhead 203 dpi ZE500-4 RH & LH', 'KPH500', 'Alta', 3, 'SB-A-KPH', 3, 0),
('Enfardado/Ensacado - P&A', 'Kit Platen Roller ZE500-4 RH & L', 'KPR072', 'Alta', 3, 'SB-A-KPR', 9, -6),
('Enfardado/Ensacado - P&A', 'Sensor Inductivo Enbobinado', 'E3', 'Alta', 1, 'SB-A-E3', 10, -9),
('Enfardado/Ensacado - P&A', 'Capacitor', 'E7', 'Alta', 1, 'SB-A-E7', 10, -9),
('Enfardado/Ensacado - P&A', 'Rele pastilla', 'E9', 'Alta', 1, 'SB-A-E9', 10, -9),
('Enfardado/Ensacado - P&A', 'Unidad De Mto Neumatico', 'N19', 'Media', 3, 'SB-M-N19', 10, -7),
('Enfardado/Ensacado - P&A', 'Racor Rectos De 1/4 X 8Mm', 'N5', 'Alta', 3, 'SB-A-N5', 10, -7),
('Enfardado/Ensacado - P&A', 'Racor Codo De 1/8 X 8Mm', 'N4', 'Alta', 3, 'SB-A-N4', 10, -7),
('Enfardado/Ensacado - P&A', 'Pistas', 'M1', 'Alta', 2, 'SB-A-M1', 10, -8),
('Enfardado/Ensacado - P&A', 'Base Sensor De Tamplow', 'M32', 'Media', 1, 'SB-A-M32', 10, -9),
('Enfardado/Ensacado - P&A', 'Sensor Aplicador Supresor Fondos', 'E5', 'Alta', 3, 'SB-A-E5', 10, -7),
('Enfardado/Ensacado - P&A', 'Sensor Producto', 'E4', 'Alta', 3, 'SB-A-E4', 10, -7),
('Enfardado/Ensacado - P&A', 'Eyector', 'N14', 'Alta', 1, 'SB-A-N14', 10, -9),
('Enfardado/Ensacado - P&A', 'Flauta', 'M23', 'Alta', 2, 'SB-A-M23', 10, -8),
('Enfardado/Ensacado - P&A', 'Tamplabow', 'N22', 'Alta', 2, 'SB-A-N22', 10, -8),
('Enfardado/Ensacado - P&A', 'Mts Manguera De 6Mm', 'N11', 'Alta', 5, 'SB-A-N11', 10, -5),
('Enfardado/Ensacado - P&A', 'Racor Reguladores De Velocidad De 1/8 X 6Mm', 'N15', 'Alta', 3, 'SB-A-N15', 10, -7),
('Enfardado/Ensacado - P&A', 'Valvula 5/2 1/8 medio dev. r/elect 24V DC', 'N12', 'Alta', 3, 'SB-A-N12', 10, -7),
('Enfardado/Ensacado - P&A', 'Oring', 'N30', 'Alta', 2, 'SB-A-N30', 10, -8),
('Enfardado/Ensacado - P&A', 'Racor Codo De 1/8 X 6Mm', 'N3', 'Alta', 5, 'SB-A-N3', 10, -5),
('Enfardado/Ensacado - P&A', 'Mts Manguera De 8Mm', 'N10', 'Alta', 16, 'SB-A-N10', 10, 6),
('Enfardado/Ensacado - P&A', 'Resortes', 'M19', 'Alta', 11, 'SB-A-M19-M', 10, 1),
('Enfardado/Ensacado - P&A', 'Pin Candado', 'M29', 'Alta', 13, 'SB-A-M29', 10, 3),
('Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-1.0 A', 'E18', 'Alta', 13, 'SB-A-E18', 10, 3),
('Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-5.0 A', 'E22', 'Alta', 18, 'SB-A-E22', 10, 8),
('Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-2.0 A', 'E24', 'Alta', 18, 'SB-A-E24', 10, 8),
('Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-0.5 A', 'E17', 'Alta', 19, 'SB-A-E17', 10, 9),
('Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-10 A', 'N1', 'Baja', 2, 'SB-A-N1', 10, -8),
('Enfardado/Ensacado - P&A', 'Cable gpio', 'NC2', 'Media', 2, 'SB-A-NC2', 10, -8),
('Enfardado/Ensacado - P&A', 'Resistencia 2.2k', 'NC3', 'Alta', 10, 'SB-A-NC3', 1, 9),
('Enfardado/Ensacado - P&A', 'Resistencia 4.7k', 'NC4', 'Alta', 10, 'SB-A-NC4', 1, 9),
('Enfardado/Ensacado - P&A', 'Resistencia 10k', 'NC5', 'Alta', 10, 'SB-A-NC5', 1, 9);


--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacen`
--
ALTER TABLE `almacen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
